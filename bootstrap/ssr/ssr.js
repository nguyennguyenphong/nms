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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-CNePjg-q.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-AaEuKGem.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-Ce-5budN.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-X6o92IZv.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-DSLHcgZp.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-Bz18sq15.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-_v_GZjXJ.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-Dh7CvzyG.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-CY6FT9DO.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-CiP7wFSo.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-pzD5Yf4J.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-A881mFHk.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-tSv0Y-TJ.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-0bm_V5Bh.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BFqcY9Ix.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-BfFWwJBI.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-Cv026-mZ.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-BVc-Mccn.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-Bkr3iwXs.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-DCl1szel.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-52tAeujB.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-B06Y7iLl.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-B6wudnO2.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-j-LSaYC9.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-DMzaz8pX.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-DN_Wef9g.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-qDvfTSS8.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-B19WLWgL.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-CRluqkgm.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-D8k2zLy-.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-BdsigXaC.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-COZc42jA.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-uXgX65ff.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-BF-aw57U.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-C4OvIQny.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-CBVvbeEq.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-DZqyZS2e.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-BsvnuP4D.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-CZhBfpry.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-C5O-yALK.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-C3IqIn2n.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-CXPMq_RU.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-z-mnlFfz.js"),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-Bn8iCTU9.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-D-KkBlfD.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-ttdGNFtt.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-DAnrsfJd.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-BB0KVkNS.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-CjGM-SQ9.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-Dmdce24I.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-f-lrC_9C.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-BcnpWG7q.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create-BIDoPT7U.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-CikCx51G.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-DgNv9VZj.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-CdYtITeg.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-dam-Ql6a.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-Bu6JEHDU.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-E77HL5RO.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-Btf2JDtD.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-BLAQMWEo.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-BgIk2YCO.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-DkPnYdBT.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-DZpWuqQv.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-CZysojNQ.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-CMMjgpJj.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-DSxjUHx1.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-CrSxLDFR.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BR864OUl.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-DHvo45UN.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-DV_9G_2S.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-D04F2UZc.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-CL6Umfy6.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-DmlO4vtZ.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-C9qzTufW.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-Q8Xd_Uyt.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-trGLNA8r.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-66VPxqow.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-DjeeYUyQ.js"),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-C8jrcDEX.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-CpYMXA0x.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-CU9oLrBj.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-CImyq8fc.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-Cmcl8ZLk.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-BD2XLGsf.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-DH4IXgtC.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-DLSGgyYs.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-vO4pVMY3.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-CvbiZ4Yo.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-BLi8bJVr.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DD2frCK2.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-Bbq31CUi.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-DTj6Taox.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-DgDbz1RY.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-BcP35e19.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-DggusRvY.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-BXb0dgeg.js"),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-vqr9av2B.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-Cx5wq1eE.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-U0UEQQh6.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DzsKIfEd.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-DjRn1CQL.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-Dy1A5h5H.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-P1e5mmnq.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-DVsyEor7.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-xn9ZDB7E.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-3x2KFv65.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-CymziPXc.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-BsOu-02h.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-D_3gPMIE.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-CJsVmwPy.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-_51e56L5.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-BhAanqe1.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-Y0q5QP7A.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DS120XfO.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-DMptF2Jh.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-CV07tXIX.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-DuKCWRLA.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-BOuTAahY.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-BLuZYIIL.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-W7UUvZUs.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-DouZ-uAe.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-NhUCdntZ.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-CHxm4I09.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-BFlJyDFU.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-CRQpk2-g.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BhiDrReP.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-BGn-i-y5.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-LACODZ-1.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-DHv32aDY.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-Bi4jrqPZ.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-BztkHRrM.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-Bn33_6GB.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-CGidgNj9.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-B3pwUsNO.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-BoSnnzig.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-CDtPVTHF.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-CRtPseip.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-DjpNKI3C.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-Bfje4VeK.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-pnmCvv8j.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-Bgu4_o3D.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-DF-Q0VyO.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-v0n_yop4.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-B7DeDkhg.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BGfCqSjx.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-Ci8P-Fz4.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-BA--_NYO.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-BweFgt_I.js"),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-CPsrUbAk.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-Ce7rExBg.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-9WuQ490k.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-BzE8hVhx.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-1na_YbHP.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-Cz3aKh5O.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-CTrk6D1d.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-BFlRLvWL.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-ARWf20yl.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-BIreSVUF.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create--0qVQrld.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-DpFaYEqe.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-Bq217-CV.js"),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-BxeFAyI_.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-CyiXKjN0.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-BwGZouor.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-Cn-_LQoc.js"),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-xARVNgMo.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-CKhdPYKN.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-ur-nrXZ6.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-D0AgElUN.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-D6BoKhK6.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-BfhQr-FK.js"),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-Bl69V6Bu.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-BdiC0FmV.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-CrAUwETG.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-COP0JHGl.js"),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-BvSbjAmW.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-C2cyp7jv.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-D2i14pCJ.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-UJYoDPCg.js"),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-B_-VWeV1.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-DEDGeoon.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-CQjoOE-O.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-DzWQFFQt.js"),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-Bmnslflr.js"),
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