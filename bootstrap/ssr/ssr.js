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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-COLROLK2.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-B3rMXYCD.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-CwFDmc_-.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-TlzXtKVR.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-Im62-925.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DwCUYsB-.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-DbQinSOp.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-Dcn9tWMz.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-CkPV8QbM.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-RcD6vOUR.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-CNiRCgxf.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-Bh5N3h34.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-BQ6kmJFj.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-DvdnO_4U.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-Bu56PFPJ.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-Di8rKyRk.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-1xWN_J43.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-BcLHJPCd.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-BwVGnXYc.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-VNaYPpYJ.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-Rwsvz1jU.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-XjTuVAhI.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-DZX2fSj_.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-Dbt4FlAm.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-CQH9QvBx.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-CdGSTVFd.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-DTlXKqAC.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-p1GlwOIU.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-KKG7A-AT.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-IN1abhgq.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-Bb9JBco0.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-B2Sp6z2r.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-CbBw2rm3.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-B5_LZ_-W.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-u1eXFAlC.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-DRQFu8Kd.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-BoVY8KU5.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-UdlVH-76.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-DGTxOGBG.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-C-iRzuNc.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-Dfud7jYu.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-BR2x2_dy.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-DNJBUu8K.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-CrIiIMHE.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-CwPbg63w.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-CND_kzGD.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-Dx8Nq3DE.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-CGAIBGtd.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-B891gOjz.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-aokAJGH8.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-D1sfCstj.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-yfTHx8LF.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-B9qlmFfs.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-nXQySa07.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-Y2CbkGJo.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-DSJrzKTs.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-4JXx1JaJ.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-CLy2LkMU.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-CrCJne-m.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-0J4KzDpQ.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-Ck5bDUtq.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-BfztIdqo.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-CbjB6t-d.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-tIZckaNm.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-BK2__lTp.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-EVYIQQDY.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CN5LITXk.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-mbOGFz0V.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-DmmGAft9.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-FpStIRET.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-B5wzTO-C.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-Dk-5BDhZ.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-Jda30XZ6.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-DtfPlIRC.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-DkJafhxw.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-DUfhSFyO.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-DnAJq-Oi.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-CtOuro2b.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-DJosbTuH.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-BD3f3HUD.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-Byx3QZ7S.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CquAR7Vc.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-Dsb-6nzC.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-DpeSurV9.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-P4PI0kjs.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-CpL8iJf2.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-Crv1MjwM.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-DGN7QaqG.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-B29q1SqB.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-CqUwAjxJ.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-CaUT7UGe.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-B9P_dy7-.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-5e0v41KJ.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-Cxue-gBp.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-CsYtc7K3.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-B2LdFzAR.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-Qm7CxMud.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-CrVUaBar.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-BJYw1nKB.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-eFuY9xwt.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-AWfpaNbW.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-Dx61vhAd.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-Dk2Kc2vU.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-CgRX4mOe.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-C6Oh1SEB.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-DVEpLBAe.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-DWnmLTxe.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-DkFyQWii.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-DOKHTDMJ.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-c7sIr6Zp.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-BNBmH4-M.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-DBc3MezE.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-C49dfz07.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-CxMVfwtm.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-BnLegTIS.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-CA9YgMfk.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-CRYga81p.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-DJ3mhmdS.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-CL0-pKFB.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-v64Z2mvT.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-BI1nv6ZE.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-CAApkGhC.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-BbFkCzeX.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-CB2Lugu1.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-3T2wdZCU.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-Or_n-eB0.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-H1JU-3Q8.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-BP-e-WcU.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-_DaQc1B9.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-BOnFYij5.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-Cq1UvcWd.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-JNTi7oM8.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-DCNtbd0O.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-r2yLcAP8.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-BfDOisbx.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-C06cqqNR.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-RT_ZtcWl.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DZe4bzDX.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-DybVZudo.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-Cie8B850.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-CDnovcSb.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-RF0l98Q4.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BFSUP4ad.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-B6IQYnzG.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-CYvZy7WH.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BBxSsnGN.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-BgGdMq-J.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-CR8r-VuC.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-w1vAipR8.js"),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-D3RVGa3W.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-B2RL7H3U.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-JJ3-QpD4.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-D6Rq4icV.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-CSLrXTjP.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-UY9FxoJs.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-9bxXdwHI.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-D4fOq_Ll.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-DBHi3ta3.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-BVBzN3E9.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-CLqHQnJ9.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-ylCbli6M.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-QfHfvnpg.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-G70OJur4.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-C6U5XQkQ.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-DG1HHEXZ.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-Cc9f-dnX.js"),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-CWZr7xUO.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-DTvaE7FU.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-OS7zvV6C.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-BV-ZYkLN.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-DYAX6XAs.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-CsnvvwLe.js"),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-CT2BBI1C.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-CLSU2EVZ.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-BjvUEVw5.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-CCKVvKNK.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-BXEsSoRn.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-C9I3kIRj.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-Cv5i_8Fz.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-BLGXCfkX.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-DGaSiZCT.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-DweGq5fC.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-CWopmvzR.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-EmGSTKmZ.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-C9pmO79J.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js")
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