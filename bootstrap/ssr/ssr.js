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
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-DE3fv_eL.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-CrPXMYEW.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-1ECKm8-D.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-Cj9Ot4R2.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-D7hNcmk5.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-BIlj2ygH.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-QMfnbuT9.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-DwLiYv0V.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-D7lF31Gy.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-CwpjuZNH.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CIzVPKau.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CsAQzawA.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-CBWOiz1W.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-bEUnIT1l.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-BWEdTqzj.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-CN4T2m6M.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-Cj5x6DmF.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-eoS6fAaT.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-OSY9PVZD.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-DhqOTzNY.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-Bmov-QPR.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-v4thbuya.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-CEP6HJtV.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-CcacgkXx.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-CjeMF-k1.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-BkPaEYbt.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-CUpKDRXJ.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-CprpW5wu.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-A4aqPirl.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-K5aMtA1P.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-Ccnt3uHu.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-BlkV3WcI.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-BKPrN2bY.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-qkEn2b9j.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-l5_3Fh3h.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-3E58se0A.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-HCWyA6pa.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-CCYxcCiT.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-CYo74lXU.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-BF1uvPtm.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-CFcAqA0x.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-agveS-Vc.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-C0EMifO_.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-C7ODkTqK.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-D2rfwcbL.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-LfWHJQB0.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-BeefWZyo.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-RTHZUwsE.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-CD_fRFaZ.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-CxvY2AVK.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-BiNROOVX.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-4aXkqaI4.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-DT97zq0L.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-BSCQoYtD.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-DnPo4LkM.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-uhvFcfv8.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-6oMbdD3C.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-vPnVgc8O.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-C-GNZP6S.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-DLwxyVGr.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-ByT9q4iP.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-KMRVpZ0O.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-omozfPJU.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-_HSpwYfc.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-CE_Z5AcH.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-FaEHF2EK.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-V8USTEeN.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-CinhRaCX.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-B7Bjkw7P.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-BF7CEzgB.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-CpYYMQlC.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-Dzfaf2nv.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-DU2cq7V6.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-B_B9Uvb_.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-CQEihCdL.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-EDrMGsMn.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-AoO8CEAm.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-Dq4DUTIy.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-C1_N9zBQ.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-CP-DN9j9.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-C5k4XSFA.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-DL2Xw76P.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-DB0uhna-.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DSEYGePz.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-Bz_fgEW-.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-BtQ849xN.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-BgLFx-fg.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-GUfCTBga.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-CRz_Gxk1.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DTPtKSL_.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-Dh0BWEZK.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-BV113CqD.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-D8O_QrCT.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-ByIu7Ii_.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-CXCAAqHj.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-famNwxpD.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-B22unIa9.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-D9z7ob95.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-Dv5-nzt2.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DrZXte8H.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-DGmsxwcN.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-BsKSp_Qz.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-CLgw-ngT.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-4rhfEwe6.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-BeMNVbLu.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-EhblT77f.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-WxvxWa5D.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-DMSrnlwc.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-B_9LbVHL.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-B6G9X1cu.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-D04zIBe9.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-DoXvcc89.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-BvGMCVg4.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-D3oB36yE.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-DaUi29u-.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-Btq00rOV.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-Bfi8wEYP.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-D7F7njUC.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-B4HC5RkA.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-Dj4Kin2_.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-C03jcZVa.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-CVd1EoIk.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-JxRPG0KB.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-0uuRscA1.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-DYdU1Dam.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-ZvJ7iLux.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-CNic1b-3.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-Bs5HwTr6.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-DwE75nCJ.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-p_pY0O-B.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-B1nwRTAR.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-Cxe0ULCF.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-C01__R6f.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-dCae05Sm.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-CKo43-9Q.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-CvKivtLu.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DOSb0SJS.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-dRFYHPQK.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-CEu3lwBA.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-BKn3cFHA.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-D3UKlaFw.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-DaWvjmjA.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-DrRWzpSY.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-DhQZHJKS.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-Cqvb4pU9.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-DREGlUeZ.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-BKfD8FEm.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-CwgWc2ep.js"),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-D4x2_bI_.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-BXoxFxm5.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-fawkH3hy.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-ryWGj3kN.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-DepHJVsH.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-C-CKEN4r.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-rQY0TDQf.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-B86g02St.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-C6UJ7evM.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-C8Hu5A-T.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-BYx4vrT4.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-B_N0t661.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-PVuiSKMN.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-Daxiprx8.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-Czvu2R6A.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-CVt2XMEc.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-BZSg7pIN.js"),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-4ykr9gUy.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-BVVu3AXS.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-BLHCtFkk.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-C3YbzuDB.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-CGLI4Z8h.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-CWzxM1Ko.js"),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-BBMiENFe.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-PMuuTSY0.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-LvFqDfnZ.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-OOJZ9jA6.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-n9Bc09YJ.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-DXvyboFq.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-CJzneL6m.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-CgLALPcf.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-CSE-B0kX.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-CIQSK8Qt.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-CLqUVtXQ.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-Dhj-p9yZ.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-xVck8hzb.js"),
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