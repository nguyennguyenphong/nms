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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-B-0VF7pP.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-DduFIoni.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-BrNHCSr3.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-BRjQqcfp.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-CQ5JX1-J.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DVv6Tn3t.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-Cj6-ar68.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-BdAfsRSV.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-_1JVea_i.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-BeZziQSs.js"),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-CVvpd6pk.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-Y7U1XcVK.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-C0lLiDPb.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-CowdmjA4.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-CutZtzGs.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-D0ek8q-8.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-COKI3c_5.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-CPY1EBY3.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-BcC7HAmw.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-CneyMJ4d.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-m3CLn9n2.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-PV2Nxpcm.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-CUTMogc_.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-2nKuCgP9.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-BMpSXcKg.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-B52M3wwh.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-B2EETjuR.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-BLrX1_3R.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-Bgpb9oYX.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-iHL8k9ba.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-DYmFvpIr.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-uZJeDsvt.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-ByqRmdGI.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-DTJxtSdj.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-gkIbuh9f.js"),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-D0dhwMTy.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BPlaarZy.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-DOVrQf8G.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-Ci0yaMTB.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-CdWSn2WE.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-CsVEQWDq.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-qsJFmTn6.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-DAsLzDLk.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-DHjjuPc0.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-C7RoR9Z2.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-DugPku-A.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-BX0V7Wmn.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-LnFQ83vU.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-8lsxGVEU.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-BWi2CZYf.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-B5VJPV0b.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-WSiHnlVp.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-D481I4s2.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-Cg31DMd7.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-BxkJJsrF.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-hCblAzqp.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-CV02-oRb.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-C1C_8w5T.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-sSI-wtYt.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-C5X_wiVc.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-DKoW5BeX.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-zIRth_iw.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-BLmGIqzP.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Cdbk8lMR.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-BhSAc7Z-.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CPFCrERX.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-D2iX7LWy.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-CsMf4qXP.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-CnhBcioS.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-CTzBNmaW.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-DnHs8av5.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-B7f4ChG-.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-XtxjgQN2.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-Dmrx2IWx.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-BG58P-XO.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-8e-VL3Q1.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-j6B8AhFW.js"),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-p9JVJY6k.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-B9itbrtB.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-B9yGuUgQ.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-Dh1sBRVP.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-CCtRBczV.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-C7WTeOsk.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-2ecomU-G.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-CBjcMy1r.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-D6uLtu9R.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CKUpfqfL.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-CUd_sMq0.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-B1lvRVND.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-aQlyRim_.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-Dpz_47PT.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-B6V8uih9.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-CH_QCvvf.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-D-1iv91C.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-BKU7NpOg.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-BETArf-s.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-Bg7ChPFU.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-B4HMGw3S.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-hCNSSFcO.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-Co-IlguH.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-CRJlivvg.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-AlgS8KIX.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-BChN1NKg.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-CZN3nJyN.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-cmCWK7A4.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-3u1HGUQ1.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-BXfVb-oq.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-COqbzE9q.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-CCO5mrqm.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DBVH8VhZ.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-BDMVasmq.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-bgxPeaPh.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-BW4-9Bzb.js"),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-DRQ3gezW.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-B1l6wdii.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-CRww3R84.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-BmfqNRu2.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-XAh9M3fC.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-CArJkGlZ.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-D2PnLMEm.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-B20DcQd2.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-_bjMqu-0.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-7tqU2D58.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-BB1lzeKI.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-Bpc5B771.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-Cd46BRkI.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-Bi7Pz4xg.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-C7vo6Y-6.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-Dy6zAPNH.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-L2piqCMk.js"),
	"./pages/admin/user/show.tsx": () => import("./assets/show-yxVTAf4u.js"),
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