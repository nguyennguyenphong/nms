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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-Bebj13-7.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-BPFmtFa2.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password--ISjk4x0.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-CfAyBYuK.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-CMOdXBAt.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-D6sQBmPL.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-BI3trjp3.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-ChWTNzcs.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-C_TN2al9.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-0qK9-gsQ.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-D5H9-xmF.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-DZ_NAIXP.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-D_1nJD8y.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-DCc3zQDB.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-B51TVqf-.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-BJyHt0vt.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-Cp26lVWh.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-DO9VqpcM.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-B5CcNqht.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-DUYzmVuc.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-kn1Sk3-X.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-BYjpvELZ.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-DUbm1ZMq.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-DIrOzTb6.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-DO-OSU4d.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-C82VopyO.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-DYVE7p6s.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-LgXu8ljT.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-xHs1qKan.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-BRoryGnW.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-CTDP3NhO.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-D1SYHlAm.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DYfzP0hV.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-CSfaE0hL.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-Cbmg29Ya.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-CfRqLZJr.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-C-R4oRKV.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-BlFr--W-.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-CKpUfQu7.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-NivpSFsR.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-CTmXRkhM.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-C-kHlpIM.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-B9LcLxwf.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-DhIlDk53.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-Ce-eGCqN.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-Srv0QlK4.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-NoN5ZzgH.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-BgluHMk3.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-CZYk5RcF.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-DdjHGxbN.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-ov9CaLgx.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-C8mHO9EX.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-B-nghJL_.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-CZQbyrAB.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-D9Hx-S_Q.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-CqGakQNc.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-_laHAFy0.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-N9DKF8hJ.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-5Wcz8ULB.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-C5LzX-sH.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-BVMUBWu4.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-CeZvvcgf.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-F2IbwCuA.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-D2gASmjW.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-D7POHfix.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-3w0aLwWY.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-BbMAVeFc.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-CjtmevSx.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-CtxsRGy8.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-DW56aRAx.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-DK0VL9AL.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-DqY1S5MW.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-DKhe4wpI.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-CmlQ_tQ4.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-C4BFE9tp.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-D81h4cTA.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-D4M5rTvX.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-CMm7M9fA.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-BJbhGZWd.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-d74j--bQ.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-HHpjK-pw.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-fya3jYPg.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-BC9pYGlZ.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-c5HU1633.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-C7yxUIRb.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-CGI6QFie.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-8JRBDHNI.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-DK_1mUK0.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-BeTcpjyv.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-XUlDiYYS.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-NE4BAPtY.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-BvxoWNlu.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-Dhqh-Brq.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-D5qZWkSS.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-Bekd8rDg.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-BMUQG4Ox.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-CZKiLB-c.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-CU-UDQZ9.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-4XqVTbKh.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-BK-xucU2.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-SDEgP8xL.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-eNo9Zx6T.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-Ddyb7Jyh.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-DV3sJ6FE.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-DjvBuKNO.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-CpwKQEtU.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-2vpFZGE3.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-cNdWljzF.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-qAEOe6T5.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-CYvRd5ac.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-BMi__CET.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-Dp-EkQHa.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-sNanpBrt.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-BiOwqqmF.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DsvbmgFB.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-DREZa1Zi.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-qI8OX6Uf.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-BxE_3y5n.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-rjUVY42o.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-Be_exCHd.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-Ce-IwRR_.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-fvnINaKc.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-CQcccPEq.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-B22wsjjC.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-gxAK16sC.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-BWiPGj79.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BGFjo_oG.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-CJDNmKb-.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-BcwaoCgj.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-9WOTURri.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-CKfuwE0x.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-BUBvxKuU.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-m69Z1QsQ.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-C5FsTeOf.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CcehJ0MJ.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-CtdKL7og.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-C780-YZ5.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-BCruwiaC.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-CgCs29Mq.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-CyFr6jFS.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-LavroEL-.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-DD112mBS.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BgKtWgjf.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-DlgIiwxq.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-Bq7MIuUT.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-g-xOC0K4.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-BVds42yO.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-DaPqvkob.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-DnXIzTXQ.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-C0VjtZcQ.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-BF7uql5F.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-DyXC8HTF.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-CVZj9t9g.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-DjwvOtJ7.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-D2T7yB8J.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-ClxJpxzc.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-B0iSKhdO.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-DmP72HU2.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-DD21CLQC.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-BSw-Druf.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-jzzN_SCl.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-DjFWIp8V.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-CwzInd1N.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-Dk8HEP3p.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-DV_j__zo.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-D9dy2naq.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-Bt0W73U8.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-DZVF2GPv.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-Cm4pbtdQ.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-DrXvG4lN.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-pCiQIm-p.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-DbTXqT8G.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-BjTZ4I0j.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-D_nKoidw.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-Cft4nKPZ.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-BbB4Z5Si.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-NARQE4uC.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-BZrPdK4p.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-KVwiODBa.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-Cf2dKOGJ.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-3thuZsBr.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-C59vaMFZ.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-CWJdW-RV.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-BBiyzuMC.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-sVdODvNJ.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-BdwHZ_aL.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-rjbTaBwj.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-BIHx8aQK.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-BgDbYFcl.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/account/components/AccountAssignmentsTab.tsx": () => import("./assets/AccountAssignmentsTab-0ie2Tyy5.js"),
	"./pages/user/account/components/AccountCommentsTab.tsx": () => import("./assets/AccountCommentsTab-BP18lI4R.js"),
	"./pages/user/account/components/AccountDonationsTab.tsx": () => import("./assets/AccountDonationsTab-CuDPYaK6.js"),
	"./pages/user/account/components/AccountFavoritesTab.tsx": () => import("./assets/AccountFavoritesTab-BD8R4Myi.js"),
	"./pages/user/account/components/AccountProfileTab.tsx": () => import("./assets/AccountProfileTab-XIXJHwgB.js"),
	"./pages/user/account/components/AccountRefugeCardTab.tsx": () => import("./assets/AccountRefugeCardTab-DMgRXscU.js"),
	"./pages/user/account/components/AccountRetreatsTab.tsx": () => import("./assets/AccountRetreatsTab-C1dgo-I-.js"),
	"./pages/user/account/components/AccountSecurityTab.tsx": () => import("./assets/AccountSecurityTab-D7dAH-ay.js"),
	"./pages/user/account/index.tsx": () => import("./assets/account-BWfPhlu-.js"),
	"./pages/user/auth/AuthPages.tsx": () => import("./assets/AuthPages-BBUQ2o-0.js"),
	"./pages/user/auth/forgot-password.tsx": () => import("./assets/forgot-password-DW-B75HX.js"),
	"./pages/user/auth/login.tsx": () => import("./assets/login-B0ACvkM0.js"),
	"./pages/user/auth/register.tsx": () => import("./assets/register-F0R57TAn.js"),
	"./pages/user/auth/reset-password.tsx": () => import("./assets/reset-password-CzrVtcMj.js"),
	"./pages/user/auth/verify-otp.tsx": () => import("./assets/verify-otp-BRoZ1WCU.js"),
	"./pages/user/dharma-voice/index.tsx": () => import("./assets/dharma-voice-IlaeYJSY.js"),
	"./pages/user/donation/index.tsx": () => import("./assets/donation-CSrVc0Qa.js"),
	"./pages/user/errors/ClientErrorViews.tsx": () => import("./assets/ClientErrorViews-C4HjTJ_K.js"),
	"./pages/user/faq/index.tsx": () => import("./assets/faq-VIskgLMs.js"),
	"./pages/user/gallery/index.tsx": () => import("./assets/gallery-DJbQXa8o.js"),
	"./pages/user/home/components/HomeAbbotAndScheduleSection.tsx": () => import("./assets/HomeAbbotAndScheduleSection-CbTlIkeB.js"),
	"./pages/user/home/components/HomeDharmaAndFundsSection.tsx": () => import("./assets/HomeDharmaAndFundsSection-DbSIB30y.js"),
	"./pages/user/home/components/HomeDharmaAndScripturesSection.tsx": () => import("./assets/HomeDharmaAndScripturesSection-elhS8mYF.js"),
	"./pages/user/home/components/HomeHeroSection.tsx": () => import("./assets/HomeHeroSection-CgtB_IaZ.js"),
	"./pages/user/home/components/HomeNewsSection.tsx": () => import("./assets/HomeNewsSection-DazRM_q2.js"),
	"./pages/user/home/components/HomePrayerModal.tsx": () => import("./assets/HomePrayerModal-CN7CM7_L.js"),
	"./pages/user/home/components/HomeQuickActions.tsx": () => import("./assets/HomeQuickActions-Cl2pdoJ2.js"),
	"./pages/user/home/components/HomeRetreatsSection.tsx": () => import("./assets/HomeRetreatsSection-Cldji3Wu.js"),
	"./pages/user/home/index.tsx": () => import("./assets/home-BRHVnoLt.js"),
	"./pages/user/introduction/index.tsx": () => import("./assets/introduction-DDT33MgW.js"),
	"./pages/user/legal/privacy.tsx": () => import("./assets/privacy-CIXP3rA8.js"),
	"./pages/user/legal/terms.tsx": () => import("./assets/terms-Bj2jBgNn.js"),
	"./pages/user/monastic/index.tsx": () => import("./assets/monastic-DImtkha7.js"),
	"./pages/user/news/index.tsx": () => import("./assets/news-Bkneshwb.js"),
	"./pages/user/news/show.tsx": () => import("./assets/show-CgLCAbrn.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-CtzOPxRz.js"),
	"./pages/user/ritual-retreat/index.tsx": () => import("./assets/ritual-retreat-DMF373Mp.js"),
	"./pages/user/search/index.tsx": () => import("./assets/search-C_DNhZi_.js"),
	"./pages/user/volunteer-registration/index.tsx": () => import("./assets/volunteer-registration-CoXvhqRp.js")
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
export { renderPage as default, LoadingOverlay as n, getDateLocaleConfig as r, InertiaLoadingButtonContext as t };

//# sourceMappingURL=ssr.js.map