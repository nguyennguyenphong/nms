import { createInertiaApp, router } from "@inertiajs/react";
import createServer from "@inertiajs/react/server";
import { renderToString } from "react-dom/server";
import { Center, Loader, MantineProvider, Overlay, Stack, Text, createTheme, localStorageColorSchemeManager } from "@mantine/core";
import { Notifications } from "@mantine/notifications";
import { Component, Suspense, createContext, lazy, useEffect, useMemo, useRef, useState } from "react";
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
// resources/js/shared/ui/feedback/LoadingOverlay.tsx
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
// resources/js/shared/ui/feedback/AppErrorBoundary.tsx
var DefaultErrorFallback = lazy(() => import("./assets/ErrorBoundaryFallback-D7MYgdZ3.js"));
var AppErrorBoundary = class extends Component {
	state = { error: null };
	static getDerivedStateFromError(error) {
		return { error };
	}
	componentDidCatch(error, errorInfo) {
		this.props.onError?.(error, errorInfo);
	}
	handleReset = () => {
		this.setState({ error: null });
	};
	render() {
		if (this.state.error) {
			if (this.props.fallback !== void 0) return this.props.fallback;
			return /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx("div", {
					className: "rounded-lg border p-4 text-sm",
					children: /* @__PURE__ */ jsx("button", {
						type: "button",
						className: "underline",
						onClick: this.handleReset,
						children: "Retry"
					})
				}),
				children: /* @__PURE__ */ jsx(DefaultErrorFallback, {
					error: this.state.error,
					onReset: this.handleReset
				})
			});
		}
		return this.props.children;
	}
};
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
			children: /* @__PURE__ */ jsxs(InertiaLoadingProvider, { children: [/* @__PURE__ */ jsx(Notifications, { position: "top-right" }), /* @__PURE__ */ jsx(AppErrorBoundary, { children })] })
		})
	});
}
// resources/js/ssr.tsx
var pages = /* #__PURE__ */ Object.assign({
	"./pages/admin/account/security.tsx": () => import("./assets/security-CssfFADC.js"),
	"./pages/admin/account/settings.tsx": () => import("./assets/settings--K3c_VaE.js"),
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-CVcmW0gy.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-KjxuxmAk.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-8dm-wO_8.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-CHKShvd7.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-f7wVnnZ8.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-BfuCvpjB.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-Co6Mo1gS.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-BeFHc98_.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-ExunPcJs.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-C-l7k4gP.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-DmXk-fEo.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-kkNqtaw4.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-DFY1QEgO.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-DOCAnZCe.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-Bs-PlA_K.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-BjFDF1BM.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-D-sBCCX3.js").then((n) => n.t),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-B4XClM2W.js").then((n) => n.t),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-CqrEYHfc.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-WsVYKYkx.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-Do05IHah.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-DLVTFgSQ.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-RKxeoRBT.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-D9FLZ5iZ.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-BAGGncob.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-BPfpK1-W.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-CUQ7khOk.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-DXhrv452.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-CMyFNHdV.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-CuI4v_oh.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-6x6I84ic.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DEhfS5g9.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-BAieE8vN.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-4swHfwc6.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-CP-erzmy.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-BWVLifT8.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-voFtE97B.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-Cagq6dt6.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-Bct9Wr5H.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-CYkuABw9.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-BhAyHb_V.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-_GwT-O5a.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-CUrOEUyP.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-CvelIqZb.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-CeNNaKSi.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-CY1fVyl7.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-C8OSsO-Z.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BZAldvN6.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-D6SfI3sj.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-CxXM_cB4.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-HzixZ_x0.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-BxE_MnB9.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-CO-OWzLP.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-jB0amUg9.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-BwDYy1kK.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-Bh2sk-mZ.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-VGMpPBn5.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-rjAGTFFc.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-mJ8iGCTi.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-BKOvn7u8.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-DLXlJGoO.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-DL8dHA8P.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-BSb4OroB.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-BX0tArZ4.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-DQ3zSyEU.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CzaYPZWG.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-BN6lbtGq.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BgD6gFTb.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-hAe0pAVY.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-BFhtdAOa.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-CDNVLlaS.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-Ctb9YVQS.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-CNsnXlYo.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-oIuqlEg-.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-B2nzLxSS.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-BZV8e5BO.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-D4p3VOmt.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-5id4s394.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-Bu5NS1xY.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-BIxPJeHh.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-wfFXRoWE.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-B6v9gvVK.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-BwrOz8rO.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-BKil-Xm4.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-BO7XvX0U.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-BZ6ulVB5.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-D0sQruaK.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-DsrK8-ls.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-BKAgNt6N.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DF-HkiIF.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-CMxBmDCm.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-Cb2VrHXw.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-CGywuXu7.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-Ch4x-WVg.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-BJELb27I.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-BcW8bLVV.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-BmCgxCSy.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-B47bkhVE.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-CJz1pQRb.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-Cj8tbjhA.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-Dga7OrTX.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-Bp5RMZP_.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-DB4H10kW.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-BywvPdhA.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-DXb72G4b.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CR5o-3Vs.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-Dd9aoMee.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-CvQda2J_.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-D9H5_Wl1.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-sPazlqhx.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-8H82zr3x.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-DFWU_GNn.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-B67RCbih.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DI8PYi-N.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-BA-bjZaQ.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-CdQ2v-aO.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-BMbh72R4.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-2LULxFF-.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-Adl1WvVx.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-DfroCvSB.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-yNabXf4U.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-7Y4lS1rh.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-u1NABfO0.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-BI1wPqoq.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-hRpkvSz9.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-CYZ3VhmW.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-LTIOYvim.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-DKCIe4JO.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-Cds6fRb3.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-CPMjmxuh.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-C0_yPv6O.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-Pp0Bh3ba.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-DcmNAkvO.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-D9N0VJHW.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-Zei76pzI.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-C-eaNB1t.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-CYhzfrMu.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-BY0c11Te.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-D3JHruGa.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-Ci6-7PkW.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-DxkchUD8.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BxPO6uYo.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-BInqEf1Q.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-7hoXfOdb.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-CIpYhCMU.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-Bbe7eu0p.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-Dh1kkX-4.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-BmloLy56.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-BYk1FqX6.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-CniOhKmR.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-B7KPaqXx.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-Czp9Auvi.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-ChndYycc.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-Ch7CxQsw.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-BjAs56L3.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-C2Br-iYw.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-C6k2djOl.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-DcEAl2dX.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-yADJaoha.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-BluWKjHN.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-BfEnU5am.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-BL5cf7ZC.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-B-tEpanm.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-CWCIsWYZ.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-BIKN13gq.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-Cm5JalnT.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-Cs9OCgPz.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-BZZkrDdJ.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-BRBXlk6a.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-ChoDnLJ1.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-C0nXgqRj.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-ByAB8Dxv.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-CQ0C4QUG.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-C-NMMHMO.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-CnSJggkV.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-C2gkFZxr.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-DUJ1rA0i.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-DypB1fp8.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-C-iljIjj.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-Xg9S5X7C.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-DP3GwhCe.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-Bgoiw_pN.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-DERQ-mb0.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-Bnxwh75j.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-pb_ijM35.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-sB-nNlh7.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-CT9JRMi7.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-Ck0IrvXb.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-B9mWkXDX.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-CMtIjwoV.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-DIRSpYD8.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-C8rsQxEf.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-BI3vs5-Q.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-k5MTaeS2.js"),
	"./pages/user/account/components/AccountAssignmentsTab.tsx": () => import("./assets/AccountAssignmentsTab-Dimg3Bik.js"),
	"./pages/user/account/components/AccountCommentsTab.tsx": () => import("./assets/AccountCommentsTab-fjTG1Qs2.js"),
	"./pages/user/account/components/AccountDonationsTab.tsx": () => import("./assets/AccountDonationsTab-DoAtdLaI.js"),
	"./pages/user/account/components/AccountFavoritesTab.tsx": () => import("./assets/AccountFavoritesTab-CIGmiEM1.js"),
	"./pages/user/account/components/AccountProfileTab.tsx": () => import("./assets/AccountProfileTab-DYaFqVy_.js"),
	"./pages/user/account/components/AccountRefugeCardTab.tsx": () => import("./assets/AccountRefugeCardTab-CP2a16Zj.js"),
	"./pages/user/account/components/AccountRetreatsTab.tsx": () => import("./assets/AccountRetreatsTab-DL8toCY1.js"),
	"./pages/user/account/components/AccountSecurityTab.tsx": () => import("./assets/AccountSecurityTab-DC4OtIdt.js"),
	"./pages/user/account/index.tsx": () => import("./assets/account-Ba9CGVWu.js"),
	"./pages/user/auth/AuthPages.tsx": () => import("./assets/AuthPages-CJHZS5Gz.js"),
	"./pages/user/auth/forgot-password.tsx": () => import("./assets/forgot-password-DIfw10sb.js"),
	"./pages/user/auth/login.tsx": () => import("./assets/login-65rWKst9.js"),
	"./pages/user/auth/register.tsx": () => import("./assets/register-DqTcP6kV.js"),
	"./pages/user/auth/reset-password.tsx": () => import("./assets/reset-password-CC59GD5v.js"),
	"./pages/user/auth/verify-otp.tsx": () => import("./assets/verify-otp-BuHQpfn6.js"),
	"./pages/user/dharma-voice/index.tsx": () => import("./assets/dharma-voice-C1iC52Hu.js"),
	"./pages/user/donation/index.tsx": () => import("./assets/donation-DqVG-4Bt.js"),
	"./pages/user/errors/ClientErrorViews.tsx": () => import("./assets/ClientErrorViews-j_lAMaTC.js"),
	"./pages/user/faq/index.tsx": () => import("./assets/faq-BpfnN1xt.js"),
	"./pages/user/gallery/index.tsx": () => import("./assets/gallery-yFNMm_Cp.js"),
	"./pages/user/home/components/HomeAbbotAndScheduleSection.tsx": () => import("./assets/HomeAbbotAndScheduleSection-DcLV5rqa.js"),
	"./pages/user/home/components/HomeDharmaAndFundsSection.tsx": () => import("./assets/HomeDharmaAndFundsSection-ClGliXQs.js"),
	"./pages/user/home/components/HomeDharmaAndScripturesSection.tsx": () => import("./assets/HomeDharmaAndScripturesSection-umDxMX76.js"),
	"./pages/user/home/components/HomeHeroSection.tsx": () => import("./assets/HomeHeroSection-CsbNC1MD.js"),
	"./pages/user/home/components/HomeNewsSection.tsx": () => import("./assets/HomeNewsSection-CvR81BFv.js"),
	"./pages/user/home/components/HomePrayerModal.tsx": () => import("./assets/HomePrayerModal-IsChAA_b.js"),
	"./pages/user/home/components/HomeQuickActions.tsx": () => import("./assets/HomeQuickActions-C_UT8wqp.js"),
	"./pages/user/home/components/HomeRetreatsSection.tsx": () => import("./assets/HomeRetreatsSection-DXFZOR1m.js"),
	"./pages/user/home/index.tsx": () => import("./assets/home-DF-5kNZa.js"),
	"./pages/user/introduction/index.tsx": () => import("./assets/introduction-PUEEZruH.js"),
	"./pages/user/legal/privacy.tsx": () => import("./assets/privacy-BCXuPY_U.js"),
	"./pages/user/legal/terms.tsx": () => import("./assets/terms-BoPN-U-a.js"),
	"./pages/user/monastic/index.tsx": () => import("./assets/monastic-Dl9pki0G.js"),
	"./pages/user/news/index.tsx": () => import("./assets/news-B6UR2T6J.js"),
	"./pages/user/news/show.tsx": () => import("./assets/show-CP4U99En.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-KtVvuVcB.js"),
	"./pages/user/ritual-retreat/index.tsx": () => import("./assets/ritual-retreat-BTwkX2mt.js"),
	"./pages/user/search/index.tsx": () => import("./assets/search-DipaRWGO.js"),
	"./pages/user/volunteer-registration/index.tsx": () => import("./assets/volunteer-registration-Dh0xt0Lw.js")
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
export { renderPage as default, getDateLocaleConfig as i, InertiaLoadingButtonContext as n, LoadingOverlay as r, AppErrorBoundary as t };

//# sourceMappingURL=ssr.js.map