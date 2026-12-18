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
function InertiaLoadingProvider({ children }) {
	const [loading, setLoading] = useState(() => typeof document !== "undefined" && document.readyState !== "complete");
	const [activeButtonId, setActiveButtonId] = useState(null);
	const pendingButtonId = useRef(null);
	useEffect(() => {
		document.getElementById("initial-page-loader")?.remove();
		let initialDocumentLoaded = document.readyState === "complete";
		let activeVisits = 0;
		const handleDocumentLoad = () => {
			initialDocumentLoaded = true;
			if (activeVisits === 0) setLoading(false);
		};
		const getButtonId = (target) => {
			if (!(target instanceof Element)) return null;
			return target.closest("[data-inertia-button-id]")?.dataset.inertiaButtonId ?? null;
		};
		const handleClick = (event) => {
			pendingButtonId.current = getButtonId(event.target);
		};
		const handleSubmit = (event) => {
			pendingButtonId.current = getButtonId(event.submitter);
		};
		const removeStartListener = router.on("start", () => {
			activeVisits += 1;
			setLoading(true);
			setActiveButtonId(pendingButtonId.current);
			pendingButtonId.current = null;
		});
		const removeFinishListener = router.on("finish", () => {
			activeVisits = Math.max(0, activeVisits - 1);
			if (initialDocumentLoaded && activeVisits === 0) setLoading(false);
			setActiveButtonId(null);
		});
		const handleBeforeUnload = () => {
			setLoading(true);
		};
		const handlePageShow = () => {
			if (activeVisits === 0) setLoading(false);
		};
		document.addEventListener("click", handleClick, true);
		document.addEventListener("submit", handleSubmit, true);
		window.addEventListener("beforeunload", handleBeforeUnload);
		window.addEventListener("pageshow", handlePageShow);
		if (!initialDocumentLoaded) window.addEventListener("load", handleDocumentLoad, { once: true });
		return () => {
			removeStartListener();
			removeFinishListener();
			document.removeEventListener("click", handleClick, true);
			document.removeEventListener("submit", handleSubmit, true);
			window.removeEventListener("beforeunload", handleBeforeUnload);
			window.removeEventListener("pageshow", handlePageShow);
			window.removeEventListener("load", handleDocumentLoad);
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
			if (nextSettings) setSystemSettings(nextSettings);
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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-meMNCc4v.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-YIoLlpw_.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-DJDjPUzp.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-BKlrYd-2.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-AARHpl9k.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DwBQXd8K.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-Dia-koOE.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-4A5VlhSA.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-HLWp0kzu.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-_rt4hoOm.js"),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-BqH-WjaD.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-DvM7KHEk.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CgnO7edy.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-7sLUElST.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BonjY_76.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-CzhnqDIl.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-C5tu7L9H.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-BZ2yBt2n.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-C9Y3MIAO.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-ymtmuuae.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-CSEb2lYX.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-DuC9nCwb.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-Cm57pwgo.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-BQFgM7sr.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-ChFmgtLQ.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-H6-jGeR4.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-BON7Kjr4.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-B2FAsKRX.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-DpMr82o6.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-g5IBrPtz.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-BYa1JaAd.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-BnelrpuD.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-CIsYBsdf.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-DZaEYjSl.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-BivnWi0o.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-rKNQvex6.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-YZtUzbXC.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-BGupWhUc.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-CbkgPBko.js"),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-D6IS6WZr.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-B_dpS4yV.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-eXpjSF5A.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-CDi9-rk8.js"),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-DkMTYjoZ.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-UF6GahGX.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-BGe-OZ83.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-CFkx83PP.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-ux55TSwI.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BHTGGcdD.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-Qs465hxW.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-CKOKSUZz.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-CyFGDcQ1.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-D4QL_rMX.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-CgvyB7G8.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-CmssLUg0.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-9eRsvApP.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-DC1aJQXA.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-DwrjNODA.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-D4I0F9JX.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-Dd6ENCXP.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-0DuMrUiH.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-Ws8eZnFz.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-Bu8mYl1L.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-CnDJ0PVX.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-CfcbOC3S.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-Ce0D1I5K.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CkrJMUIC.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-C-1Hoa1Y.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BJzFk7Ko.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-118MzBMu.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-C4nC85Bb.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-BNXhdmVx.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-fWoT8KgF.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-BzxGHoXd.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-CNmtFNWK.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-DkIrzEXc.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-CHOBS8F2.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-DR3tDxSU.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-BXSkD6eD.js"),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-BKpFFZCL.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-CvJkSw1C.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CFZvo90p.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-BLkcLOjk.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-CSIbruaZ.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DyPOwtef.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-B1zw9XnA.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-CRQ8BnGX.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-ChZRpWKC.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-p-J9EER1.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-CJj3Vmvo.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-B7RRW22j.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-USfrbK87.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-meZmpYLV.js"),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-DXf4dmCM.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-BxbrfJMf.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-61ccjIYD.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-_0uvH6Vs.js"),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-DsJvFJ1e.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-Ptmv_AwS.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-CLpgEnHv.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DgKNpBBz.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-Bkg3EbIP.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-BoE5KBg4.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-hbUTDNbh.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-ppanRcW6.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-BQphwLZA.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-Bs1X63vR.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-Dxr79sZa.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-BwSjqe8u.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-MMcANm7Z.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-De3inpHz.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-B6Gn8Ezn.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-CdY36p5g.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-D1at_0gf.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-xa95tpOW.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-Cva0im9i.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-B9ds_elg.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-jB2Fyvm9.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-gyknKWK3.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-0NCxfugY.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-Ht5C5ths.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-DxlDZPsA.js"),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-IIqtsNZA.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-CMyt7PRX.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-DnShjOzO.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-EOEsV20X.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-CI4h4G9l.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-DI0QqcWs.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-BFUbCBwX.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-uXNXHvc0.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-BJP9AJGm.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-BfkMjn9W.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-CnYV-VG-.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-D6xeTzj_.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-DDD_zRO5.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-B4GlCw2D.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-cNw81WMp.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-iu9buC07.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-Ikm7MdWV.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-DiMFs1SP.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-FP_ii7Om.js"),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-Cg517pGk.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-CQvVwy8v.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-LLXr1vOL.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-sL4oeufs.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-jtvrTBg3.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-C8Mnlj4E.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-BiRi5W0l.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-7JH8eaWA.js"),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-DFd-rNQj.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-BN1WU3Xn.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-Bh-zvkc3.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-CnJLa0eO.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-CYRwj1s9.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-CAYG9miL.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-DdUvwjSh.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-BkIsoDMU.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-BSrJPK8F.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-D4bf18PT.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-C_FTNqjI.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-BwA4Ttud.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-DhhjC8Kr.js"),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-BP4v4-cL.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-LbN3-Khy.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-C6gVJ6NW.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-BvEWTJg1.js"),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-XhYkn8rx.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-DYoRocuw.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-DZQdf8Kh.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-CxOwBKCJ.js"),
	"./pages/admin/user/show.tsx": () => import("./assets/show-Bsg_BDjW.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-CFYQ9MjO.js"),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-CV5lbzn3.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-DAilE-l7.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-CzS8cACz.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-CUxY-Nnp.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-DF_APeto.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-2JagjNOu.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-CxvNuSVz.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-C5HurUT_.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-DFemTeSC.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-CE4ljdFk.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-BD78VEkz.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-BZ1viH_G.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-DO1K3ZkB.js"),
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