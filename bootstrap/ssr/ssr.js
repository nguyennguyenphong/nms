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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-CUKqm0G7.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-C3CNSffE.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-Zoz4kjVf.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-DPil6XU5.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-Dqx6vJnf.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-CN2TDmII.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-B5s-njQl.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-ClzTUkos.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-BDYIi41y.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-osKc5Qfy.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-CJkebiVX.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-DyGbRGjw.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete--6IvG9aU.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-DJUAtirb.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BfY_2sVn.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-DMERnom5.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-Bp4WHjh6.js").then((n) => n.t),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-U5d8Y5h2.js").then((n) => n.t),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-B2trUTFb.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-Dq1Rt4TY.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-C2qE6Jdb.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-EhNQuG_H.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-RKENyenm.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-DSI8AUwg.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-mnyfMQM0.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-2FlvH_0F.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-CDxRLKzH.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-OEKw4KT7.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-kwwJJNah.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-MnKcKJEe.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-D_0X6ODO.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-hMN0ORnd.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-DRBSVLmX.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-DIdZDNm7.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-Cq01Tk0Y.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-4c2hEcb3.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-B1Z9tLJ8.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-zOE4taLs.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-gAAjzSKt.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-DsnBnKqQ.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-V6OjhW5F.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-SX5R9qd-.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-B5pu3UYw.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-DUK1bSxc.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-DyKyNJew.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-BvrjWCr5.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-DR9gbhUr.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-DQWjCpoJ.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-BGjTUV68.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-DH9OlMzO.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-BqVw_HkX.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-CM6t17Kb.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-K0majmrE.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-DbmcBAL4.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-C3XOnEkB.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-CnuT8d4M.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-DvunbbDa.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-BAGoaSfy.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-BQvu6uku.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-DpakLqad.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-Di2cUNS_.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-D5Te_VH2.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-BzKkJru9.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-jrT53X8d.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-P6QJt6XV.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-Bpo6IWc7.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-6LnotqVg.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BqIEX8GO.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-et7l8sap.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-BoMXCurn.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-GfGJVmKC.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-Cckep04v.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-Bc9VJTAT.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-BasuJUFV.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Bga76siW.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-DWE94FNN.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-CIDKOb54.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-CvteqiU6.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-t2LpNzkP.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-BKySBhbe.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-DTwh_m2_.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-CwXVElrO.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-CtTgTRMZ.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DUWX98yR.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-DvKJMEdB.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-BZT0eUL1.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete--I9q_yra.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-DRlZhmLZ.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-id_VkDpm.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-MhtIfLUa.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-CJXTuDV5.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-BhY9LxJc.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-fG1OA52a.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-yAGIlxX1.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-BHZFWypb.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-DZcfJ0eV.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-2pem9x8h.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-DrLvKPwH.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-B6k5fVdV.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-D3D-Eqpi.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-DxZijU5-.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-wcxW--nU.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-BO0SW8VK.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-3_i7P9ct.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-CH7xABUk.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CnbQoNxo.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-CEZUAx3Y.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-CPaBukLi.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-9tPUNoD8.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-yzok9aN1.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-BxmXvtkG.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-BF-ucSq3.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-DT_V2xCn.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DCvvL86h.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-CjAOkjCs.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-C9bIO_fa.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-pyDhBf9p.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-BSLnMPue.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-CoZFtHFX.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-BnF2ggH7.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-CWB_FJOQ.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-8TiCg7tG.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-CGFq0r5q.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CyuWKcHo.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-2AR8qzwn.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BrbNBUBj.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-DZ28zuNQ.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-CChiLA6T.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-DFIAZGLS.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-CrxA1583.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-pODh9xMM.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-Bz37NYJj.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-jcAOHHYU.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CJeLcP6e.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-QifEKOAd.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-5i1Eu4ii.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-BHVIuvo0.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-pKCYP4Zm.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-CGHwU9pf.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-D0qs2WJ2.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-CBHXrpcg.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-CsNBtxua.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-C9DaDyNo.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-Dsfr5b6W.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-WXjK4xIP.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-BRGWACb_.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-yQzW_8VX.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-Dp-Q45Hx.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-CmTRCwkp.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-DZj-c7mQ.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-bw67shCW.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-DbQ2RjXN.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-zbt33ZFB.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-DYUOzFKF.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-q7eyzYjm.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-DMih47tZ.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-E_gfXX0P.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-6dqTbyzI.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-C-9v5PQ1.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-DW97Z1e0.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-CIfeeI9R.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-C4lFB_nx.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-CrqIhRk3.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-Dp5zy8e-.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-DzZVYiLI.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-DY4Ekhul.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-BpH6kfY3.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-BtDWJ6c6.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-BM1EOpII.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-Zr0Pm7A2.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-B6NKBcFa.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-XnZte7Y1.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-BzBHADQN.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-D3eZ5o71.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-3wQ7DgOj.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-BkT4QFpj.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-Bfvp-ZNO.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-ClEk2UkN.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-DHWxwMPK.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-DoaTdsnE.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-Tl6rlmil.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-C_5xOfIM.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-Dng_DpbV.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-SU4ECoOc.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-YQndCA5g.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-ClCU64qQ.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-DkCAnEYA.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-wwCVFi6l.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/account/components/AccountAssignmentsTab.tsx": () => import("./assets/AccountAssignmentsTab-BoybRPT4.js"),
	"./pages/user/account/components/AccountCommentsTab.tsx": () => import("./assets/AccountCommentsTab-ITKKOEDx.js"),
	"./pages/user/account/components/AccountDonationsTab.tsx": () => import("./assets/AccountDonationsTab-CCO-Ah8j.js"),
	"./pages/user/account/components/AccountFavoritesTab.tsx": () => import("./assets/AccountFavoritesTab-C5W2mbpr.js"),
	"./pages/user/account/components/AccountProfileTab.tsx": () => import("./assets/AccountProfileTab-C8Sh32U4.js"),
	"./pages/user/account/components/AccountRefugeCardTab.tsx": () => import("./assets/AccountRefugeCardTab-BmuNnIDC.js"),
	"./pages/user/account/components/AccountRetreatsTab.tsx": () => import("./assets/AccountRetreatsTab-TBc25f4f.js"),
	"./pages/user/account/components/AccountSecurityTab.tsx": () => import("./assets/AccountSecurityTab-Am0POZAX.js"),
	"./pages/user/account/index.tsx": () => import("./assets/account-BG7Kr3a3.js"),
	"./pages/user/auth/AuthPages.tsx": () => import("./assets/AuthPages-CEECHnwQ.js"),
	"./pages/user/auth/forgot-password.tsx": () => import("./assets/forgot-password-UFOKYByt.js"),
	"./pages/user/auth/login.tsx": () => import("./assets/login-BkqETvPr.js"),
	"./pages/user/auth/register.tsx": () => import("./assets/register-Cpvg0PUq.js"),
	"./pages/user/auth/reset-password.tsx": () => import("./assets/reset-password-DtsgEa4n.js"),
	"./pages/user/auth/verify-otp.tsx": () => import("./assets/verify-otp-BW0wsDOj.js"),
	"./pages/user/dharma-voice/index.tsx": () => import("./assets/dharma-voice-Cz2qaClM.js"),
	"./pages/user/donation/index.tsx": () => import("./assets/donation-tc4jHNBK.js"),
	"./pages/user/errors/ClientErrorViews.tsx": () => import("./assets/ClientErrorViews-C4HjTJ_K.js"),
	"./pages/user/faq/index.tsx": () => import("./assets/faq-EVixgbc9.js"),
	"./pages/user/gallery/index.tsx": () => import("./assets/gallery-DAQGvMMt.js"),
	"./pages/user/home/components/HomeAbbotAndScheduleSection.tsx": () => import("./assets/HomeAbbotAndScheduleSection-DcLV5rqa.js"),
	"./pages/user/home/components/HomeDharmaAndFundsSection.tsx": () => import("./assets/HomeDharmaAndFundsSection-DXFbWSnT.js"),
	"./pages/user/home/components/HomeDharmaAndScripturesSection.tsx": () => import("./assets/HomeDharmaAndScripturesSection-Djp0gbjZ.js"),
	"./pages/user/home/components/HomeHeroSection.tsx": () => import("./assets/HomeHeroSection-CW0tzj6i.js"),
	"./pages/user/home/components/HomeNewsSection.tsx": () => import("./assets/HomeNewsSection-Br7xS7rB.js"),
	"./pages/user/home/components/HomePrayerModal.tsx": () => import("./assets/HomePrayerModal-BJ1IRaxz.js"),
	"./pages/user/home/components/HomeQuickActions.tsx": () => import("./assets/HomeQuickActions-C_UT8wqp.js"),
	"./pages/user/home/components/HomeRetreatsSection.tsx": () => import("./assets/HomeRetreatsSection-Cv58Xazc.js"),
	"./pages/user/home/index.tsx": () => import("./assets/home-k3sKjKMn.js"),
	"./pages/user/introduction/index.tsx": () => import("./assets/introduction-DJwdt-0r.js"),
	"./pages/user/legal/privacy.tsx": () => import("./assets/privacy-BogZV9GM.js"),
	"./pages/user/legal/terms.tsx": () => import("./assets/terms-C7ds7cAp.js"),
	"./pages/user/monastic/index.tsx": () => import("./assets/monastic-xQWIgnWx.js"),
	"./pages/user/news/index.tsx": () => import("./assets/news-BIuSKqHn.js"),
	"./pages/user/news/show.tsx": () => import("./assets/show-qXkqdybf.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-DL1yMFUy.js"),
	"./pages/user/ritual-retreat/index.tsx": () => import("./assets/ritual-retreat-C-HQFnC6.js"),
	"./pages/user/search/index.tsx": () => import("./assets/search-CYFgxkuV.js"),
	"./pages/user/volunteer-registration/index.tsx": () => import("./assets/volunteer-registration-eQGZ1uxP.js")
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