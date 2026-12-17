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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-DsW58t_k.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-Uh72I07N.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DOTwY0od.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-DBsNAhUa.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-BSAZaEnU.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-AsMpzsDM.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-DIHnqjNe.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-DG3dWhIE.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-CYy5kIab.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-D-ttnnC0.js"),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-DN35MQcA.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-BlleRYC6.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-D9G4PCir.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-CMtlOLgX.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-GXSMsIuX.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-CjrpaUTG.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-B7ddJeIy.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-CDmjulKo.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-CHuJ63n_.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-BkwN16ku.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-DoEFIsOK.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-DJxDUAD8.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-CciYyhxy.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-D-cNzMU6.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-D-A9_5wb.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-BNYFj554.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-BlpE_lJm.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-CbLtLH6C.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-mgNtbfzk.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-qNyUJXmD.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-DSPvPDu_.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-B6J55tdY.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-6ES38Gw0.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-filSeIkD.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-_oXlEpXO.js"),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-DmDhmI2v.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-D2famedw.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-BMaT8fu4.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-c5rP2_-G.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-Bhf8inEk.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-C85CVE3F.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-DTIMeVb6.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-Cz7f1dbP.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-CU_z6Nld.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-CFMZcZiz.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-DHaQAUgh.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-HG4TRZ69.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-YDv9tK9l.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-B-fLebB4.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-DP6puV9b.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-GC7Z4dn7.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-Ah5IaNbp.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-C8RSVcnb.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-CYvBS6gC.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-D9IDpuXb.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-N0nfbInt.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-Di_cxg_o.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-zB2rwHoQ.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-aE6I5zg2.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-B7aRa4i6.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-RK9rivuZ.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CijHmc6C.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-BYsmuGXp.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-CtrmthJy.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-CVRs3nMf.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-CRBY4R5F.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-ypXaWRuW.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-CbWulOtq.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-CR7VY-sQ.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-zhR23lRH.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-Dr3hKmTq.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-CT8F0Q-c.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-cecrjnS8.js"),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-ieYSD6T2.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-BpcRsfue.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-CM-RJ6aY.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DPe57YDL.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-Oz-EfdoB.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-BqIUZvG1.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-_3Ck9iSr.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-Cn4nLqmn.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-DQuar4Lh.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CRAVYERJ.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-A-wVVDpv.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-DV5Wy6-3.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-DMgAZ7gp.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-Bz0CJUFb.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-C8qjxh5W.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-ByNxVSAd.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-D5rMuTiW.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-D8nFauHX.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-B_utMDoR.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-DfZI_a7o.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-Deev4NQh.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BDHOXqj4.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-B4JGpl5u.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-pQsruV-C.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category--9tRZClF.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-Chr_Dbux.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-Bsbpz7wd.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-DhE7IjsK.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-D-mEF0IH.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-Dw-UbpVQ.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-CIZF5YCw.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-B6UApXMC.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-Ce8b0u1n.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-CODqL5fy.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-CBjfnqgz.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-BrmUJCQc.js"),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-S1CSKjyD.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-uKN5PsIu.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-CKFrXRe8.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-Bo5o8yrf.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-CFyJe9c4.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-Ca3dWT6e.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-CkOv06KQ.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-ZDiflA96.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-BS8YusCD.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-BU8WrJn6.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-pIagxJyz.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-D4NHJWXs.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-D7n8mCV5.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-C3NS55Lm.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-BxRUd1Vu.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-Bij6S8bl.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-BRI4UVaZ.js"),
	"./pages/admin/user/show.tsx": () => import("./assets/show-Bp6B2_uB.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-BenMf91S.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-CbdSqjYW.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-DSmQe4mB.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-bXICIfTq.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-ClWaVRTZ.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-7rt9vXti.js")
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