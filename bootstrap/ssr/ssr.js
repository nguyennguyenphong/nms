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
	"./pages/admin/account/security.tsx": () => import("./assets/security-TFriiXYe.js"),
	"./pages/admin/account/settings.tsx": () => import("./assets/settings-DY8_0HlL.js"),
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-Cyu6Rvuu.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-BcRTOqed.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-Daol8A4B.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-CaTo6uFh.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-D030_8ru.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-CXzxIkzV.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-CMRexSRc.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-BQUtiiad.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-xWxsaqG0.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-BxEMsI5-.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-BvES9RJM.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-Cy5rZWgl.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-DEBS6Isl.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-5zSw3vjN.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BjgCX27n.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-DXT1x_cc.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-Dqbcv72d.js").then((n) => n.t),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-B9O1ZTMi.js").then((n) => n.t),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-CJgy8Hfw.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-Bn3qT_Lu.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-2haK11Cr.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-CPhN3Yq9.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-_LbWO6J7.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-B2i-5Z0v.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-CLnz7wt8.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-W1kGALQ7.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-CiedMDGF.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-DFOQErCd.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-6-yOajDe.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-BUenBKGj.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-DFIHHoW4.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-CV8Z6Wb6.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-tAtpVhpQ.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-firb6bz-.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-BG_ATh4N.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-B0fyO948.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-BakDU_tz.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-D2MN42kx.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-C3ARPcUk.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-nDnQaCZw.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-Bpv2N9hs.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-D990wXYv.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-Dvvp0_RM.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-B3ZQMvVb.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-8F70nbnp.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-DdEuwA8W.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-DlPoMHyY.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-Bn5kjnwb.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-D9jvCe7u.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-CIPx5DUk.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-fKtF8I7-.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-LwR1GpIS.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-C4kbZSfU.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-Diql9OEx.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-CB-r5JTp.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-CzfYDrSD.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-DDE8xU6A.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-p4NOTheV.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-C5ZsCKVz.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-Dt6pQWk-.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-DJBUrpPO.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-Cnb9sNik.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-VN1jzqg0.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-COzl56SW.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-D4mt85C9.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CinFru34.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-Gb20lfXV.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-DJVtcHbt.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-CWwuTqj1.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-cdj4-eKf.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-BHWLkHXx.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-ChRI007F.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-Cx_fMsH_.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-CgC-vAGT.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-C1C7VeKb.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-BLscMqqd.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-Bj-je-Ro.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-CygxWmQq.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-ePyxHXko.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-CdcLoo0_.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-8ge490mb.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-BV_8mWrz.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-DeeHOBtP.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DVzKA002.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-BIyiqPMA.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-cNvpi_Jz.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-BITywTtj.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-DX1Z56Q4.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-BNbm54Ll.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-C7EJ6loD.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-B5vdH0jX.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-BHVIDqkw.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-DlLPsoBv.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-BHdG9Naa.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-2ovVc8dr.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-DBB_FN3B.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-C0SWOC7h.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-CaBdkBSC.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-BEGEl3ch.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-PZHhod1T.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-D0712LLf.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-C_w9Lc64.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-DZcwT5n2.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-Bbo_A11h.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-CPIndtLq.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-7oqoQIb9.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-DCjxnmad.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-DPaxD3qN.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-B_QnloNf.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-C2CyCYlf.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-CN4GPS_K.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-nzsc_WzL.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-Dmo1ilJ_.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-zFC5bYXm.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-ChU8YE1s.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-Dy0INuvX.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-BUBuFMrP.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-Hpq2c-gR.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-B2AXNXYu.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-D2GDPnYC.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-DcpDNNl6.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-CbHkJpVZ.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-5ImjmrlD.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-ZDHpDgdE.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-CGeJJrhg.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-ChzrbeLW.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-DoJnUEWn.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-IaPfickU.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-SqeIi7-p.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-BMhyjc1i.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-MBWaohDy.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-DEPo5d3_.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-DtMKBoUz.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CkL2gebi.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-CXQZEVFa.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-5w7i4akm.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DC4USlyW.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-D4vineYh.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-KdAZ8ieW.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-BkRIhqLc.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-BmA6SpHF.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-C4RPAiww.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-FBttYQ3b.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-Dl5yNeZG.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BkOoTvOT.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-CJHjanMH.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-Bj6Xnruy.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-CAJBKr5H.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-BhAShHRA.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-CAYlhRfR.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-CfNTgSo9.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-kdGOW5Fc.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-BxwTrf0t.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-DX8sL3Or.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-DQxjcAtP.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-OhIszWny.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-n74lqtnA.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-B3WMYAIm.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-D4PRtiY5.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-B2-V4ERp.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-DdNnQs5v.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-D8W8w0Fw.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-DfVZ0IXj.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-nRzP-qu2.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-Jc06oNqn.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-CP2uxlqa.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-B0cDTGKn.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-srwzBdBy.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-Cyeq4gzA.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-X_ibeiPu.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-BeJ-Y-Mb.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-Djgbo9l5.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-Ctfvh-QW.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-S3eSOjqt.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-aOGgBJNa.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-Cck5BSP_.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-BmjFs9Rt.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-CLNYUkNc.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-Dhz4yzVu.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-LTKe5pRo.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-CgymzR_q.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-DXkmjkVY.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-loadFoVA.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-BDt-jLC9.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-DAoe9PLT.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-DDzU54A-.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-BFIt2Mi1.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-D9shwwpn.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/account/components/AccountAssignmentsTab.tsx": () => import("./assets/AccountAssignmentsTab-BCVbe3Hj.js"),
	"./pages/user/account/components/AccountCommentsTab.tsx": () => import("./assets/AccountCommentsTab-B9ouszud.js"),
	"./pages/user/account/components/AccountDonationsTab.tsx": () => import("./assets/AccountDonationsTab-BExPyj5M.js"),
	"./pages/user/account/components/AccountFavoritesTab.tsx": () => import("./assets/AccountFavoritesTab-Bb6RAFL-.js"),
	"./pages/user/account/components/AccountProfileTab.tsx": () => import("./assets/AccountProfileTab-DBaxbNwJ.js"),
	"./pages/user/account/components/AccountRefugeCardTab.tsx": () => import("./assets/AccountRefugeCardTab-BaHju82e.js"),
	"./pages/user/account/components/AccountRetreatsTab.tsx": () => import("./assets/AccountRetreatsTab-CqhTueFc.js"),
	"./pages/user/account/components/AccountSecurityTab.tsx": () => import("./assets/AccountSecurityTab-RJpLIfr5.js"),
	"./pages/user/account/index.tsx": () => import("./assets/account-CPFriETf.js"),
	"./pages/user/auth/AuthPages.tsx": () => import("./assets/AuthPages-D1O-fAjR.js"),
	"./pages/user/auth/forgot-password.tsx": () => import("./assets/forgot-password-D1WwADYN.js"),
	"./pages/user/auth/login.tsx": () => import("./assets/login-C6KkZzKe.js"),
	"./pages/user/auth/register.tsx": () => import("./assets/register-BriKV5xt.js"),
	"./pages/user/auth/reset-password.tsx": () => import("./assets/reset-password-DXsRdzYI.js"),
	"./pages/user/auth/verify-otp.tsx": () => import("./assets/verify-otp-Bo4K-A1b.js"),
	"./pages/user/dharma-voice/index.tsx": () => import("./assets/dharma-voice-rTpePVEC.js"),
	"./pages/user/donation/index.tsx": () => import("./assets/donation-7kH-ptPL.js"),
	"./pages/user/errors/ClientErrorViews.tsx": () => import("./assets/ClientErrorViews-C4HjTJ_K.js"),
	"./pages/user/faq/index.tsx": () => import("./assets/faq-BnqGL6Aw.js"),
	"./pages/user/gallery/index.tsx": () => import("./assets/gallery-Dwno7P9X.js"),
	"./pages/user/home/components/HomeAbbotAndScheduleSection.tsx": () => import("./assets/HomeAbbotAndScheduleSection-DcLV5rqa.js"),
	"./pages/user/home/components/HomeDharmaAndFundsSection.tsx": () => import("./assets/HomeDharmaAndFundsSection-DrUFzd7A.js"),
	"./pages/user/home/components/HomeDharmaAndScripturesSection.tsx": () => import("./assets/HomeDharmaAndScripturesSection-dJwApnG2.js"),
	"./pages/user/home/components/HomeHeroSection.tsx": () => import("./assets/HomeHeroSection-DhDTFXXT.js"),
	"./pages/user/home/components/HomeNewsSection.tsx": () => import("./assets/HomeNewsSection-BxI0N_4A.js"),
	"./pages/user/home/components/HomePrayerModal.tsx": () => import("./assets/HomePrayerModal-Bn-Y5k9G.js"),
	"./pages/user/home/components/HomeQuickActions.tsx": () => import("./assets/HomeQuickActions-C_UT8wqp.js"),
	"./pages/user/home/components/HomeRetreatsSection.tsx": () => import("./assets/HomeRetreatsSection-DH6GC-nk.js"),
	"./pages/user/home/index.tsx": () => import("./assets/home-CS4ygxpL.js"),
	"./pages/user/introduction/index.tsx": () => import("./assets/introduction-DLxy6TQG.js"),
	"./pages/user/legal/privacy.tsx": () => import("./assets/privacy-BNqYJ9F_.js"),
	"./pages/user/legal/terms.tsx": () => import("./assets/terms-hV57hHbC.js"),
	"./pages/user/monastic/index.tsx": () => import("./assets/monastic-DA771OhS.js"),
	"./pages/user/news/index.tsx": () => import("./assets/news-Dqam8Obr.js"),
	"./pages/user/news/show.tsx": () => import("./assets/show-BNEynSw0.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-CqEvfRe9.js"),
	"./pages/user/ritual-retreat/index.tsx": () => import("./assets/ritual-retreat-Capgifgt.js"),
	"./pages/user/search/index.tsx": () => import("./assets/search-DVv7ADoc.js"),
	"./pages/user/volunteer-registration/index.tsx": () => import("./assets/volunteer-registration-CX8JaIns.js")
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