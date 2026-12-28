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
	"./pages/admin/account/security.tsx": () => import("./assets/security-DkpGbUz0.js"),
	"./pages/admin/account/settings.tsx": () => import("./assets/settings-Bzg13Sbg.js"),
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-BySzbGZF.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-P-VLUiIH.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DCBSDMgU.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-taR0LPBm.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-CfYcFklv.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-gxsSK72z.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-CW6cBLxF.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-BuyauztR.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-OFQIS_ZM.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-irnqWO-K.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-BPmiIG3h.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CTnPcmcM.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-pq71vU6y.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-DlX3x04y.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-CIfO8KDW.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-B3BdXthq.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-CPkX6JR9.js").then((n) => n.t),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-CQqlQE5D.js").then((n) => n.t),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-yi1e_k-n.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-COWCLnE1.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-B0G2dr3g.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-K7IAvcw0.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-DWyIGUWN.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-DoASmoHI.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-CfIE1H5d.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-BAGaz0J6.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-D19YE2gU.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-Bm4GysHT.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-C-aMcpL_.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-DKdMmqDg.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-BK24lvr5.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DLI0-L5Q.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-DQ-AS6F7.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-B30A-PT4.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-JCCnnASp.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-BW9-ipAk.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-D3aL-ccq.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-CZBHz6A2.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-B6B_F63z.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-CKOtnnrr.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-DO3inT6N.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-DnEkcTg-.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-Ja4wxPDl.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-BfRf_8Rl.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-DiDbcHqg.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-9CA4dxR5.js").then((n) => n.t),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-0uTo28vu.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-Bx_YP_Za.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-CEpo_v0A.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-ChyYmEz3.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-fpE5_86v.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-BHY9ZJ3Y.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-BzhqJhCj.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-DmBoXG7o.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-C7-eTD1q.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-i-HmrPKv.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-DxvkPX7S.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-DqFVVAIk.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-BYEHlpjd.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-7Z_N3Z-C.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-S1DlbnvZ.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-C3VXpWjd.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-_vvmVxyB.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-Dnc-NURX.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-Td0ixzaR.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CLYA6Xp7.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-6iFMgA5H.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-DfIvr8zb.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-Ca9-M6-L.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-CxKYVLw7.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-B0qB9jPF.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-D0Y1FmKn.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-DIvrPCco.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-DZHrqgyM.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Bf3rGeSF.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-DpMU_dvO.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-Bpe3Ohs-.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-XQ4R8HOE.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-CddbK1Aa.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-C2fUbjWI.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-Ci9Qp5OY.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-DNYo2FTn.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-DkOCxBJY.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-CALLZY79.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-Ch-ekmb_.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-CR5DbGaV.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-C-WF0KvO.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-dF7H8SmM.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-DTPdmaIo.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-CBFARZQB.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-Bp6pjfut.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-B95BIEBl.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-Dyrhv9GN.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-Bj76V7cn.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-BL_Ng8GX.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-BC71O-B5.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-bCfVJzmN.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-CHSsO9lj.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-DDgky3nV.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-CAcjDdYb.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-Bw1vk443.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-D2B08s6p.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-2Voiuaeh.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-D2fDFizm.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-C5j29f2n.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CNR4_ujQ.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-B27pzkI5.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-CNSwoqnU.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-HwXbjeM7.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-BSAMTmOr.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-CTvGAuJA.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-DVlVMpYf.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-DUvtlHBC.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DTLSCmlz.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-BaHeJYNW.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-DiSoyYZc.js").then((n) => n.t),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-DJdCpnmn.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-DcS2nDlc.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-C73j2lzc.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-Dr9KUKOL.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-DCsZ9lp-.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-DV6qSOfD.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-BLZ42Ihk.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CLsEUZMv.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-Dz3CK3Ap.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-CGtp_0gp.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-BQlEgaeB.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-BCjKQpb2.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-Nve8ntpg.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-BCnbD9oX.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-WQswEVJ5.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-D8gBJX3v.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-nHMFMUxj.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-BnR1a6JM.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-BckmZQys.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-DIAcah2L.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DtYz7RiU.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-DoL78EyV.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-fd-Hy_Bw.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-7a6F9PxS.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-D8GiMtXZ.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-GVEelqzL.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-cnCliqyA.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-B3LDCiLD.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BPJTiLti.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-aaZX34rH.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-DgnPGQzS.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-D_GUU5uO.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-D5tj4_mP.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-N6CvWvY8.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-oHThoTPs.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-BKZ0xGT6.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-BuZlz7qb.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-CxiCAPMd.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-Bgi-Fbza.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-BjTTbXOf.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-8WGGMgYl.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-C4I7Zvob.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-BUK0w8r-.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-BqNBnzyx.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-CSRRfF0r.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-ezJM6X4p.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-D0b6qTev.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-C1vfSysY.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-BnGYKRYG.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-TfTDxShr.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-WV5JeQnB.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-0aP4l-oi.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-BRXhzEKo.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-B4FWRjFw.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-Dkmtvf8V.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-CtDr4SL_.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-PPy3xUfA.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-DXLR7xF2.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-DspKnSbg.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-cG2tic4k.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-DQrCGUZi.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-D6CKi0zy.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-CZmNmFuT.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-Dqt8ubED.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-JWJna_Cc.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-BHk3fA2O.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-BhKXvI25.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-b1P0G8HJ.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-CNVLTM3D.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-BzFoknIj.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-Dx-pW8yQ.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-CeTaA4oS.js"),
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