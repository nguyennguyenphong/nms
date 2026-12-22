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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-BvGUoCu9.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-B1vxAxci.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-CwFDmc_-.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-TlzXtKVR.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-Im62-925.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DwCUYsB-.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-DbQinSOp.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-B4aaayq5.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-DFd8HROz.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-BKgu0Fg3.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-ffflbVMc.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-b-WYRMf6.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-BXj1CulV.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-DXk7Q_d4.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-C37qVp72.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-UcOg7Yml.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-CN4T2m6M.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-Be8n7rQv.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-CEiCJkaD.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-OSY9PVZD.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-xBOqW52r.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-yoJ68c4-.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-CR_vCc4X.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-UmBncC-a.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-DjUwteXQ.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-CjeMF-k1.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-CDhdTjD6.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-CKpWXg1P.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-Bzy19OXg.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-CuGnC4_D.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-DW1SVqVb.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-55hBlCu8.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-B2y88CNL.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-BKPrN2bY.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-Da3e6Y1T.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-Dxblq8sx.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-BE2WAb_s.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-DDf39WG-.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-0fnu5bfy.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-Du-WdvEJ.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-CQL4ZkwB.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-CFcAqA0x.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-DK7H54Ju.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-C4cT1-g-.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-2crnC1Vf.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-D2rfwcbL.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-BbdxXQHM.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-TvIvy6K2.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-CJBxDRnl.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-BFpp3K7n.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-B6JKhQMv.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-BRcifdbY.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-B7s8-qXL.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-B_Cj3Kn1.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-BSCQoYtD.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-CBAX-jtZ.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-uhvFcfv8.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-XiBr9Xfa.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-vPnVgc8O.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-C-GNZP6S.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-DLwxyVGr.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-DBMyeJq6.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-KMRVpZ0O.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-omozfPJU.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-Do-6S0Wh.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-B3bdpajn.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-B49RmAaY.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-uagEDY4_.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-Cz420ZUA.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-B7Bjkw7P.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-C4-NyBfX.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-Cl2trJj3.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-Dzfaf2nv.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-DtiFJpWj.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-B_B9Uvb_.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-CQEihCdL.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-D21qZai-.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-AoO8CEAm.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-DGJAQgEa.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-HLCjeDwL.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-CP-DN9j9.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CNkdrMYQ.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-DL2Xw76P.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-DB0uhna-.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DSEYGePz.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-DtzglG5a.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-BtQ849xN.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-D99lksPX.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-GUfCTBga.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-CRz_Gxk1.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-KrxjqCoS.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-DGn13nf1.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-CNohMy9f.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-D3uJndTA.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-wASCyNAf.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-CXCAAqHj.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-BZMB7q-6.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-BPhAiB-_.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-Br1QuxqG.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-DDFQKWwA.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-BMp5PJ9h.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-C2OZPx5L.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-CgLmNAHI.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-CLgw-ngT.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-CBJ_LH8R.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-BlLO-3dv.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-Cw63GdO6.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-ERPsM2-O.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-CymY_-Ol.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-BDGr_toJ.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-Ddedcad2.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-D04zIBe9.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-B0lrP7qZ.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-CMSQHqUx.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-BDSZob97.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-DaUi29u-.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-Btq00rOV.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-HWBVTo6k.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-9sLwbQgQ.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-CF282l2Q.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-Dj4Kin2_.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-C03jcZVa.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-BTmX2gFG.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-BFYm49wy.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-Bc4lsvJ2.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-DBnSUfhX.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-1XqAnU0x.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-Bj4Jruta.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-Bs5HwTr6.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-BA2Vq31-.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-B-VDeLTR.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-XFniqMTt.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-DPvQupIQ.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-CVGQllzY.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-BuQxzQsN.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-CvqrDw_M.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-CvKivtLu.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-CsAvlJC7.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-BGoMChY1.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-gGfAmRF5.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-DDfVu2MT.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-D3UKlaFw.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BbMJ0gLU.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-DrRWzpSY.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-CHpI5zlT.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BK-T9do8.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-Dl0ZO66X.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-BKfD8FEm.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-TuPCu4uv.js"),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-CYEraOOz.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-vDJLPbjG.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-DOOaO5b-.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-D5DC1V7Y.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-C9GKo1v2.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-qOHwXuU9.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-tT4rxEGv.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-B86g02St.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-06qqDDfK.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-C3NgMGBn.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-CvbibEZT.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-B_N0t661.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-CjupAbiS.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-Bu-7oNFz.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-mKbxV9Si.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-CVt2XMEc.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-Bg_q5hTV.js"),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-DxJ3TY8Z.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-CE0d8Wok.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-Cle00gdx.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-BQ5YfUFO.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-C9WqR9oL.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-DqJkncAy.js"),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-BBMiENFe.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-B_0YoIZ4.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-LvFqDfnZ.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-2k8SeVUZ.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-PwXRk7BI.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-DNgZAW2M.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-CJzneL6m.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-Dhi9Rq5r.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-CXO_JwZ2.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-skXA8Slq.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-CLqUVtXQ.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-BfdzcXZK.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-sIdkEmf4.js"),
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