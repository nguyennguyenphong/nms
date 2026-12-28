import { createInertiaApp, router } from "@inertiajs/react";
import createServer from "@inertiajs/react/server";
import { renderToString } from "react-dom/server";
import { Center, Loader, MantineProvider, Overlay, Stack, Text, createTheme, localStorageColorSchemeManager } from "@mantine/core";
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
var colorSchemeManager = localStorageColorSchemeManager({ key: "mantine-color-scheme-value" });
function AppProviders({ locale = "vi", initialSystemSettings, initialIsAdmin = false, children }) {
	const [systemSettings, setSystemSettings] = useState(initialSystemSettings ?? {});
	const [isAdminPage, setIsAdminPage] = useState(initialIsAdmin);
	useEffect(() => {
		if (typeof window === "undefined") return;
		const removeListener = router.on("success", (event) => {
			const componentName = event.detail.page.component;
			setIsAdminPage(typeof componentName === "string" && componentName.startsWith("admin/"));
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
		if (fontColor) root.style.setProperty("--app-light-font-color", fontColor);
		else root.style.removeProperty("--app-light-font-color");
		document.body.style.removeProperty("color");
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
		defaultColorScheme: "light",
		colorSchemeManager,
		forceColorScheme: isAdminPage ? void 0 : "light",
		children: /* @__PURE__ */ jsx(AppDateLocaleProvider, {
			locale,
			children: /* @__PURE__ */ jsxs(InertiaLoadingProvider, { children: [/* @__PURE__ */ jsx(Notifications, { position: "top-right" }), children] })
		})
	});
}
// resources/js/ssr.tsx
var pages = /* #__PURE__ */ Object.assign({
	"./pages/admin/account/security.tsx": () => import("./assets/security-BiwNcNKT.js"),
	"./pages/admin/account/settings.tsx": () => import("./assets/settings-O_afdyIr.js"),
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-HLjhEEag.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-31BC8NMc.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DrkeSDIc.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-DXCmRZ0Y.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-DQYY1zO3.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-ZV1ItrdB.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-CGJ_TRND.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-DeGyJphQ.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-C5Bit-1p.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-CyxLcuel.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-BkBjpoxu.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CSLBPVxi.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CnuRAtR1.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-D-TCEa-Q.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-DhSM-HmJ.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-BMVESHqM.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-9FfcKuw2.js").then((n) => n.t),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-DCeCz9zr.js").then((n) => n.t),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-h3GJXfWS.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-BHI0xLZ-.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-CGwMszIF.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-D2CLX6HO.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-DRdy9Z2l.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-R_jeRPHr.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-BiCbqpPe.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-CmavM90W.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-DuMIWhuH.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-DLlDX5Y6.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-DHk3cOEA.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-CCivU50t.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-DEml_5r4.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-do8lKBGk.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-CJfmkK8o.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-iWxVu-H3.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-sjdTomXm.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-CQ0iVGpU.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-DZdoBftQ.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-g_04l9nj.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-1NjByPFB.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-DSeUGFan.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-CSamfgdN.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-C9F-Vph5.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-BhPXIi3x.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-BB_Z2Vj4.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-DjPHXr0b.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-WPEeAhUT.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-BKmSgBHx.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-DldPT0iW.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-B-1RfHWi.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-BqakLAL_.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-B5C1b1KO.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-BflLWPCE.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-C3ghCLL_.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-BZjQIW5w.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-BTPK5I_8.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-BPErar9I.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-B-7sTdrh.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-D5Y5zmt3.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-QmK7G1Z_.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-Bvk9GVsH.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-CIaM8n1r.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-BLspjQMx.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-Cs__JAbl.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-D_DWjGEH.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-DdqtfehD.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-BLwVz9JP.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-DHDelDMs.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-B4tNYiKK.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-BBe3jCQn.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-DdUCwxnA.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-EmrSj5kL.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-1agBKnTL.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-D_zPfsv5.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-LfT4BUFi.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Bwl437Hh.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-DUTGh0ht.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-DSyU2irT.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-CwqfaUIp.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-BmuHkuwJ.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-BrCuLvTZ.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-xmUl1OHU.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-C9CcALnb.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-CmmN_UD7.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-Cq74Tv18.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-B_czlhHF.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-KFSGdAux.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-CnWlQLq_.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-DKUSGqNv.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-RsgSJnOV.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DjzInEkD.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-Bd5jK_g5.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-ngPq4mx8.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-Dp-le583.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-B0Fm5c9v.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-DoYWHh2B.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-BfRqtwSg.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-BlOqSokT.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-F6PRHt6U.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-BcWdyeNC.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-BkZ8Kv5Q.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-BU_sOAiz.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-CJdvQokv.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-ClkroME2.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-DpUM6VdP.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-Buol1VNP.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CWMqqorW.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-BvVC_VKx.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-D06pUH73.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-CvTAXAnL.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-BfmQclbX.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-DkM7uCou.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-DYd8ognL.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-jPysFdmq.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-BKXHqhXj.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-j8sHVDpb.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-DZP8ihqr.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-D7PxQu8A.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-CSHfES1p.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-COPrCqhg.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-4TErJcdh.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-D0AcvfKT.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-CyQ5-qqi.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-Bnz9pcDD.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-DOfRWlte.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-BjFdcwIt.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-bTj1q-TB.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-Bq3qdsD-.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-POmTJDyp.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-r6PhXTsm.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-Co017C1i.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-1ab6X_6a.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-MgA2_tVj.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-DmYlTQey.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-LHOVx09-.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-aPLm9ivx.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-8kPu3ih2.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-BeTG4-eB.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-DqI2K0uJ.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-CXTqUVMW.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-DOkgbCcC.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-Cy-0a-R_.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BThk_zeI.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-DDSUlPmf.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-DtM8gu2q.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-Db1IKv1J.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-BiZgGszc.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-Bgwj_yoS.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-DfwH0_Pm.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-Bul-40Pi.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-D6QOArRQ.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-BnvbsdxO.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-DM0Lg-ow.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-CTnLs6ph.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-BXl9xyBl.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-CinSja41.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-DEyPhLU6.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-DlzFAcfu.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-CDpPp1uC.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-D2zwWbeF.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-Z_qKiTUZ.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-BpFbplHu.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-XwD6pvQK.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-zMb-qLBI.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-to8f1goR.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-B9yuq-_Z.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-BR7EAfmd.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-DTwFADQj.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-DkBXy7hs.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-O8xfayNc.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-BlLw1mwl.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-EaplxANV.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-DY2IZ86T.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-Cevdod-Z.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-BQdyokcD.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-DaWBRrKl.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-CHav70Cx.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-DsYwoF5g.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-BuWhIsbP.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-Cwup7o6y.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-Dt3Z1Jg0.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-yO3kMAsY.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-B054Ntkf.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-DZ5g7yPF.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-CSaqjP37.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-afLozCs1.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-BbPfhKy2.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-CK3gBNDq.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-qZX5VHKs.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/account/components/AccountAssignmentsTab.tsx": () => import("./assets/AccountAssignmentsTab-BVINs2hu.js"),
	"./pages/user/account/components/AccountCommentsTab.tsx": () => import("./assets/AccountCommentsTab-C59slZ2r.js"),
	"./pages/user/account/components/AccountDonationsTab.tsx": () => import("./assets/AccountDonationsTab-BbTSjUAr.js"),
	"./pages/user/account/components/AccountFavoritesTab.tsx": () => import("./assets/AccountFavoritesTab-CiT4FjbG.js"),
	"./pages/user/account/components/AccountProfileTab.tsx": () => import("./assets/AccountProfileTab-BaihDKzJ.js"),
	"./pages/user/account/components/AccountRefugeCardTab.tsx": () => import("./assets/AccountRefugeCardTab-DzudKcXM.js"),
	"./pages/user/account/components/AccountRetreatsTab.tsx": () => import("./assets/AccountRetreatsTab-DPRBjsqm.js"),
	"./pages/user/account/components/AccountSecurityTab.tsx": () => import("./assets/AccountSecurityTab-BgQZNlnu.js"),
	"./pages/user/account/index.tsx": () => import("./assets/account-DpClNXpr.js"),
	"./pages/user/auth/AuthPages.tsx": () => import("./assets/AuthPages-D5ZKQ3BZ.js"),
	"./pages/user/auth/forgot-password.tsx": () => import("./assets/forgot-password-C_NS0hnl.js"),
	"./pages/user/auth/login.tsx": () => import("./assets/login-Bcky_ew6.js"),
	"./pages/user/auth/register.tsx": () => import("./assets/register-CLSqCZAv.js"),
	"./pages/user/auth/reset-password.tsx": () => import("./assets/reset-password-DjnJRlKp.js"),
	"./pages/user/auth/verify-otp.tsx": () => import("./assets/verify-otp-B5_tyuTW.js"),
	"./pages/user/dharma-voice/index.tsx": () => import("./assets/dharma-voice-3oSOA7XV.js"),
	"./pages/user/donation/index.tsx": () => import("./assets/donation-33tnfyZl.js"),
	"./pages/user/errors/ClientErrorViews.tsx": () => import("./assets/ClientErrorViews-C4HjTJ_K.js"),
	"./pages/user/faq/index.tsx": () => import("./assets/faq-C6pjkAvh.js"),
	"./pages/user/gallery/index.tsx": () => import("./assets/gallery-DJaYVtAg.js"),
	"./pages/user/home/components/HomeAbbotAndScheduleSection.tsx": () => import("./assets/HomeAbbotAndScheduleSection-DcLV5rqa.js"),
	"./pages/user/home/components/HomeDharmaAndFundsSection.tsx": () => import("./assets/HomeDharmaAndFundsSection-auM64E75.js"),
	"./pages/user/home/components/HomeDharmaAndScripturesSection.tsx": () => import("./assets/HomeDharmaAndScripturesSection-D8KWLrsW.js"),
	"./pages/user/home/components/HomeHeroSection.tsx": () => import("./assets/HomeHeroSection-BI-nu3-r.js"),
	"./pages/user/home/components/HomeNewsSection.tsx": () => import("./assets/HomeNewsSection-Xu09BAtJ.js"),
	"./pages/user/home/components/HomePrayerModal.tsx": () => import("./assets/HomePrayerModal-DaHUHCGt.js"),
	"./pages/user/home/components/HomeQuickActions.tsx": () => import("./assets/HomeQuickActions-C_UT8wqp.js"),
	"./pages/user/home/components/HomeRetreatsSection.tsx": () => import("./assets/HomeRetreatsSection-DAtJGYVE.js"),
	"./pages/user/home/index.tsx": () => import("./assets/home-CsU8HGLi.js"),
	"./pages/user/introduction/index.tsx": () => import("./assets/introduction-D1tdA6jh.js"),
	"./pages/user/legal/privacy.tsx": () => import("./assets/privacy-ChREDw9O.js"),
	"./pages/user/legal/terms.tsx": () => import("./assets/terms-Bk3m8nM0.js"),
	"./pages/user/monastic/index.tsx": () => import("./assets/monastic-DSEE5iva.js"),
	"./pages/user/news/index.tsx": () => import("./assets/news-B8sMz4Ni.js"),
	"./pages/user/news/show.tsx": () => import("./assets/show-e7WPJxyt.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-BQRM27zk.js"),
	"./pages/user/ritual-retreat/index.tsx": () => import("./assets/ritual-retreat-Ao5lPbkn.js"),
	"./pages/user/search/index.tsx": () => import("./assets/search-D81qln5m.js"),
	"./pages/user/volunteer-registration/index.tsx": () => import("./assets/volunteer-registration-BHJSfhTw.js")
});
var renderPage = (page) => createInertiaApp({
	page,
	render: renderToString,
	resolve: async (name) => {
		const loader = pages[`./pages/${name}.tsx`];
		if (!loader) throw new Error(`Unknown Inertia page: ${name}`);
		return (await loader()).default;
	},
	setup: ({ App, props }) => {
		const initialSystemSettings = props.initialPage.props.systemSettings;
		const initialIsAdmin = props.initialPage.component.startsWith("admin/");
		const locale = props.initialPage.props.locale;
		return /* @__PURE__ */ jsx(AppProviders, {
			locale,
			initialSystemSettings,
			initialIsAdmin,
			children: /* @__PURE__ */ jsx(App, { ...props })
		});
	}
});
createServer(renderPage);
export { renderPage as default, LoadingOverlay as n, getDateLocaleConfig as r, InertiaLoadingButtonContext as t };

//# sourceMappingURL=ssr.js.map