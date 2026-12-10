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
		dateFormat: "DD/MM/YYYY",
		dateTimeFormat: "DD/MM/YYYY HH:mm",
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
		dateFormat: "MM/DD/YYYY",
		dateTimeFormat: "MM/DD/YYYY hh:mm A",
		timePlaceholder: "Select time"
	}
};
function resolveSupportedLocale(locale) {
	if (locale === "vi" || locale === "zh" || locale === "en") return locale;
	if (locale?.startsWith("zh")) return "zh";
	if (locale?.startsWith("en")) return "en";
	return "vi";
}
function getDateLocaleConfig(locale) {
	return DATE_LOCALE_CONFIGS[resolveSupportedLocale(locale)];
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
var theme = createTheme({
	defaultRadius: "md",
	cursorType: "pointer"
});
function AppProviders({ locale = "vi", children }) {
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
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-BB8tO7yO.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-TqK9HN9T.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-_XNu4I0g.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-D1K2oq-s.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-Dis3PGYB.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-eWjG-R6G.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-CU5Nq6oC.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-62IODi-h.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-CLxpFpe_.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-wt8mEv-3.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-DwCIz_Q1.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-De8kTMtq.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-Dl057En-.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-DdLSXO4e.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-DVbmqsUh.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CfbVO_Ar.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-CofF3Uv-.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-DqR_BTjc.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-D7DFDl4R.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-BZAMJUCD.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-DcBCWrip.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-sRBx7zuw.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-DZV_iAT0.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-LSi61YyM.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-CquNCA4A.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-DooFCQJw.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-BtYB4-Gn.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-B-Xb3R8E.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-fd6T3dqG.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-DpimFkGx.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-BHmRERC4.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-DC_rWFBK.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-dCr9NcjV.js"),
	"./pages/admin/temple-notification-category/create 2.tsx": () => import("./assets/create 2-Dx6VNH4d.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-BvipfI4Q.js"),
	"./pages/admin/temple-notification-category/delete 2.tsx": () => import("./assets/delete 2-Ce40FF9Q.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-CJY1eZj1.js"),
	"./pages/admin/temple-notification-category/index 2.tsx": () => import("./assets/index 2-DyxnOa_3.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-JwGLHl3P.js"),
	"./pages/admin/temple-notification-category/show 2.tsx": () => import("./assets/show 2-Dz-PlIMC.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-KgTbpSna.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-A70mkVWU.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete--_PrHH4p.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-BIMFf78E.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-CCkhFeXo.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-C1Q0qYmC.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-CRj88uD8.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-CFfAyhYz.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-BtgXxZIR.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-Dn1sEClU.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-CzSXvll9.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-D4lK86XP.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-DaGGjC4T.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-CD1P9Ouw.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-c4SodE5G.js")
});
var renderPage = (page) => createInertiaApp({
	page,
	render: renderToString,
	resolve: async (name) => {
		const loader = pages[`./pages/${name}.tsx`];
		if (!loader) throw new Error(`Unknown Inertia page: ${name}`);
		return (await loader()).default;
	},
	setup: ({ App, props }) => /* @__PURE__ */ jsx(AppProviders, { children: /* @__PURE__ */ jsx(App, { ...props }) })
});
createServer(renderPage);
export { renderPage as default, getDateLocaleConfig as n, InertiaLoadingButtonContext as t };

//# sourceMappingURL=ssr.js.map