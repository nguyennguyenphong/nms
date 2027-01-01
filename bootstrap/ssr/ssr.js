import { createInertiaApp, router } from "@inertiajs/react";
import createServer from "@inertiajs/react/server";
import { renderToString } from "react-dom/server";
import { Center, Loader, MantineProvider, Overlay, Stack, Text, createTheme, localStorageColorSchemeManager } from "@mantine/core";
import { Notifications, notifications } from "@mantine/notifications";
import { Component, Suspense, createContext, lazy, useEffect, useMemo, useRef, useState } from "react";
import { DatesProvider } from "@mantine/dates";
import "dayjs/locale/en.js";
import "dayjs/locale/vi.js";
import "dayjs/locale/zh-cn.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/errors/normalizeError.ts
function classifyHttpStatus(status) {
	if (status === 401 || status === 419) return {
		kind: "authentication",
		retryable: false,
		defaultMessage: "Phiên đăng nhập đã hết hạn. Vui lòng tải lại trang hoặc đăng nhập lại."
	};
	if (status === 403) return {
		kind: "authorization",
		retryable: false,
		defaultMessage: "Bạn không có quyền thực hiện thao tác này."
	};
	if (status === 404) return {
		kind: "not_found",
		retryable: false,
		defaultMessage: "Không tìm thấy tài nguyên yêu cầu."
	};
	if (status === 408 || status === 504) return {
		kind: "timeout",
		retryable: true,
		defaultMessage: "Yêu cầu hết thời gian phản hồi. Vui lòng thử lại."
	};
	if (status === 409) return {
		kind: "conflict",
		retryable: false,
		defaultMessage: "Dữ liệu đã được cập nhật bởi phiên khác. Vui lòng tải lại trang."
	};
	if (status === 422) return {
		kind: "validation",
		retryable: false,
		defaultMessage: "Dữ liệu gửi lên chưa hợp lệ. Vui lòng kiểm tra lại các trường thông tin."
	};
	if (status === 429) return {
		kind: "rate_limit",
		retryable: true,
		defaultMessage: "Thao tác quá nhanh. Vui lòng đợi ít phút rồi thử lại."
	};
	if (status >= 500) return {
		kind: "server",
		retryable: true,
		defaultMessage: "Hệ thống đang bận hoặc gặp sự cố tạm thời. Vui lòng thử lại sau."
	};
	return {
		kind: "business",
		retryable: false,
		defaultMessage: "Không thể hoàn tất yêu cầu."
	};
}
function normalizeFieldErrors(rawErrors) {
	if (!rawErrors) return;
	const normalized = {};
	for (const [key, value] of Object.entries(rawErrors)) if (typeof value === "string" && value.trim() !== "") normalized[key] = value;
	else if (Array.isArray(value) && typeof value[0] === "string") normalized[key] = value[0];
	return Object.keys(normalized).length > 0 ? normalized : void 0;
}
function normalizeAppError(error) {
	if (typeof DOMException !== "undefined" && error instanceof DOMException) {
		if (error.name === "TimeoutError") return {
			kind: "timeout",
			message: "Yêu cầu hết thời gian phản hồi. Vui lòng thử lại.",
			code: error.name,
			retryable: true,
			cause: error
		};
		if (error.name === "AbortError") return {
			kind: "network",
			message: "Yêu cầu đã bị hủy.",
			code: error.name,
			retryable: false,
			cause: error
		};
	}
	if (error instanceof TypeError) return {
		kind: "network",
		message: typeof navigator !== "undefined" && navigator.onLine === false ? "Thiết bị đang ngoại tuyến. Vui lòng kiểm tra kết nối mạng." : "Không thể kết nối tới máy chủ. Vui lòng kiểm tra mạng.",
		retryable: true,
		cause: error
	};
	if (typeof error === "object" && error !== null) {
		const candidate = error;
		const status = candidate.status ?? candidate.statusCode;
		if (typeof status === "number") {
			const classified = classifyHttpStatus(status);
			return {
				kind: classified.kind,
				status,
				code: candidate.code,
				message: typeof candidate.message === "string" && candidate.message.trim() !== "" ? candidate.message : classified.defaultMessage,
				fieldErrors: normalizeFieldErrors(candidate.errors),
				retryable: classified.retryable,
				cause: error
			};
		}
		if (candidate.errors) return {
			kind: "validation",
			status: 422,
			message: typeof candidate.message === "string" && candidate.message.trim() !== "" ? candidate.message : "Dữ liệu gửi lên chưa hợp lệ.",
			fieldErrors: normalizeFieldErrors(candidate.errors),
			retryable: false,
			cause: error
		};
	}
	if (error instanceof Error) return {
		kind: "unknown",
		message: error.message || "Đã xảy ra lỗi không mong muốn.",
		retryable: false,
		cause: error
	};
	return {
		kind: "unknown",
		message: "Đã xảy ra lỗi không mong muốn.",
		retryable: false,
		cause: error
	};
}
// resources/js/shared/errors/GlobalErrorListener.tsx
var NOTIFICATION_IDS = {
	network: "global-network-error",
	offline: "global-offline-status",
	http: "global-http-error"
};
function GlobalErrorListener() {
	useEffect(() => {
		if (typeof window === "undefined") return;
		const handleOffline = () => {
			notifications.show({
				id: NOTIFICATION_IDS.offline,
				color: "orange",
				title: "Mất kết nối mạng",
				message: "Thiết bị đang ngoại tuyến. Một số thao tác sẽ tạm thời không khả dụng.",
				autoClose: false
			});
		};
		const handleOnline = () => {
			notifications.hide(NOTIFICATION_IDS.offline);
		};
		const removeNetworkError = router.on("networkError", (event) => {
			const normalized = normalizeAppError(event.detail.error);
			if (normalized.code === "AbortError") return;
			notifications.show({
				id: NOTIFICATION_IDS.network,
				color: "red",
				title: "Lỗi kết nối",
				message: normalized.message,
				autoClose: 5e3
			});
		});
		const removeHttpException = router.on("httpException", (event) => {
			const status = event.detail.response?.status;
			if (status === 419 || status === 429 || status === 409) {
				event.preventDefault();
				const normalized = normalizeAppError({ status });
				notifications.show({
					id: NOTIFICATION_IDS.http,
					color: status === 429 ? "yellow" : "red",
					title: status === 419 ? "Phiên làm việc hết hạn" : status === 429 ? "Giới hạn tần suất" : "Xung đột dữ liệu",
					message: normalized.message,
					autoClose: 6e3
				});
			}
		});
		window.addEventListener("offline", handleOffline);
		window.addEventListener("online", handleOnline);
		return () => {
			removeNetworkError();
			removeHttpException();
			window.removeEventListener("offline", handleOffline);
			window.removeEventListener("online", handleOnline);
		};
	}, []);
	return null;
}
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
// resources/js/shared/storage/safeStorage.ts
var STORAGE_PREFIX = "nms:v1:";
function resolveStorage(session = false) {
	if (typeof window === "undefined") return null;
	try {
		return session ? window.sessionStorage : window.localStorage;
	} catch {
		return null;
	}
}
function clearUserScopedStorage(scope) {
	for (const session of [false, true]) {
		const storage = resolveStorage(session);
		if (!storage) continue;
		const prefix = scope ? `${STORAGE_PREFIX}u:${scope}:` : `${STORAGE_PREFIX}u:`;
		try {
			const keysToRemove = [];
			for (let i = 0; i < storage.length; i += 1) {
				const currentKey = storage.key(i);
				if (currentKey && currentKey.startsWith(prefix)) keysToRemove.push(currentKey);
			}
			for (const targetKey of keysToRemove) storage.removeItem(targetKey);
		} catch {}
	}
}
// resources/js/shared/ui/feedback/AppErrorBoundary.tsx
var DefaultErrorFallback = lazy(() => import("./assets/ErrorBoundaryFallback-DMXdCvZ6.js"));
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
		let previousUserId;
		const removeListener = router.on("success", (event) => {
			const componentName = event.detail.page.component;
			setIsAdminPage(typeof componentName === "string" && componentName.startsWith("admin/"));
			const currentUserId = event.detail.page.props.admin?.user?.id ?? null;
			if (previousUserId !== void 0 && previousUserId !== null && previousUserId !== currentUserId) clearUserScopedStorage(String(previousUserId));
			previousUserId = currentUserId;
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
			children: /* @__PURE__ */ jsxs(InertiaLoadingProvider, { children: [
				/* @__PURE__ */ jsx(Notifications, { position: "top-right" }),
				/* @__PURE__ */ jsx(GlobalErrorListener, {}),
				/* @__PURE__ */ jsx(AppErrorBoundary, { children })
			] })
		})
	});
}
// resources/js/ssr.tsx
var pages = /* #__PURE__ */ Object.assign({
	"./pages/admin/account/security.tsx": () => import("./assets/security-BUzQAb3x.js"),
	"./pages/admin/account/settings.tsx": () => import("./assets/settings-DhK7YHwP.js"),
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-C_ziWeQg.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-utsxrNjk.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-CgoSfDJb.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password--_j9hwOo.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-BfWWYejS.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-CsbjyB69.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-IW_6e4ms.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-CI42enbk.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-0oaK2lHc.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-C1KdRqqI.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-BzghF1im.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-DcLSk8ef.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-BE7CrnHi.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-0Um5GaPm.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-Rm22x9-j.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-BLtCHv_Z.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-LvgXo0YH.js").then((n) => n.t),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-DGE492Yb.js").then((n) => n.t),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-yIP5vlQr.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-Cu6tpZ8R.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-BdIzrX6o.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-BFXGoXGJ.js").then((n) => n.t),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-rwUytIEu.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-dlAVjjmF.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-BFixyyGa.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-DRbKkk77.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-CLsFGrcl.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-DEKfbHWi.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-DDkEpQXk.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-DtkW0jTS.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-DYXMtiyA.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-Cbiqecxx.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-Chyimk9Q.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-DMALJrDw.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-oJxFtpuL.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-DWLxnxsT.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-DAXYpslM.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-D4rtgq1q.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-DypvfUCC.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-B4ZEsHdQ.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-CpPyk4QR.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-Vzj2N0ey.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-D1szgP2N.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-DlxSmenE.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-B02mDh3P.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-B1omHASq.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-DqRentaT.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-DOI1pZ6b.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-BgEu1_hk.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-DKGmnCDH.js").then((n) => n.t),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-DxBXLdOd.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-BWDzzGZp.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-BKI73Vz7.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-DB7EsJ6M.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-CyFKzk2j.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-BRYHovbD.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-5EcdmBYT.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-c_6PH7pw.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-BHsyy6da.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-DatKP06K.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-BYopCIVl.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-Dwf06joF.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-DK6-DjWg.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-Boi5V3d1.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-C1Ima3jx.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-BSrt1pbI.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-DSL4L_KQ.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-4tThhJfi.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-CZQ2CqRj.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-BeD0C8GM.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-bkqTnsED.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-BwxKd1eJ.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-DwGnx4DM.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-B8T6BUOf.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-DbSLcyqA.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-JhnB_Pmq.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-DN7NaCvz.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-BCDJ6Npq.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-BqwTDWfz.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-D3gvk69E.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-BX2gyQFv.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-BCz95X96.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-CyOfjDBl.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log---5nVLPg.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-Dgvtv1Rm.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-DO-y87W0.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-YC31Uyym.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-D9HhKe6V.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-5PF5D4nh.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-BoBODF-j.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-jwpGbTTF.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-CdcPm93G.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-BhJLvFKl.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-WlzJYzwY.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-BBgF1YGk.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-byl-_JF8.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-C8fVv5SL.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-U0siPUoh.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-BfZSbjGS.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-BvqRuZBJ.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-CepwI1E2.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-CKPtY1fk.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-dNV0zRgh.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-CA7jqhze.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-DZprDGYK.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-Cjx7G6hv.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-Ch4ngT8Y.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-CYM4Kxxa.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-Dzw3Oz6H.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-BdCM0AVH.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-BoJH3ju-.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-B-Ubu0tr.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-BGsT93fT.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-Dl526wtg.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-tV75O4VG.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-TxqNJ6Dl.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-BQBhp4CV.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-BI2xmXHm.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-aR5QtRxP.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-D9Sb7oNt.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-BAW5Z6Pe.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-BIOM_mml.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-Cfa9FNjT.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-Dlnplkdg.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-CBiAP53x.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-Xxh5g3AR.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-C3ZMMZtu.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-Dq6rFeDn.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-B2JUSYw9.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-Dp5amj_J.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-CZn77jK4.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-DBa68WaZ.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-LggjON74.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-BabtPAX_.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-D-qrRcxo.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-DQlIhWDQ.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-BnRc6AEW.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-CtLja7nV.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-xIxnNPia.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-B2oyU-Cy.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-7vVePb3z.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-DJWzDK2y.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-C45YuYcN.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-BKKE_apr.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-F9zXXtVr.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-DNMJ0ims.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-DVS00I7h.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-CnBHjELa.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-VqJobDgd.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-B-38v2vG.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-BbX7IVZc.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-CV1DMfyM.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-BcWCOCnl.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-BSu93Suz.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-TnHtiZBP.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-DBZWhryf.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-B3uj0Xtx.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-DHNo1uEK.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-YH8ZOZtQ.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-VskFGKH4.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-vaITGFft.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-MhBPsHqS.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-Cm5mWGQw.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-CaEpbtif.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-CdfIs5Nt.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-DMoutizo.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-CrHqFod5.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-YWv42C1N.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-Dul_T_3-.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-DK8NWhFZ.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-CEfw5C9n.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-DLLbkjWh.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-C0XGnNtP.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-D2fh_61G.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-PdfI-mwa.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-BEAX_fWk.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-C7wLOkSC.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-DLFny1EW.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-BaLbxNc3.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-Bua7C-tL.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-CiBQnD2e.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-CTQVDkml.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-0DLpF2_Q.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-DShgsIVP.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-Baw9WHLl.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-DHxBenoF.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-C10ISO7z.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-DdHqLvXN.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-B9fNegws.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-B-OJ524S.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-B03GAweQ.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-BVEm97fp.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Bikl-oK0.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-BnKQELqt.js"),
	"./pages/user/account/index.tsx": () => import("./assets/account-BeEaTXOx.js"),
	"./pages/user/auth/forgot-password.tsx": () => import("./assets/forgot-password-vBpgy3rw.js"),
	"./pages/user/auth/login.tsx": () => import("./assets/login-D8yWV26j.js"),
	"./pages/user/auth/register.tsx": () => import("./assets/register-Dcx0X-iP.js"),
	"./pages/user/auth/reset-password.tsx": () => import("./assets/reset-password-Bqkb5XGG.js"),
	"./pages/user/auth/verify-otp.tsx": () => import("./assets/verify-otp-BoXc1B6g.js"),
	"./pages/user/dharma-voice/index.tsx": () => import("./assets/dharma-voice-B3grLe-u.js"),
	"./pages/user/donation/index.tsx": () => import("./assets/donation-CeEgjQ2e.js"),
	"./pages/user/faq/index.tsx": () => import("./assets/faq-BtNhh7ZX.js"),
	"./pages/user/gallery/index.tsx": () => import("./assets/gallery-CHapeKO-.js"),
	"./pages/user/home/index.tsx": () => import("./assets/home-CRBFsspp.js"),
	"./pages/user/introduction/index.tsx": () => import("./assets/introduction-BOhy-zai.js"),
	"./pages/user/legal/privacy.tsx": () => import("./assets/privacy-Btm3IUCE.js"),
	"./pages/user/legal/terms.tsx": () => import("./assets/terms-DpdSfEpL.js"),
	"./pages/user/monastic/index.tsx": () => import("./assets/monastic-DNP4Ja5q.js"),
	"./pages/user/news/index.tsx": () => import("./assets/news-B_GeJaLp.js"),
	"./pages/user/news/show.tsx": () => import("./assets/show-D0_-dJE9.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-CI92wkwQ.js"),
	"./pages/user/ritual-retreat/index.tsx": () => import("./assets/ritual-retreat-DUONNjfA.js"),
	"./pages/user/search/index.tsx": () => import("./assets/search-Dcn5nqYN.js"),
	"./pages/user/volunteer-registration/index.tsx": () => import("./assets/volunteer-registration-DhzTTLU8.js")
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