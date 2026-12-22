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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-kQMD-oE9.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-DmydiUTI.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-jwCWEDIQ.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-C7XGXbEI.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-D-yu6cbI.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-Bq4a4LaZ.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-Cg5Pa4DD.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-7RJ4LXCX.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-Y4Xu-bhF.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-BUzDnuUH.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-4joOSTwQ.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-DqZsYbTU.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-Dc8v3VZA.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-BlJjqiHA.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-DVBRWOmv.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-mLN_38p5.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-Cv026-mZ.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-Ctn9KdkN.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-BHhsFVxm.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-e0d2VjQE.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-CnWLfsu2.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-S25oYUfb.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-mDbx9Fc1.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-CVyvyzau.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-C2DO8b0n.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-DN_Wef9g.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-DYrWtb0y.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-BuEo129F.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-CUmdrEGA.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-DI6s_5XK.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-CvPN5q1A.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-B6Nnpsh4.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DLwYnU09.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-BF-aw57U.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-BG_U_Jxy.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-DvQ3eiXw.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-BZHSGD0p.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-B16PPBWL.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-DO9k7nEp.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-DEJPyfrA.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-O5BA2abp.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-CXPMq_RU.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-B35AHQmp.js"),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-ChSFVnzG.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-Av74eRBr.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-ttdGNFtt.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-CvGlscx4.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-B60qKnaP.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BC1hN84M.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-i1R5KYgk.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-ehUq4_Cr.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-D_pli1WQ.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-DluzKpFc.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-DMZggueV.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-D9ZKvaim.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-hU1ub_zD.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-CA9teG_m.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-C3phMnJc.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-CXzRMRJE.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-B3zMgz4k.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-B9jwRRlc.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-26yTd_ML.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-DTdoyjr1.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-BjbHh8L5.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-DTHEXXhP.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-CYA8jM5s.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CwSF7DOu.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-BAC9BMBV.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BEsFHuI1.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-DHvo45UN.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-CmPjHhIA.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-CYLwcgxh.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-CL6Umfy6.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-TVu3UChv.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-Dpd5DFek.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Q8Xd_Uyt.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-hnovUS7t.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-DtGgR63Y.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-CXc2ywLs.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-DCZh_Eye.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-3pPJ2tzm.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-C_qyZAaf.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-mG5Vc7QY.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-D6q4MEi5.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-k5u96WUj.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-BHGb7IBw.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-DLSGgyYs.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-HBgH05cZ.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-D0l9aKFM.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-BLi8bJVr.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DjeUCbkS.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-BwqOlOkC.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-D-o1BiGP.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-BNlU0V2M.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-CTxiETNG.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-DggusRvY.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-vOVNVzry.js"),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-DYau0bZQ.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-X0jJXj6c.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-BreeiSxO.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-BzgB4jOs.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-f7r44gRW.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-8nSGOBC3.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-P1e5mmnq.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-BjgRodpS.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-T54D2XX1.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-BFbtHT8E.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-BEvVEbPp.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-ClPEDarn.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-AMsUpSnu.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-Gp9vlEJo.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-_51e56L5.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-BjRXtQrC.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-DZ-pw9yV.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-kksSKzaf.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-DMptF2Jh.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-DGQ0vnCd.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-BoeKAZ-S.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-C8Nm6PgW.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-YYnkX-RI.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-W7UUvZUs.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-DrjTDO_H.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-tSr1C7gc.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-rYCTEkmj.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CXaW4fv3.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-BbNV1XY1.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-CYiNEIaY.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-JTKsj8tI.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-LACODZ-1.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-Bb_Kcf5b.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-ChNiTY7W.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-D0ssTex2.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-C7uzWkQs.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-9tvP6uDK.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-s5DEKqQW.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-BM-HANAn.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-CDtPVTHF.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-CVNCJlEw.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-EzNr6nEp.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-Doh_DF0M.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-VWiO2mE4.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-Bgu4_o3D.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BYK9_82s.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-v0n_yop4.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-2aDTqPCq.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BmEkmyN-.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-rlGcN6eq.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-BA--_NYO.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-C_1tu0eV.js"),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-DNGrwjx6.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-Dpctqbem.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-Dh-6PDTt.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-5wAUAxYj.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-yLIIfoqB.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-BYbMonrH.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-DjRvRm8a.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-BFlRLvWL.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-NsFA3Egq.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-B8kB_a8w.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-DFLt4umN.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-O1jt3NhT.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-B7qF4DtQ.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-Cl0V5Cx8.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-DI3E0Hmh.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-BwGZouor.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-Qg7Ab1Mr.js"),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-Duy18a_a.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-tag19jyv.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-CBWT5ENW.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-BEq8xyMY.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-DfSwz9Wc.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-C85cnSSV.js"),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-Bl69V6Bu.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-Dn5tghIs.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-CrAUwETG.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-Cit8Ihco.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-C0cKqOir.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-jVMYP1ar.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-D2i14pCJ.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-BzPCRBNF.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-B7YlqTjW.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-CQM-nusN.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-CQjoOE-O.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-Zr1Fn1_4.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-mFokXLR0.js"),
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