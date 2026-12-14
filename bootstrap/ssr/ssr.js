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
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-8SlTmLGK.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-Fs2Rx6uW.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-te6WEaB8.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-TdK6Xhy7.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CtPfLTUJ.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-BvKh9Mmg.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-ByX1e7Vy.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BTtqhiGG.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-BkXj6pHn.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-BcKpNCTs.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-B5D-1wKK.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-DjYTiyux.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-hzzm3vid.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-CDMCeK3S.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-DRFUfsvR.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-CShOhKmY.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-Bd2E7Q4K.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-BiNkOZdF.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-BdQhqZ4j.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-C7w-C7Ua.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-BRAVgmOY.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DAOGYSd4.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-C5c_aEDg.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-D4hu1XAQ.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-Bu_jdnKa.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-CNbbvToP.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-BvtDEguP.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-DPhLK8fd.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-CUb9_JNY.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-dtXc8HQK.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-BvA7ZLO6.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-Cz5JlxxN.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-DJTJhqPH.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-B0JGlgHO.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-C20NkHLa.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-24tBYDSy.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-Nkv-kmmm.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-Dq6dJiIA.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-kIqQf2Of.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-DazpRZsT.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-O6_8rfsG.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-DZUb4Rxi.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-D47ev9I3.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-D6aPEAtD.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-8DXXKTVn.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-B3gDZhrk.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-kDk1D5cl.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-CvIvFJLg.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-CWn6IiiY.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-BAxqRC2h.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CbUXqHNL.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news--aL_X3UU.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-CiU7F-5C.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-DyDQkw0C.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-DsdmwbJm.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-CYzltjbc.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-BWYjHYj0.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-D9dnhKNx.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-BJt3rQdd.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-CG-Tqgha.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-Ck5xMgSp.js"),
	"./pages/admin/temple-notification-category/create 2.tsx": () => import("./assets/create 2-LNfLTFfN.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-CjEYLpqD.js"),
	"./pages/admin/temple-notification-category/delete 2.tsx": () => import("./assets/delete 2-DHEURmR9.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-7V1YsbaW.js"),
	"./pages/admin/temple-notification-category/index 2.tsx": () => import("./assets/index 2-AyLUlC6O.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-CTGxblod.js"),
	"./pages/admin/temple-notification-category/show 2.tsx": () => import("./assets/show 2-AP1sleSw.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-CGY0sNZ8.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-CdaSr1gJ.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-Dx2fytiP.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-BOzB7rGE.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-BshFLfFA.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-BTxBh7Fl.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-Cn-Z7Y1L.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-C6HZg2sY.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-DTjiZwCE.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-CZfxEnaG.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-T-7EsIhM.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-CnMK4weg.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-1gGk8w80.js"),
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