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
function InertiaLoadingProvider({ children }) {
	const [loading, setLoading] = useState(() => typeof document !== "undefined" && document.readyState !== "complete");
	const [activeButtonId, setActiveButtonId] = useState(null);
	const pendingButtonId = useRef(null);
	useEffect(() => {
		document.getElementById("initial-page-loader")?.remove();
		let initialDocumentLoaded = document.readyState === "complete";
		let activeVisits = 0;
		const handleDocumentLoad = () => {
			initialDocumentLoaded = true;
			if (activeVisits === 0) setLoading(false);
		};
		const getButtonId = (target) => {
			if (!(target instanceof Element)) return null;
			return target.closest("[data-inertia-button-id]")?.dataset.inertiaButtonId ?? null;
		};
		const handleClick = (event) => {
			pendingButtonId.current = getButtonId(event.target);
		};
		const handleSubmit = (event) => {
			pendingButtonId.current = getButtonId(event.submitter);
		};
		const removeStartListener = router.on("start", () => {
			activeVisits += 1;
			setLoading(true);
			setActiveButtonId(pendingButtonId.current);
			pendingButtonId.current = null;
		});
		const removeFinishListener = router.on("finish", () => {
			activeVisits = Math.max(0, activeVisits - 1);
			if (initialDocumentLoaded && activeVisits === 0) setLoading(false);
			setActiveButtonId(null);
		});
		const handleBeforeUnload = () => {
			setLoading(true);
		};
		const handlePageShow = () => {
			if (activeVisits === 0) setLoading(false);
		};
		document.addEventListener("click", handleClick, true);
		document.addEventListener("submit", handleSubmit, true);
		window.addEventListener("beforeunload", handleBeforeUnload);
		window.addEventListener("pageshow", handlePageShow);
		if (!initialDocumentLoaded) window.addEventListener("load", handleDocumentLoad, { once: true });
		return () => {
			removeStartListener();
			removeFinishListener();
			document.removeEventListener("click", handleClick, true);
			document.removeEventListener("submit", handleSubmit, true);
			window.removeEventListener("beforeunload", handleBeforeUnload);
			window.removeEventListener("pageshow", handlePageShow);
			window.removeEventListener("load", handleDocumentLoad);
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
			if (nextSettings) setSystemSettings(nextSettings);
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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-CP9_ByA1.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-D268PN5n.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-Rn1LCODl.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-BYSrNNAl.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-DJBKk3pV.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DxhO4Rxo.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-DeCFNmzh.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-Dwr2J22M.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete--qvuipAp.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-ZpnYGyFC.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-D5idDYQv.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-Dmwp7Sps.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CIwL_7yO.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-CU-v43_i.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-DCz104A9.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-CdtSfyYF.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-Ddw18I6C.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-BYboX5Xy.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-CeYwB9cH.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-CHh-RJnI.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-Cda3Qy0D.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-BLEQ10Fj.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-BcvcIRg5.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-arIpU5-f.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-Crf93YUK.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-BlMv97Rt.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-vjrK17xf.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-2lqiPwf7.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-DmKaeD1H.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-Cm9CWPCo.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-bjD8gk6D.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-CnckU7hT.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-Zj1KYep2.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-BtPRJ81Z.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-CL6wUoIs.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-CFZCqD3r.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-D1smaucc.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-B7rxaNVB.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-BPiiFlUB.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-BVG9QSHr.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-BnpwE1mo.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-Rh_dmzxA.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-KwYuWJxj.js"),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-8t925mn9.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-np3UvnrS.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-fAGVXyQH.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-B9BV-8tE.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-CfqVNF62.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-D8OJTKn1.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-B0iItNaN.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-ChgGGrpu.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-Dop0co_7.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-B_-bM-3Y.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-CJSYPiHz.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-CIUIkky-.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-DyeeoYhR.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-BJQumwNn.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-Btqd6y-3.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-B5JvoUui.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-12O0bDES.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-Bneidn7H.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-DC2dNrCn.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-CD5JvWxZ.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-DdbOZcdH.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-CIV8bC40.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-DIVRnr6w.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-24A3neof.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-Iz9xl1Uz.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-0Pnk0JUI.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-C_5z3C7U.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-DLwXBX-i.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-Cp5Dujux.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-BPp-06tp.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-0R_0xJtw.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-cxF951ZG.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-CRBG-0a7.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-DtsZe_J6.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-D6pDfzFH.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-DI4jY_Cz.js"),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-ZpJghROM.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-D3herpoH.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CyFbsimw.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-8MoZGU2Y.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-D1QOnqDm.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DVUQT-C_.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-DDolCHI7.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-BIIH3aUp.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-E_DJs9Z4.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-Cbzk6vba.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-BhpzLwpx.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-So1k4uVe.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-CzNM1Ma0.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-Bllip_yX.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-CfIbqRUo.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-CUUqfaqf.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-2Y91DSe-.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-DqWqpPl6.js"),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-DDfqa_bb.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-CSIzj0Bw.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-CZD9OJic.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DV9I8lG2.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-RC1JkFIm.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-C3X5uEP1.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-CraER8Wz.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-BN4mlmhX.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-D1210SCo.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-4ky8jSPJ.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-C5Zw9kWg.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-4bJFwQ_v.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-TZ3-9FSh.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-CKIeSaQn.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-W3_hW7PI.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-DJQzcbVX.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-B8P7P71o.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-CXHcDtaF.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-D9qCEPW7.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-CfHBKIFu.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-Bw1eaIWi.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-CdtMUMkY.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-BSMhUvXG.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-D2WtPgGS.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-BtnkJLQc.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-CDHcxJaS.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-BFFbJ-cl.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CLb5Kz_U.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-CBN0erAP.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-MT0YeOq8.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-BkNQ9kVq.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-CAI7GvRQ.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-BtpJeE-6.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-DcQf_Mxg.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-Cn6FQfWj.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-CSYxs9g0.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-y5-Bs-AY.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-DMu8_wqX.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-DjvAM7Zz.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-hw46Z12a.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-BuHxMkpp.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-B5GItaWe.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-BhX0_4dA.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-Bluu9xnE.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-lU70UqIQ.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-CHI0F_Nn.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-B-T5MP0A.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-Drz-BOuI.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-Cyol0rAY.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-BY9H4CZh.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-vJd3Dbwk.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-CWXqjarZ.js"),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-AoMYzx1J.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-BmATV_gg.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-B27VWppI.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-y055ZLwl.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-UrHwBb9B.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-Ct69kkM5.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-CzQ1__fp.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-DpqkGwOU.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-D6OkbPjc.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-CGLWinnd.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-CJDq_to_.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-Ct4Y8W2_.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-BdXlCfDL.js"),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-BUdsVzrW.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-5v07lvx7.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-D4L0K4N1.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-pmfAqZ1T.js"),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-W57WVnFd.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-CuTKo_VK.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-DXZEnU1X.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-t31ZktXw.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-CR4xil7o.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-DuSnSIbz.js"),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-BXdvgqa1.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-DOqKkeR_.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-BEPn9My8.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-ElNZOZvQ.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-RCy8oo-c.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-CfokJO5g.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-CnTZwsjO.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-Z7ma8Vbj.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-D1iXsrzO.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-C03vcjCi.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-w8Ucbr1Z.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-CSYnERl7.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-ZyXEREYY.js"),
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