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
	"./pages/admin/activity-log/index.tsx": () => import("./assets/activity-log-CyMSRZva.js").then((n) => n.t),
	"./pages/admin/activity-log/show.tsx": () => import("./assets/show-B0IqlDqp.js"),
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-BkckyFYl.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-0CGb3Qzz.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-CVfl56pj.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DX6QRx4w.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-BgQ43-ZD.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-D3SLcJF4.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-CJGUsrhW.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-DzOYMKSk.js").then((n) => n.t),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-C9kAdUn7.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-nQcZlbyH.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-iOgT2zjI.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-YxgHuFdn.js").then((n) => n.t),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-yPdNpwAG.js"),
	"./pages/admin/comments/create.tsx": () => import("./assets/create-nM2ebpeA.js"),
	"./pages/admin/comments/delete.tsx": () => import("./assets/delete-mvmyyjOh.js"),
	"./pages/admin/comments/index.tsx": () => import("./assets/comments-CjeOIcCE.js"),
	"./pages/admin/comments/show.tsx": () => import("./assets/show-a4edgVzk.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-yG1J6_Xp.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-DX-Y6NmR.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-Dg3LRsei.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-D41snvMv.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-CimMvV5s.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-B8REmuO-.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-CxRpK5jE.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-fWtGELi2.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-fb0YwS35.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-B3VsCXXw.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-DBh8Uy2h.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-CEdjgbTo.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-cGHqULSl.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-D6Lmhbhs.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-DXIhYHdD.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-DxiyOp8h.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-CvtZHmGc.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-D45tfDBY.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-nOhxqFLH.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-Bbi8V8Pi.js").then((n) => n.t),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-C6pEtr03.js"),
	"./pages/admin/export-templates/create.tsx": () => import("./assets/create-DeHbaIQJ.js"),
	"./pages/admin/export-templates/delete.tsx": () => import("./assets/delete-Co_4MBK-.js"),
	"./pages/admin/export-templates/index.tsx": () => import("./assets/export-templates-QoW5tCZ-.js").then((n) => n.t),
	"./pages/admin/export-templates/show.tsx": () => import("./assets/show-DTH9ap_T.js"),
	"./pages/admin/faqs/create.tsx": () => import("./assets/create-CTzSs6C1.js"),
	"./pages/admin/faqs/delete.tsx": () => import("./assets/delete-CQVTcLYL.js"),
	"./pages/admin/faqs/index.tsx": () => import("./assets/faqs-CjN4-k6F.js"),
	"./pages/admin/faqs/show.tsx": () => import("./assets/show-D0M0RHHN.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-qGSEMIQH.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-BQmfj4lZ.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-TC0MuOss.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-BPly3SJn.js"),
	"./pages/admin/pages/create.tsx": () => import("./assets/create--iX90ILO.js"),
	"./pages/admin/pages/delete.tsx": () => import("./assets/delete-BY2JbHW0.js"),
	"./pages/admin/pages/index.tsx": () => import("./assets/pages-DH-_CV8C.js").then((n) => n.t),
	"./pages/admin/pages/show.tsx": () => import("./assets/show-CL6bthz5.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-Da_qRKuR.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-yu2V8b3F.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-BGr8MrL1.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-Bh_m7hl-.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-IT-GxYA8.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-CgZ26qLm.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-zZ7oCNZ2.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-CWXd0632.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-DkEeqaW-.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-BaEL4Fcs.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-6RodNRU0.js").then((n) => n.t),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-64h0B5Gp.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-Bn_uH8io.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-AHexcQOS.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-C1FNt6Uv.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-BdOoN5-P.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-Cja87Icb.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-I0NUr78T.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-C_w_kxNO.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-tJLp3Xcj.js"),
	"./pages/admin/role-menu-permissions/create.tsx": () => import("./assets/create-CaL3dC7A.js"),
	"./pages/admin/role-menu-permissions/delete.tsx": () => import("./assets/delete-CzpMycT1.js"),
	"./pages/admin/role-menu-permissions/index.tsx": () => import("./assets/role-menu-permissions-CqjuCGpb.js").then((n) => n.t),
	"./pages/admin/role-menu-permissions/show.tsx": () => import("./assets/show-C8r4MTBV.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-D8AExxHD.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-_3Tjw1v-.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-BBErlsMC.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-BlWd686s.js"),
	"./pages/admin/security-log/index.tsx": () => import("./assets/security-log-DJueClVr.js").then((n) => n.t),
	"./pages/admin/security-log/show.tsx": () => import("./assets/show-DIg_OTmc.js"),
	"./pages/admin/setting/create.tsx": () => import("./assets/create-BVCBg7Ie.js"),
	"./pages/admin/setting/delete.tsx": () => import("./assets/delete-s-m8sneP.js"),
	"./pages/admin/setting/index.tsx": () => import("./assets/setting-COsT5Vv8.js").then((n) => n.t),
	"./pages/admin/setting/show.tsx": () => import("./assets/show-C-54j5ba.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-DFhPAVvm.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-BtiH924Y.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-DDavA7Sv.js").then((n) => n.t),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-C_pb05zJ.js"),
	"./pages/admin/temple-achievements/create.tsx": () => import("./assets/create-wD_g03Gn.js"),
	"./pages/admin/temple-achievements/delete.tsx": () => import("./assets/delete-Cx-dX5pz.js"),
	"./pages/admin/temple-achievements/index.tsx": () => import("./assets/temple-achievements-CxDxQg4I.js").then((n) => n.t),
	"./pages/admin/temple-achievements/show.tsx": () => import("./assets/show-DylYPbp1.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-BeNF65ew.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete--eGRoMje.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-_DKzuUgY.js").then((n) => n.t),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-BYa4XgN4.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-D-ona84k.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-DCzcYJih.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-BhQ25VHq.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-Dtfsuym9.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CaNl_EHY.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-D7MM8yRE.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-C7U2G8il.js").then((n) => n.t),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-DS3iC8lV.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-40eHN3yb.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-CVa-x1y8.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-8PvWXlRL.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-DAA-hSTE.js"),
	"./pages/admin/temple-heroes/create.tsx": () => import("./assets/create-DNJaD4XJ.js"),
	"./pages/admin/temple-heroes/delete.tsx": () => import("./assets/delete-BDbcBH15.js"),
	"./pages/admin/temple-heroes/index.tsx": () => import("./assets/temple-heroes-CGrm0VO4.js"),
	"./pages/admin/temple-heroes/show.tsx": () => import("./assets/show-B-MkhGGF.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-Cnqf8sWi.js"),
	"./pages/admin/temple-menus/create.tsx": () => import("./assets/create-CyLBzOa3.js"),
	"./pages/admin/temple-menus/delete.tsx": () => import("./assets/delete-CUr5aOF1.js"),
	"./pages/admin/temple-menus/index.tsx": () => import("./assets/temple-menus-C80FY8wE.js").then((n) => n.t),
	"./pages/admin/temple-menus/show.tsx": () => import("./assets/show-vA57JPJq.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-D4c0kMvH.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CMXWlVaS.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-YIBWt_ke.js").then((n) => n.t),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-Djk41ydE.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-69P802GF.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-CU8hq-hE.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-Baj3-Fvo.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-Cv5qERfL.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-DDLOF__W.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-BtAANTP3.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-B1MyLlcr.js").then((n) => n.t),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CEprGksa.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-BoaSyZgp.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-Cb-SVv4Y.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DLeWWrE4.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-B_PPz1_W.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-De7yuJa7.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-WT2lA_zf.js").then((n) => n.t),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-BiKBs09E.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-DGVJm_Eg.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-yP-13gmE.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-CXIxfBmZ.js").then((n) => n.t),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-DlEvz0Yt.js"),
	"./pages/admin/temple-refuge-periods/create.tsx": () => import("./assets/create-DrxpI-mo.js"),
	"./pages/admin/temple-refuge-periods/delete.tsx": () => import("./assets/delete-uanJf9_s.js"),
	"./pages/admin/temple-refuge-periods/index.tsx": () => import("./assets/temple-refuge-periods-B-I-rSw6.js").then((n) => n.t),
	"./pages/admin/temple-refuge-periods/show.tsx": () => import("./assets/show-C1g4Y4gR.js"),
	"./pages/admin/temple-refuge-registrations/create.tsx": () => import("./assets/create-DfV9px_M.js"),
	"./pages/admin/temple-refuge-registrations/delete.tsx": () => import("./assets/delete-DZbSw0EA.js"),
	"./pages/admin/temple-refuge-registrations/index.tsx": () => import("./assets/temple-refuge-registrations-C4QfMg_P.js").then((n) => n.t),
	"./pages/admin/temple-refuge-registrations/show.tsx": () => import("./assets/show-C0IYc75x.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-CB9b-0Ta.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-ChBllE4U.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-cCpNZCvG.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-DG0Pyg1n.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-DfN78c8f.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-C8Z6svNN.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-BfQY7acu.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-B8qNP7l8.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-DlrW3Z-O.js"),
	"./pages/admin/temple-tags/create.tsx": () => import("./assets/create-CoM2nAnr.js"),
	"./pages/admin/temple-tags/delete.tsx": () => import("./assets/delete-DrHCAi5N.js"),
	"./pages/admin/temple-tags/index.tsx": () => import("./assets/temple-tags-DQXDO-rc.js").then((n) => n.t),
	"./pages/admin/temple-tags/show.tsx": () => import("./assets/show-BOc_Vl5D.js"),
	"./pages/admin/temple-web-announcements/create.tsx": () => import("./assets/create-6iwU-zNG.js"),
	"./pages/admin/temple-web-announcements/delete.tsx": () => import("./assets/delete-BBtCl-xL.js"),
	"./pages/admin/temple-web-announcements/index.tsx": () => import("./assets/temple-web-announcements-CQmTEe-6.js").then((n) => n.t),
	"./pages/admin/temple-web-announcements/show.tsx": () => import("./assets/show-2mH9hMMC.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-LsC_ISXZ.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-Du7mLG1f.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-3WmWHgfD.js").then((n) => n.t),
	"./pages/admin/user/show.tsx": () => import("./assets/show-00Q4xuNb.js"),
	"./pages/admin/user-sessions/index.tsx": () => import("./assets/user-sessions-C4cfSLSN.js").then((n) => n.t),
	"./pages/admin/user-sessions/show.tsx": () => import("./assets/show-CJHN_Mgf.js"),
	"./pages/admin/volunteer-assignments/create.tsx": () => import("./assets/create-BSK8OrW1.js"),
	"./pages/admin/volunteer-assignments/delete.tsx": () => import("./assets/delete-DnIymQso.js"),
	"./pages/admin/volunteer-assignments/index.tsx": () => import("./assets/volunteer-assignments-DHTIadWR.js").then((n) => n.t),
	"./pages/admin/volunteer-assignments/show.tsx": () => import("./assets/show-CkV_Y_XE.js"),
	"./pages/admin/volunteer-team-members/create.tsx": () => import("./assets/create-COFeK42b.js"),
	"./pages/admin/volunteer-team-members/delete.tsx": () => import("./assets/delete-D6fdFvmL.js"),
	"./pages/admin/volunteer-team-members/index.tsx": () => import("./assets/volunteer-team-members-BUNFkV2p.js").then((n) => n.t),
	"./pages/admin/volunteer-team-members/show.tsx": () => import("./assets/show-C4fEvwoI.js"),
	"./pages/admin/volunteer-teams/create.tsx": () => import("./assets/create-BS1J6qbl.js"),
	"./pages/admin/volunteer-teams/delete.tsx": () => import("./assets/delete-C4Vf2WIg.js"),
	"./pages/admin/volunteer-teams/index.tsx": () => import("./assets/volunteer-teams-DgeNLfCS.js").then((n) => n.t),
	"./pages/admin/volunteer-teams/show.tsx": () => import("./assets/show-DX1LtemL.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-C9d5boam.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-BArVvhS_.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-BPvIwHf0.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-kpIKPO8T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-Di9xlfYi.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-DnsEFbJM.js"),
	"./pages/user/account/components/AccountAssignmentsTab.tsx": () => import("./assets/AccountAssignmentsTab-0ie2Tyy5.js"),
	"./pages/user/account/components/AccountCommentsTab.tsx": () => import("./assets/AccountCommentsTab-BP18lI4R.js"),
	"./pages/user/account/components/AccountDonationsTab.tsx": () => import("./assets/AccountDonationsTab-CuDPYaK6.js"),
	"./pages/user/account/components/AccountFavoritesTab.tsx": () => import("./assets/AccountFavoritesTab-BD8R4Myi.js"),
	"./pages/user/account/components/AccountProfileTab.tsx": () => import("./assets/AccountProfileTab-XIXJHwgB.js"),
	"./pages/user/account/components/AccountRefugeCardTab.tsx": () => import("./assets/AccountRefugeCardTab-DMgRXscU.js"),
	"./pages/user/account/components/AccountRetreatsTab.tsx": () => import("./assets/AccountRetreatsTab-C1dgo-I-.js"),
	"./pages/user/account/components/AccountSecurityTab.tsx": () => import("./assets/AccountSecurityTab-D7dAH-ay.js"),
	"./pages/user/account/index.tsx": () => import("./assets/account-BWtXMb8I.js"),
	"./pages/user/auth/AuthPages.tsx": () => import("./assets/AuthPages-BBUQ2o-0.js"),
	"./pages/user/auth/forgot-password.tsx": () => import("./assets/forgot-password-COwJAHdm.js"),
	"./pages/user/auth/login.tsx": () => import("./assets/login-GgGBfPyM.js"),
	"./pages/user/auth/register.tsx": () => import("./assets/register-T2CegLvL.js"),
	"./pages/user/auth/reset-password.tsx": () => import("./assets/reset-password-DahgJUCs.js"),
	"./pages/user/auth/verify-otp.tsx": () => import("./assets/verify-otp-CRfkcuom.js"),
	"./pages/user/dharma-voice/index.tsx": () => import("./assets/dharma-voice-eTEAghbZ.js"),
	"./pages/user/donation/index.tsx": () => import("./assets/donation-B12bh_Gl.js"),
	"./pages/user/errors/ClientErrorViews.tsx": () => import("./assets/ClientErrorViews-C4HjTJ_K.js"),
	"./pages/user/faq/index.tsx": () => import("./assets/faq-BkflJCyQ.js"),
	"./pages/user/gallery/index.tsx": () => import("./assets/gallery-BdXvd7M-.js"),
	"./pages/user/home/components/HomeAbbotAndScheduleSection.tsx": () => import("./assets/HomeAbbotAndScheduleSection-CbTlIkeB.js"),
	"./pages/user/home/components/HomeDharmaAndFundsSection.tsx": () => import("./assets/HomeDharmaAndFundsSection-DbSIB30y.js"),
	"./pages/user/home/components/HomeDharmaAndScripturesSection.tsx": () => import("./assets/HomeDharmaAndScripturesSection-elhS8mYF.js"),
	"./pages/user/home/components/HomeHeroSection.tsx": () => import("./assets/HomeHeroSection-CgtB_IaZ.js"),
	"./pages/user/home/components/HomeNewsSection.tsx": () => import("./assets/HomeNewsSection-DazRM_q2.js"),
	"./pages/user/home/components/HomePrayerModal.tsx": () => import("./assets/HomePrayerModal-CN7CM7_L.js"),
	"./pages/user/home/components/HomeQuickActions.tsx": () => import("./assets/HomeQuickActions-Cl2pdoJ2.js"),
	"./pages/user/home/components/HomeRetreatsSection.tsx": () => import("./assets/HomeRetreatsSection-Cldji3Wu.js"),
	"./pages/user/home/index.tsx": () => import("./assets/home-BPzo3UEF.js"),
	"./pages/user/introduction/index.tsx": () => import("./assets/introduction-CLIMJV58.js"),
	"./pages/user/legal/privacy.tsx": () => import("./assets/privacy--njC257Y.js"),
	"./pages/user/legal/terms.tsx": () => import("./assets/terms-BvsXNBsM.js"),
	"./pages/user/monastic/index.tsx": () => import("./assets/monastic-u9qviBD5.js"),
	"./pages/user/news/index.tsx": () => import("./assets/news-DwlQ1XLP.js"),
	"./pages/user/news/show.tsx": () => import("./assets/show-DV70E2yw.js"),
	"./pages/user/refuge-registration/index.tsx": () => import("./assets/refuge-registration-Bc3Dte3E.js"),
	"./pages/user/ritual-retreat/index.tsx": () => import("./assets/ritual-retreat-0Ukyva06.js"),
	"./pages/user/search/index.tsx": () => import("./assets/search-DdsjUoWX.js"),
	"./pages/user/volunteer-registration/index.tsx": () => import("./assets/volunteer-registration-BghP9kS3.js")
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