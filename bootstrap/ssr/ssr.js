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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-DqK0UqZT.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-9X7cRU2N.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-BmT_DLUJ.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-Bx4WQ02e.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-DL9AEtGf.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-C8IITphu.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-DsEEiEQp.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-BkMjmGW3.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-Bv3LFhwP.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-DGV7q7xn.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-Du8niHWa.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CRARJcJG.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CRKMyPR1.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-57ifZ7Xd.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-pTogSFBH.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-D8OaGkx6.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-BKV8nQSh.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-6keFWUQX.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-Db7K9aIB.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-B2Q5fft1.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-4hu0jqL_.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-DXFslMb7.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-DM1s0cwh.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-Ccckkfvq.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-CfBrNqb2.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-CDfNEd6H.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-qnzmfGfk.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-CNZ5BSUR.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-g_CYugTj.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-DhIAtkxe.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-CCGvpKde.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-dykrERQz.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-6Oaoikdo.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-n-i2wrOQ.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-C2lKq7kZ.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-C6vBUKSj.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-C0sjEcy5.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-VX6JGX7Y.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-v4HwYmJN.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-CgJYMf91.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-GKU0JMcf.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-DaRtGXRu.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-DrcCGq8n.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-CIXOyVPC.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-BtOp4QNm.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-CAHW3gsq.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-CCh5tRV8.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-8wodPU_M.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-DHr003LS.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-0ZwiMh8T.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-m5vpxNp7.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-D8elI6er.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-BIghcpF6.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-DJJU_Lu1.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-jfWMg8PX.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-D7ZrOTwK.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-DLf8fJgG.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-MufSH9L0.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-BIN6HA58.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-DXHei0Jf.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-C8RR49uo.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-c-Uq69jJ.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-DLOK2CTf.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-C5XJSF1Z.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-BTdCUUNq.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-CSkIaXTX.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-D3N-884Q.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-VgbJCVfQ.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BNjRWRIy.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-BuDK2r37.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-DE9H3SYt.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-BRzTHtH9.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-C_pYWJUA.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-CiDipW8F.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-k5DOyJHe.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Le9OkCO-.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-Dg7270r_.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-mi1pkaUc.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-DZjQlmgr.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-C_HBPYDx.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-BxFHaUgq.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-B1oJHO9C.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-CC1LbZ7_.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-gykNQee3.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-OCaLBRcN.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-C0yOtCrL.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-CcLBEjxE.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-CnD0zVU9.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-Hew4FerK.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-eVJ46VM-.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-CAi_SX0z.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-Bskkzrge.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-BRj1lOYS.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-Dkf4vtzK.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-YwU4IQ-d.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-ChdppjDq.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-C7hWFQEm.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-pvLjanB_.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-s_6_hHkg.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-C_06m-_M.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-BKKYp88T.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-BE2C6prO.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-UXuPmCWi.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-DZCsjv0u.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-vMSfMIFk.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-C0Djlgan.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-GcDD4MI8.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-u5dbGEyt.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-BQaP568-.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-BRWMzUDY.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-BQ34Hmcg.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-CUqsgf6Z.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-CtlmQ1Pd.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-CB325hN1.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-C3_sbxx_.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-CxIqwStY.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-Bu-a_yQh.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-C9pa13jS.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-CVk8Hg0P.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-C-TJnmb_.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-DoHaB7Qq.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-CuxEjHtm.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-CFgf2bgH.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-BpQRtxT0.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-BLeXaa9T.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-C_fxTfLf.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-Br6jsMBt.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-BfgvFk5b.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-CUltVqka.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-vpBbBKgo.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-Bui-t-q-.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-fkGaXU_S.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-CqANRgCh.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-D2hBPuhQ.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CRqZJvPt.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-Drl6zVWr.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-CR5YFAUz.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-Bm9a__Wm.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-JzVNmHs6.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-BeRSnnGE.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-DlaBr_-6.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-C30uY00E.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BEInWg8I.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-C8W59ScO.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-CzO3WgYN.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-haN4O0tD.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-guxTdc45.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-DvRk9sgW.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-BAJ5sjm-.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-B223YDft.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-4kho_8EJ.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-DXNNlKMJ.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-slJlDiRI.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-Bxm6TYAa.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-B0pPgDbO.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-B7VWIopP.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-qBruBCOi.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-myZVwoFw.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-zXTw-Kzz.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-7rgoRX-E.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-CaN6ri9h.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-JbzjrZHy.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-DnmPhxmo.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-C30rtP9w.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-BwSDzDQp.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-Dr9UHe72.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-B0Ch6Y8J.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-B26B8yrW.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-KXPIW5gp.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-C1kr6TiX.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-Ds6O_MHi.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-BiXvQ57P.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-DcJn9br5.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-DHwYEPg-.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-tWwYhOmW.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-DNR1i2_k.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-BlCkkj2-.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-4YeHKNRC.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-CDFX0Em3.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-DxbKSNx4.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-ZlY8E3F7.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-BwIIbdjw.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-BxKZYl9q.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-L-oDMcUq.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-DbKXA8T7.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-Dyxva_Vx.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-CpeVC146.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-DV8GCCn1.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-Btjkw3jB.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-BvDWp-BF.js")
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