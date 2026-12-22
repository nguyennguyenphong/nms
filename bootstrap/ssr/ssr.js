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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-wlOPgW1A.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-WuNyOxz4.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DsNwbLIN.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-BscCnaTj.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-B3P7DhTn.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-xQ5jieOX.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-UUJf7U98.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-B_Bv5zrk.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-BqplMRaD.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-BQpFKgoe.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-B-Ho4ieX.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CT3BqY5g.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-oK-O65BL.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-BheyR7hC.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BpDfCZhc.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-t4vB2VLj.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-CPvSpRc8.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-C8w7FA7W.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-CU33fbZ0.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-BynaMvVq.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-i1OlgI7K.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-jTYZbwlC.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-CVHdQ06y.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-Co9GE1-U.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-2AlLotPa.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-uqHuIDNG.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-BD7UtkiG.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-Dm7Jl37f.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-CaASfhFU.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-DKXV54dr.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-ByqLnGw9.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-n3VBwQWl.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-CXmsxqBs.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-RemKAEY7.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-BgUtCJb9.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-DEeliXuz.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-DKZaOhZ1.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-DUX4z_mt.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-CIoZH9iH.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-Chf_mjHf.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-DR6Jz7wy.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-KisPK2zj.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-W2QTwuDC.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-sw7DO5Hm.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-lKuiV7vY.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-ouTwX75a.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-BSNwQCyu.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-QVk_IEOU.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BisTIgfj.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-BzNo-8jn.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-CokIOQjX.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-IScricPI.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-MAGdh3p8.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-CUm7p_u8.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-BgMybUFY.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-BaB-eZ9q.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-KZQCzu3d.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-y-o7RH13.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-BJUytIyq.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-EalrmIaJ.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-gXXA1G1h.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-DELq6UGR.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-DozQU6wf.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-Dyp6mwWy.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-CGFLio8G.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-D8x6bS5T.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-DCj_HhxF.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-D-1Y5TFb.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BSi1Fa7Q.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-Bu-jqEsv.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-uLeysxjy.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-BwRvbCLs.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-C0VmaIRS.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-BU-7cIBT.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-0R86PHc2.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Do05rHAk.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-Cpge0fDR.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-Cg0qEoyU.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-KQOZlJaZ.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-BDg_eA_T.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-izAvn3zv.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-BEDu0f4R.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-Bqz17Hx8.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-C2orUUtJ.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-CluSiDYX.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-yqGyMmDd.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-D7MXd6-A.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-DXgUMHPk.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-gcH87Ytz.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-CicE3vBL.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DCHv6sy7.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-C4HFlAQ9.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-CkvEJAV5.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-Z9C1tEpM.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-Bieo8wSr.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-Ckva8WKL.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-KhN-YDZx.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-CHTQVQm9.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-Bk38V6bH.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-CQOEMAsO.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-mhV8aHlO.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-Bs6tI846.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-D9yHK3HO.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-BCVwacwA.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-BzfL66vZ.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-BzpGCklj.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-BD0A-cHX.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-C-oiriPj.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-CgQ556c9.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-wwxHEiUV.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-CGDGN30q.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-ZRZOTllm.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-BnyJx_tn.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-CpxXcWIw.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DQ3TyaL8.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-rNuYxBd6.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-vzMLJwLu.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-Bd8wyQu7.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-D4j919v-.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-Clr5vsm_.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-BxTDaTm6.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-CJxT3jqd.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-B8Wdd35E.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-Bs9OWlcn.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-C0RuUehK.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-MuZ-elzq.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BU4duwFY.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-C8SV5xbW.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-DnKoo3kD.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-Dg2OQ_48.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-DVEzEYPs.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-CoV6Ftbr.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-CWu2lEiq.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-q7Oi9PSo.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-LU0b0-FX.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-D6Vbk8fr.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-BV8GRJ3I.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-o-4zLnpn.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-h2aM37Fb.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-DTJChL-A.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-CV93FH8i.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-BoT8KZY-.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-CtlgbFat.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-DDuNGJ4g.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-CT8KbM2z.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BW1meXPK.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-DESYXSf5.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-CUBNRCL0.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-Lulx5Ktz.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-B9JIgrz0.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-qVtxxu53.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-Bc8K520N.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-EF21tN05.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-BW-d8usw.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-DmW0u9Yq.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-BhieorPT.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-CWYTd3S_.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-DD3GQXJT.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-D0hHJz_o.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-BIwYtqys.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-DSyWwb97.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-yUr5X-3i.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-6R98XTEY.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-C7xslz9f.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-B8M-GB5E.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-D_v9dt25.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-BESm3Jml.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-BNREcG5U.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-CWiLadwi.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-ZuapBTJg.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-DRGJk7-C.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-CQkr8ckR.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-YmSgqeHE.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-JODolljr.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-Ax0nNJeD.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-PuSfq14P.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-DSZeAgBY.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-BCkCV43E.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-eqcxjGC5.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-DTiO6WJD.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-CCw2qOlt.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-BrKck0m2.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-C4p0YSx0.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-CoMO82M2.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-BXrA5tAS.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-BOAChvgQ.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-DLTYBevs.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-C2nJy7TM.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-Bie34S-k.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-Dx7pGTj0.js")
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