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
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-DSu8AGSv.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-BvKh9Mmg.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-TS0rc3Pm.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-BKmCDai-.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-BkXj6pHn.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-DCpiRs8A.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-B5D-1wKK.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-DWesiTNe.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-DM7lJsUv.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-BIYAZSj5.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-DRFUfsvR.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-cofquO6c.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-BYErS6gy.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-CRbFugCx.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-BdQhqZ4j.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-Cop4gVnV.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-DPx3rr1M.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DC77r8Fx.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-C5c_aEDg.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-D1Dnxm41.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-B0ffK7SD.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-Dy1eMkpc.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-BvtDEguP.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-Cf_m6S_Z.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-B_FEdabo.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BcsysEkX.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-BvA7ZLO6.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-Hr-zLvyM.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-Cnc3TSoa.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-DhCfOWQb.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-C20NkHLa.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DFxg2vCp.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-CqVZfWC_.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-B8Fb_iui.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-kIqQf2Of.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-Du2Umf7U.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-BG3QC31B.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-UOyJcNmP.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-D47ev9I3.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-D6aPEAtD.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-Bz5QLBkI.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-vaXhz1XQ.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-kDk1D5cl.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-D-cDF5Sh.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-BhXpODjg.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-k2LpsLq2.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-Dsv9k3Vc.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CbUXqHNL.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-DAsY_hUF.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BYS0Jf9o.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-CRIqV00z.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-DsdmwbJm.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-B5ZjtyeW.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-BXxWaaoq.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-Dm53Htnx.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-BJt3rQdd.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-bEM2_ccn.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CpY2-ZG2.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-BJudUdH9.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-7V1YsbaW.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-DwU9d7Ea.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-D7D58C2n.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-Dlua_xer.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-DGbTK22F.js"),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-BdPh5Ba0.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-CZoA3IcM.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-Dx2fytiP.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-Bts228FH.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-9cIf_-5j.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-SqAKUaAh.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-Cn-Z7Y1L.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-CfNsmbqt.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-Ci67rySR.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-CIkR8lZd.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-T-7EsIhM.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-Bgnd1D4u.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-DYGxOvNK.js"),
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