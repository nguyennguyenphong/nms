import { createInertiaApp, router } from "@inertiajs/react";
import createServer from "@inertiajs/react/server";
import { renderToString } from "react-dom/server";
import { Center, Loader, MantineProvider, Overlay, Stack, Text, createTheme } from "@mantine/core";
import { Notifications } from "@mantine/notifications";
import { createContext, useEffect, useMemo, useRef, useState } from "react";
import { DatesProvider } from "@mantine/dates";
import "dayjs/locale/en.js";
import "dayjs/locale/vi.js";
import "dayjs/locale/zh-cn.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/i18n/dateLocale.ts
var DATE_LOCALE_CONFIGS = {
	vi: {
		appLocale: "vi",
		dayjsLocale: "vi",
		firstDayOfWeek: 1,
		dateFormat: "DD-MM-YYYY",
		dateTimeFormat: "DD-MM-YYYY HH:mm",
		timePlaceholder: "Chọn giờ"
	},
	zh: {
		appLocale: "zh",
		dayjsLocale: "zh-cn",
		firstDayOfWeek: 1,
		dateFormat: "YYYY-MM-DD",
		dateTimeFormat: "YYYY-MM-DD HH:mm",
		timePlaceholder: "选择时间"
	},
	en: {
		appLocale: "en",
		dayjsLocale: "en",
		firstDayOfWeek: 0,
		dateFormat: "MM-DD-YYYY",
		dateTimeFormat: "MM-DD-YYYY hh:mm A",
		timePlaceholder: "Select time"
	}
};
function resolveSupportedLocale(locale) {
	if (locale === "vi" || locale === "zh" || locale === "en") return locale;
	if (locale?.startsWith("zh")) return "zh";
	if (locale?.startsWith("en")) return "en";
	return "vi";
}
var PHP_TO_DAYJS_DATE_FORMAT = {
	"d/m/Y": "DD/MM/YYYY",
	"Y/m/d": "YYYY/MM/DD",
	"Y-m-d": "YYYY-MM-DD",
	"m/d/Y": "MM/DD/YYYY",
	"d-m-Y": "DD-MM-YYYY"
};
function phpDateFormatToDayjs(phpFormat) {
	if (!phpFormat) return null;
	return PHP_TO_DAYJS_DATE_FORMAT[phpFormat.trim()] ?? null;
}
function getDateLocaleConfig(locale, systemDateFormat) {
	const base = DATE_LOCALE_CONFIGS[resolveSupportedLocale(locale)];
	const dayjsFormat = phpDateFormatToDayjs(systemDateFormat);
	if (!dayjsFormat) return base;
	return {
		...base,
		dateFormat: dayjsFormat,
		dateTimeFormat: `${dayjsFormat} HH:mm`
	};
}
function buildDatesProviderSettings(locale) {
	const config = getDateLocaleConfig(locale);
	return {
		locale: config.dayjsLocale,
		firstDayOfWeek: config.firstDayOfWeek,
		weekendDays: [0, 6]
	};
}
// resources/js/shared/providers/AppDateLocaleProvider.tsx
function AppDateLocaleProvider({ locale = "vi", children }) {
	const settings = useMemo(() => buildDatesProviderSettings(locale ?? "vi"), [locale]);
	return /* @__PURE__ */ jsx(DatesProvider, {
		settings,
		children
	});
}
// resources/js/shared/ui/feedback/LoadingOverley.tsx
var DEFAULT_LOADING_MESSAGES = {
	vi: "Đang tải dữ liệu...",
	en: "Loading data...",
	zh: "正在加载数据..."
};
function getDefaultLoadingMessage() {
	if (typeof document === "undefined") return DEFAULT_LOADING_MESSAGES.vi;
	const locale = document.documentElement.lang.toLowerCase().split(/[-_]/)[0];
	if (locale === "en" || locale === "zh" || locale === "vi") return DEFAULT_LOADING_MESSAGES[locale];
	return DEFAULT_LOADING_MESSAGES.vi;
}
function LoadingOverlay({ visible = true, size = "xl", type = "dots", color = "blue", message, ...props }) {
	if (!visible) return null;
	const resolvedMessage = message === void 0 ? getDefaultLoadingMessage() : message;
	return /* @__PURE__ */ jsx(Overlay, {
		fixed: true,
		zIndex: 9999,
		backgroundOpacity: 1,
		color: "#ffffff",
		blur: 1,
		children: /* @__PURE__ */ jsx(Center, {
			w: "100%",
			h: "100%",
			children: /* @__PURE__ */ jsxs(Stack, {
				align: "center",
				gap: "md",
				children: [/* @__PURE__ */ jsx(Loader, {
					size,
					type,
					color,
					...props
				}), resolvedMessage && /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					fw: 500,
					ta: "center",
					children: resolvedMessage
				})]
			})
		})
	});
}
// resources/js/shared/providers/InertiaLoadingProvider.tsx
var InertiaLoadingButtonContext = createContext(null);
var SHOW_DELAY_MS = 180;
function InertiaLoadingProvider({ children }) {
	const [loading, setLoading] = useState(false);
	const [activeButtonId, setActiveButtonId] = useState(null);
	const pendingButtonId = useRef(null);
	useEffect(() => {
		document.getElementById("initial-page-loader")?.remove();
		let activeVisits = 0;
		const trackedVisits = /* @__PURE__ */ new WeakSet();
		let showTimer = null;
		const clearShowTimer = () => {
			if (showTimer !== null) {
				clearTimeout(showTimer);
				showTimer = null;
			}
		};
		const getButtonId = (target) => {
			if (!(target instanceof Element)) return null;
			return target.closest("[data-inertia-button-id]")?.dataset.inertiaButtonId ?? null;
		};
		const isBackgroundVisit = (visit) => {
			if (visit.async || visit.prefetch || visit.showProgress === false) return true;
			return Array.isArray(visit.only) && visit.only.length > 0 && pendingButtonId.current === null;
		};
		const handleClick = (event) => {
			pendingButtonId.current = getButtonId(event.target);
		};
		const handleSubmit = (event) => {
			pendingButtonId.current = getButtonId(event.submitter);
		};
		const removeStartListener = router.on("start", (event) => {
			const visit = event.detail.visit;
			if (isBackgroundVisit(visit)) {
				pendingButtonId.current = null;
				return;
			}
			trackedVisits.add(visit);
			activeVisits += 1;
			setActiveButtonId(pendingButtonId.current);
			pendingButtonId.current = null;
			clearShowTimer();
			showTimer = setTimeout(() => {
				if (activeVisits > 0) setLoading(true);
			}, SHOW_DELAY_MS);
		});
		const removeFinishListener = router.on("finish", (event) => {
			const visit = event.detail.visit;
			if (trackedVisits.delete(visit)) activeVisits = Math.max(0, activeVisits - 1);
			if (activeVisits === 0) {
				clearShowTimer();
				setLoading(false);
				setActiveButtonId(null);
			}
		});
		const handlePageShow = () => {
			activeVisits = 0;
			clearShowTimer();
			setLoading(false);
			setActiveButtonId(null);
		};
		document.addEventListener("click", handleClick, true);
		document.addEventListener("submit", handleSubmit, true);
		window.addEventListener("pageshow", handlePageShow);
		return () => {
			clearShowTimer();
			removeStartListener();
			removeFinishListener();
			document.removeEventListener("click", handleClick, true);
			document.removeEventListener("submit", handleSubmit, true);
			window.removeEventListener("pageshow", handlePageShow);
		};
	}, []);
	return /* @__PURE__ */ jsxs(InertiaLoadingButtonContext.Provider, {
		value: activeButtonId,
		children: [children, loading && /* @__PURE__ */ jsx(LoadingOverlay, {})]
	});
}
// resources/js/shared/providers/AppProviders.tsx
var DEFAULT_FONT_STACK = "'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'";
var HEX_COLOR_RE = /^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/;
function parseHexRgb(hex) {
	const clean = hex.slice(1);
	const expanded = clean.length === 3 ? clean.split("").map((c) => c + c).join("") : clean;
	return [
		parseInt(expanded.slice(0, 2), 16),
		parseInt(expanded.slice(2, 4), 16),
		parseInt(expanded.slice(4, 6), 16)
	];
}
function mixHex(rgb, target, weight) {
	const channel = (i) => Math.round(rgb[i] * (1 - weight) + target[i] * weight).toString(16).padStart(2, "0");
	return `#${channel(0)}${channel(1)}${channel(2)}`;
}
function buildBrandScale(hex) {
	const rgb = parseHexRgb(hex);
	const white = [
		255,
		255,
		255
	];
	const black = [
		0,
		0,
		0
	];
	return [
		mixHex(rgb, white, .9),
		mixHex(rgb, white, .78),
		mixHex(rgb, white, .62),
		mixHex(rgb, white, .45),
		mixHex(rgb, white, .28),
		mixHex(rgb, white, .14),
		hex,
		mixHex(rgb, black, .12),
		mixHex(rgb, black, .24),
		mixHex(rgb, black, .36)
	];
}
function AppProviders({ locale = "vi", initialSystemSettings, children }) {
	const [systemSettings, setSystemSettings] = useState(initialSystemSettings ?? {});
	useEffect(() => {
		if (typeof window === "undefined") return;
		const removeListener = router.on("success", (event) => {
			const nextSettings = event.detail.page.props.systemSettings;
			if (!nextSettings) return;
			setSystemSettings((prev) => JSON.stringify(prev) === JSON.stringify(nextSettings) ? prev : nextSettings);
		});
		return () => {
			removeListener();
		};
	}, []);
	const appearance = systemSettings.appearance;
	const rawFontFamily = typeof appearance?.font_family === "string" ? appearance.font_family.trim() : "";
	const fontFamily = rawFontFamily !== "" ? `'${rawFontFamily}', ${DEFAULT_FONT_STACK}` : DEFAULT_FONT_STACK;
	const parsedFontSize = Number(appearance?.font_size);
	const fontSizePx = Number.isFinite(parsedFontSize) && parsedFontSize >= 12 && parsedFontSize <= 24 ? `${parsedFontSize}px` : null;
	const rawFontColor = typeof appearance?.font_color === "string" ? appearance.font_color.trim() : "";
	const fontColor = /^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/.test(rawFontColor) ? rawFontColor : null;
	const rawPrimaryColor = typeof appearance?.primary_color === "string" ? appearance.primary_color.trim() : "";
	const primaryColorHex = HEX_COLOR_RE.test(rawPrimaryColor) ? rawPrimaryColor : null;
	useEffect(() => {
		if (typeof document === "undefined") return;
		const root = document.documentElement;
		root.style.setProperty("--font-sans", fontFamily);
		document.body.style.fontFamily = fontFamily;
		if (fontSizePx) root.style.fontSize = fontSizePx;
		else root.style.removeProperty("font-size");
		if (fontColor) document.body.style.color = fontColor;
		else document.body.style.removeProperty("color");
		if (primaryColorHex) root.style.setProperty("--app-primary-color", primaryColorHex);
		else root.style.removeProperty("--app-primary-color");
	}, [
		fontFamily,
		fontSizePx,
		fontColor,
		primaryColorHex
	]);
	const theme = useMemo(() => createTheme({
		defaultRadius: "md",
		cursorType: "pointer",
		fontFamily,
		...primaryColorHex ? {
			colors: { brand: buildBrandScale(primaryColorHex) },
			primaryColor: "brand",
			primaryShade: 6
		} : {}
	}), [fontFamily, primaryColorHex]);
	return /* @__PURE__ */ jsx(MantineProvider, {
		theme,
		children: /* @__PURE__ */ jsx(AppDateLocaleProvider, {
			locale,
			children: /* @__PURE__ */ jsxs(InertiaLoadingProvider, { children: [/* @__PURE__ */ jsx(Notifications, { position: "top-right" }), children] })
		})
	});
}
// resources/js/ssr.tsx
var pages = /* #__PURE__ */ Object.assign({
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-DQZ_BRjy.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-C9tmubcI.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DsNwbLIN.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-BscCnaTj.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-B3P7DhTn.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-xQ5jieOX.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-UUJf7U98.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-C-nMQdZu.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-WKBYwVP2.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist--WZng6r6.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-x9NQ8yZY.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-tzb-7X9E.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-DESAKooq.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-BXUTy8-0.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BJBknZX2.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-D2INlLmI.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-Bmhe6Zwj.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-BcISyoRG.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-DnhAxQOT.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-D710JVhn.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-BifZYg3d.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-DmFM_o9H.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-o1bEE86J.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-BtbGKosL.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-CiW3euli.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-DIC42m3c.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category--6KK7KX8.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-C-xWj6KH.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-XBidyQds.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-CFuL5C7o.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-BQEiKyou.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-kuEwOohi.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DMc3NZyf.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-C8fgZGh_.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-CpWxZQiQ.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-Cjfc-NeL.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create--kGuFWtk.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-CwwXuvmY.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-BjaoihT0.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-D-ygS0WF.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-093ZFeqK.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-D5O2L9vb.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-BRS4y0hE.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-kzUA9LA1.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-m-qkqkh0.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-ifc7j5Xk.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-DwXXd5kD.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-Hi9RO5MA.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BSGByMbY.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-_2mP-xqM.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-BiqU1nxv.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-WjTLjFph.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-CX-xPkC-.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-CgEVe9Jq.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-DYXKYMXP.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-wXdxwTP2.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-D2PTCSOP.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-CXxff-5x.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-BI-bwF48.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-BVQmQjEJ.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-D-WGIyxc.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-C_wW2kM4.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-BauASStq.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-zRjqAXsX.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-BjnC1JmK.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-DJwVAFxm.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-5P7zIB7-.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-BzGq2oa6.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-QdwqC3dl.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-Ba8dHMny.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-Dg8N-165.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-CIdUlF1B.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-DOBuMQpE.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-Cc6W72Oi.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-AD5IBeSU.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-C6YC_oON.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-ibgbOlFO.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-1eMRzEic.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-DXa6c2r0.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-BdS1b55b.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-Ca339QEk.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-IMbLVIIX.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-w2AnArsG.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-Bdj-H4qd.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DzMdcmVE.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-DCRYQmza.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-Bt2lal3q.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-0ISpKgIB.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-DM332QWw.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-CedYLfxV.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-BcSIJzvz.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-B0FyvvGI.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-D231BFe2.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-DmXe8ybh.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-DcK52Y2G.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-DZaV4Lq7.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-Ba7XMk2H.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-84HZXOth.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-C1bEF8W2.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-Dv4aoROH.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-C6z-mk7O.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-LQGlIcmw.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-B7P8gvMW.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-T55a9NCs.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-2tiCaS4V.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-CFOdW9g7.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-DezsFB2J.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-MWlhzNU8.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-BOYeBuZa.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-C7Gv3XnV.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-BOTx9pnC.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-CcB-R2WU.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-BF9YAduR.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-D4cXo-7Y.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DN4SdmcH.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-DEhb1uYh.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-DKhd963u.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-BUF0xVO4.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-DBdLP4Cm.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-tBQW5yxl.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-68eDJHWl.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-CBUJczQK.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-C3SmtFE-.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-C7sY8bCf.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CbTjPfHS.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-DXsxaeYE.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-C2w3d_vZ.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-DmootpDI.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-Ce1pjbl1.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-CGfO4lHP.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-B5xjRnNh.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-CV63lGHr.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-DQ3vVfkw.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-BTHmVoyB.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CfhHoci1.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-BEVcBVSN.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-DlICcunS.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-CA7b8rQ3.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-2Ez1hDld.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-B03fgQJs.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-CHUTsGd-.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-4rzSVDbb.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-CTCzuXBj.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-CBoZHStT.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-DVqKfaMS.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-DmmCiBET.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-IizvKknz.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-DirYQyk3.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-BC6ogu9D.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-fHU4ADa4.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-CEK1XB1c.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-C7-B2i9N.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-BAKRr6-Y.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-BuodBi-H.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-pwiMlAZn.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-DtBFDWdh.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-BxHdRHLM.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-CtwyMyil.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-CYj_ES-P.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-v4VTXvQI.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-DxKXKgnq.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-D3VqOTCU.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-Cy0UAEJh.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-7BGAiz8n.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-BRJ3tYrg.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-CMoqe3FR.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-DKTiDgMQ.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-BtPezv7d.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-v2t3AGxS.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-HoBuZovf.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-DNMse9oq.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-CLlP4f5d.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-D9wzhcNS.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-M4hYWVOB.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-D16yzrqI.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-DuM8w8OJ.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-CnUhx6QX.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-DEc3xIM2.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-DNoNoN7r.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-RcSzFyE5.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-C-POUH4Q.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-CFO3BHOh.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-CnGxekqO.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-UaEE706b.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-T2moJwJF.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-BZXmXrRb.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-BOIW-IYm.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-CatLEdjT.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-CUUGWL7E.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-Dbuu0XnR.js")
});
var renderPage = (page) => createInertiaApp({
	page,
	render: renderToString,
	resolve: async (name) => {
		const loader = pages[`./pages/${name}.tsx`];
		if (!loader) throw new Error(`Unknown Inertia page: ${name}`);
		return (await loader()).default;
	},
	setup: ({ App, props }) => /* @__PURE__ */ jsx(AppProviders, {
		initialSystemSettings: props.initialPage.props.systemSettings,
		children: /* @__PURE__ */ jsx(App, { ...props })
	})
});
createServer(renderPage);
export { renderPage as default, getDateLocaleConfig as n, InertiaLoadingButtonContext as t };

//# sourceMappingURL=ssr.js.map