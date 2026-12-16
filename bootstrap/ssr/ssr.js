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
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-C4onggLI.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-DRmC4-uR.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-DoLdSLf4.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-CAGgmQDY.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-BTWj-y0q.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-CBxzqOHN.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-BgsHWxfG.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-BwWhfeP8.js"),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-DQPD8NeT.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-BUssc1Ef.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-MdT1-OsR.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-CIHYB_rO.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-zWmc0ZJ7.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-CiB6GjG-.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-Do-o-lsU.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-BP7WGBfu.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-CUNek_L-.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-z4fVxioU.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-8mPtO9mR.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-BNML8mUt.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-BXrX8YO7.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-Bz691QPj.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-BATI0nJf.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-C1Od0b9Z.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-Fbbzsx2X.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-DBNxxEd5.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DJq9X_Qx.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-iHJMQssJ.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-CRLrvbNh.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-y8dEjhAE.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-De4Y_5A3.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-Bz3GwM-T.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-BQ_IAbOs.js"),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-D1Om3SDf.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-BdMvKbHy.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-CpaQ_ipZ.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-Zq852t0h.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-GotL_Kdh.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-B3arB7AN.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-CfwZ8Dmg.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-Dy2zhfEf.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-PbjKk-FS.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-BInDplMl.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-CtYnhfOL.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-CGXQ3FlO.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-DduGwLZh.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-Bg5BohkQ.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-I1xyce4H.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-CC6pxE3v.js"),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-DGglPhQC.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-Bg2zU6yf.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-kWKGUlT6.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DyzlZs05.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-BojYaUim.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-DXs0r2Ts.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-DYvbwZLe.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-CsG8bqJa.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-Cp7Ir_B1.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CplNrxKH.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-CuFYbV6L.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-B_ijVpMD.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-BGNTI8lT.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-Dt2cC4Mt.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-B60KvXQi.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-BTWxTNzD.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-D2JaFjle.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-DuQTIekc.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-CjjQrded.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-BXxkYKxj.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-C8WNoVIM.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-BxyK2GXJ.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-CztM5jD6.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-CUuRbxIz.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-B1MpF4Oy.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-DmrnxJJX.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-Cpu4lcJk.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-B9lsXR9g.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-DZfewKaE.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-CJStBfRD.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-Dn9hRyir.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-BlcTTw7d.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-CoUaSUma.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-DPmmYLIu.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-DK_qQdEp.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-kOUJepon.js"),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-C3TiE-4d.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BuzWyc3X.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-C_Q9zvt_.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-D7arvWbW.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-sZfq2xRa.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-WBHriHIX.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-D8XOD0Fx.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-DpWtxKuY.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-B1xJ2_-F.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-Bk7WHIse.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-DXO6c2Fe.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-DC9vTEBk.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-COfGNkZF.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-sAiPPeGd.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-lgdwCrmn.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-CRcLyk7U.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-Dzh1nZW4.js"),
	"./pages/admin/user/show.tsx": () => import("./assets/show-Da8JwHh8.js"),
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