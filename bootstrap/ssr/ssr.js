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
	"./pages/admin/account/security.tsx": () => import("./assets/security-uSNm4vOG.js"),
	"./pages/admin/account/settings.tsx": () => import("./assets/settings-C42ytjhh.js"),
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-DjJDtXnG.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-Cx5-46TE.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DrkeSDIc.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-DXCmRZ0Y.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-DQYY1zO3.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-ZV1ItrdB.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-CGJ_TRND.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-BScweJ2D.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-JS6H4aNm.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-DkuIm9m8.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-BBlnxrR1.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CXiGS2Jy.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CgMDgHYv.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-B3euvLbc.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-D3kYVGSA.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-CezuMXJE.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-CL3J27pp.js").then((n) => n.t),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-BAfwoViR.js").then((n) => n.t),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-CXcveRxe.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-DnlX3mZE.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-4DdQwsgD.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-Dc8hIs5h.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-eAPrmGK8.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-CU2ZTazF.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-Cn3nXjne.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-DO4P6D-d.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-BpZk2HUB.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-CVE6gE-7.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-ctpnL_zR.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-BwM8Gyhm.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-DFShsT7G.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-CxON8SxL.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-D-eyqiDX.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-9CgzJlrP.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-BXB9ryxl.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-BIrq32_G.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-X66Fb6-Z.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-BDWDxUgf.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-CTTn3kvC.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-qSXOof8f.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-Cw41rk61.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-1pe5PAha.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-CSq5ZtIf.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-DsS4I3xH.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-BO-nLmV8.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-Db8h3BAj.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-CguozYR_.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-CaxyHkFV.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-BjJDVdg0.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-HtaFxF2M.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-KhQ3BObR.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-Bk1PQVFA.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-D-nYybba.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-C3YlI3H5.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-DqbUsaWP.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-jJlBfCTl.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-I_kOByOc.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-DLA4B6O5.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-C7T9e_Q_.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-CNthmNqk.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-lre2zUqV.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-DRagLJ1B.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-BHaLMybV.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-dO7i98Nr.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-Cbe81xZi.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-C_eKtXNz.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-CrOB_fYf.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-y9e313zD.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-BRBKx_uK.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-BWT-SA8_.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-Dt_jtexH.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-B4PBcyJB.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-s_QT2oOL.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-g7M7Opdv.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-6nT_wreu.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-DL7hNI1w.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-CEv7vVDm.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-Jx4Irmot.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-GTwY5A3M.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-poRg4cv2.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CRdQYPCh.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-Bvv555C-.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-DlwWJWbq.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-CAFEwmT7.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-yf3d6Qi4.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-D3ENOt2U.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-C01eBtrg.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-CNX1w-JA.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-RX6JO6_y.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DhKMzRew.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-BXtttIc-.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-DLHx9MOG.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-Bul3y76Z.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-DgkVHK3M.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-Dxwb4eDH.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-B-IHn7VX.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-D8JkKDxM.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-CAR4vPy_.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-DCFYzFKh.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-Bc2AXVJ7.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-C2vxFWzM.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-X8b4I0uh.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-DrhePuuI.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category--LUpOTir.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-ed0ojilS.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-C1D4v9oY.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-DiPlCsB6.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-0Nls5nrz.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-Tf1xAfqe.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-ChtpZVRh.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-DyQsBzL3.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-U1Fr2oxl.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-Cp92zDER.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-c3Yp7SUH.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-Bia5__0k.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-BWBLxPcy.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-DigS07ko.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-CLbj-5MA.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-CIQCS5U8.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-0BNx72tI.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-zcMRtFoH.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-BfJz7Bsy.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-ClDE74UP.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-BF2YQXKa.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-CyXKsxWU.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-I9b-MKlA.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-crMybUXe.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-BHvsD_Pu.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-DSv2VOqX.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-lgGH1syE.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-wA4xwSbV.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-3f-DhcDl.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-CJSaPQQL.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-4x6W7okg.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-DMzTJiMR.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-DHn2j0Fz.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-BEILv2nW.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-XeK5f8Ve.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-CsfBO7qI.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-BbFjc4ZS.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-D2CalxcX.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-cs7--_1K.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-Uc70hJUW.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-DF_a495F.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-DguPHaFW.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-Drvxp5GN.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete--sgAptax.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-DxYxluyg.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-DF7rmWSP.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-WWS_Z2oe.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-D6wCIwC9.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-DfQgQI1G.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-CITUPuek.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-WmNkcTc5.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-BZoZzEVN.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-BpRjosmo.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-KeTpa14M.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-DXts1Djs.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-BTxXvPZv.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-DHk_sPUY.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-DcZXNxyk.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-BrBtVYA2.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-DorZtkRT.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-DqcKrnRq.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-IEjf-uPp.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-B5qHgqM1.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-Dkeevsw2.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-D0MmftRd.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-ZQOU1D0G.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-D1K8O3FA.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-CrcyhVPc.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-R1Lf8RSg.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-CKQMbnHl.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-Pw4M3vmD.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-DRXyo_3R.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show--b2FHRwA.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-Cg7ur3Do.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-Bm2XEKC_.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-Cv3dZM-E.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-CY0hAgyZ.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-BwS9GaUT.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-BhpWGgEz.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-DamxSdgx.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-CDfPUVTL.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-CgizK_ls.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-D0GCoTXu.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-CBNP3KES.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-C679cMg5.js"),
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