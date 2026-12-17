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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-CZw6Z4OC.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-Dd5uVYp7.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DsDDf84Q.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-CLFJyu4j.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-DLGG-IBc.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DMARfI47.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-DB-Ch9uT.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-BigCfaOt.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-CreIHceZ.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-DNXljC7Y.js"),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-CM8LOOkM.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-D4-Yi_hX.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CONSck7G.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-BKIzhMyK.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-B2aDnuFY.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-LfQb-RWp.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-CE8TqO0j.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-DYqJdGqM.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-DeKzQGcb.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-BOZf9jx6.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-CQbTGEAB.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-2LtVOmdw.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-B-_36mhI.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-BWevhcWz.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-adSfsgZU.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-x24xPpJP.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-C9GjPKf-.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-BsG_ftbS.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-_fLTjDb-.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-Do62-Wv8.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-F-Ivs07R.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-Pl0LlWhh.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-Bm-BTesk.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-Bqrsifkh.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-HbPWvYpP.js"),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-CsQjvI4P.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BWH_G3h6.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-W_TLSIRl.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-D7Z_BylG.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-B1pTmrU8.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-9aUZ94AT.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-DSbuBLgN.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-CHyelyJN.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-BOBdb645.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-BOfrsO3U.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-krgpOxc3.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-BGArQbj2.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-DlMVxtyo.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-B0S0Ot-j.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-C6T7xN1C.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-BA_uVVrd.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-cHWUlBQp.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BMq-lT09.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-Bxj1X72U.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-Zwvi6dye.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-CUMD09t3.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-f2qRMT1S.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-iQg-PHVj.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-B_3kYORb.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-DwqiNYeb.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-ijzSxknr.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CPVdybw8.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-B0F6mU77.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-DFxe9w4Q.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-D18fwK8M.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-BAjpj8zC.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-BQciFrbv.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-DsOXbIW7.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-DPxktZtg.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-WujcXzW-.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-lCItKDwM.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-CIJf0WJ6.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-DRBZp8yO.js"),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-K7EJKZs-.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-BxUK8MGu.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-Dv2qLjL6.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DK_HFBTc.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-lawnEnHf.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-bal2sNd-.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-2bAJI4tS.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-xPdxW5fO.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-DLul1OHz.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-UP11bWxN.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-BKjG4pj0.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-BCL_GsmM.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-CbKiSZBv.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create--nfWAhBZ.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-CtFX9_VI.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-CZtb9Tqv.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-CmYGTUkz.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-BEOgM4vG.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-CKvaHim7.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CDlZKuZn.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-C23b9Dpq.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BbnG_wun.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-B_mv-BKD.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-BcpXwvbZ.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-BWJQNHvu.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-C9KsIdrN.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-B9XDZmIF.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-D4LMKS5r.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-DIrIPdH0.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-ChmKnfei.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-CVS2HjSG.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-ChspPFjn.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DUlofNf5.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-pY3rerV_.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-DEG0PoqI.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-BWcS_KoM.js"),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-V-Kd1I0D.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-B2S9iVmN.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-dYIC6jN2.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-FEALjFj4.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BWAavGDR.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-BKVl26LM.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-BBDYWNag.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-BILA2XA5.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-BfAvvdDf.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-CR5iYEKG.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-DzaIx0Kb.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-7MuZrUAM.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-CRaLKhQR.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-B9um4t2p.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-DObx7etf.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-B9ASihRD.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-CTCU6N_U.js"),
	"./pages/admin/user/show.tsx": () => import("./assets/show-BxUsmyQz.js"),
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