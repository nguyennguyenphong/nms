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
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-BvJ0mJSr.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-Bxdh7eWe.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-m9RHbult.js"),
	"./pages/admin/auth/two-factor-challenge.tsx": () => import("./assets/two-factor-challenge-DbNqrs2T.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-iJauuBZp.js"),
	"./pages/admin/buddhist/create.tsx": () => import("./assets/create-e1-CxVqN.js"),
	"./pages/admin/buddhist/delete.tsx": () => import("./assets/delete-DHJrBZhq.js"),
	"./pages/admin/buddhist/index.tsx": () => import("./assets/buddhist-BKsOBoUK.js"),
	"./pages/admin/buddhist/show.tsx": () => import("./assets/show-BAh-4oq2.js"),
	"./pages/admin/charity-activity/create.tsx": () => import("./assets/create-CutEO7vt.js"),
	"./pages/admin/charity-activity/delete.tsx": () => import("./assets/delete-CAglDLDk.js"),
	"./pages/admin/charity-activity/index.tsx": () => import("./assets/charity-activity-C8GYVPkW.js"),
	"./pages/admin/charity-activity/show.tsx": () => import("./assets/show-XlVM5240.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-DNmHCVFv.js"),
	"./pages/admin/dharma-voice/create.tsx": () => import("./assets/create-CCoCf3c5.js"),
	"./pages/admin/dharma-voice/delete.tsx": () => import("./assets/delete-C9yrQHGJ.js"),
	"./pages/admin/dharma-voice/index.tsx": () => import("./assets/dharma-voice-CrJiSpmA.js"),
	"./pages/admin/dharma-voice/show.tsx": () => import("./assets/show-BnqmTjnW.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-Dp_zJ-6Y.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-C5Ek1IOU.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-BQkBKO0Y.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-Dn-V_eq3.js"),
	"./pages/admin/donation/create.tsx": () => import("./assets/create-DQse-zIh.js"),
	"./pages/admin/donation/delete.tsx": () => import("./assets/delete-CaM49g_J.js"),
	"./pages/admin/donation/index.tsx": () => import("./assets/donation-B_Jc8eIO.js"),
	"./pages/admin/donation/show.tsx": () => import("./assets/show-BkAf7QRC.js"),
	"./pages/admin/donation-fund/create.tsx": () => import("./assets/create-DJ-426Zg.js"),
	"./pages/admin/donation-fund/delete.tsx": () => import("./assets/delete-B0lTCfS5.js"),
	"./pages/admin/donation-fund/index.tsx": () => import("./assets/donation-fund-CbU2ea9s.js"),
	"./pages/admin/donation-fund/show.tsx": () => import("./assets/show-BqrA_iWo.js"),
	"./pages/admin/email-subscriber/create.tsx": () => import("./assets/create-Dvpqtl1G.js"),
	"./pages/admin/email-subscriber/delete.tsx": () => import("./assets/delete-CWvrwkSp.js"),
	"./pages/admin/email-subscriber/index.tsx": () => import("./assets/email-subscriber-D-jOiNIp.js"),
	"./pages/admin/email-subscriber/show.tsx": () => import("./assets/show-3MD49qba.js"),
	"./pages/admin/monastic/create.tsx": () => import("./assets/create-fUUYUsks.js"),
	"./pages/admin/monastic/delete.tsx": () => import("./assets/delete-43zyStVK.js"),
	"./pages/admin/monastic/index.tsx": () => import("./assets/monastic-CMnDfmeg.js"),
	"./pages/admin/monastic/show.tsx": () => import("./assets/show-B72TtJvT.js"),
	"./pages/admin/permission/create.tsx": () => import("./assets/create-CS1bl8Xl.js"),
	"./pages/admin/permission/delete.tsx": () => import("./assets/delete-Cy-k4TU7.js"),
	"./pages/admin/permission/index.tsx": () => import("./assets/permission-E7O0RCWV.js").then((n) => n.t),
	"./pages/admin/permission/show.tsx": () => import("./assets/show-CNLpbuB8.js"),
	"./pages/admin/permission-role/create.tsx": () => import("./assets/create-CzyZk40P.js"),
	"./pages/admin/permission-role/delete.tsx": () => import("./assets/delete-ChNRmAAH.js"),
	"./pages/admin/permission-role/index.tsx": () => import("./assets/permission-role-DOp85bcc.js").then((n) => n.t),
	"./pages/admin/permission-role/show.tsx": () => import("./assets/show-CfDEn_XX.js"),
	"./pages/admin/retreat/create.tsx": () => import("./assets/create-dBPqmVer.js"),
	"./pages/admin/retreat/delete.tsx": () => import("./assets/delete-CKuHpciU.js"),
	"./pages/admin/retreat/index.tsx": () => import("./assets/retreat-CxmP_p7O.js"),
	"./pages/admin/retreat/show.tsx": () => import("./assets/show-gKSFUGqp.js"),
	"./pages/admin/retreat-category/create.tsx": () => import("./assets/create-DLys3sYL.js"),
	"./pages/admin/retreat-category/delete.tsx": () => import("./assets/delete-X2jjwokS.js"),
	"./pages/admin/retreat-category/index.tsx": () => import("./assets/retreat-category-Ejy6Lu9-.js"),
	"./pages/admin/retreat-category/show.tsx": () => import("./assets/show-D5NrI87e.js"),
	"./pages/admin/role/create.tsx": () => import("./assets/create-kqRwo0aS.js"),
	"./pages/admin/role/delete.tsx": () => import("./assets/delete-D4K9TBla.js"),
	"./pages/admin/role/index.tsx": () => import("./assets/role-DtDMtioI.js").then((n) => n.t),
	"./pages/admin/role/show.tsx": () => import("./assets/show-WWNy3SZ5.js"),
	"./pages/admin/role-user/create.tsx": () => import("./assets/create-DjjhnhFH.js"),
	"./pages/admin/role-user/delete.tsx": () => import("./assets/delete-X_b_VYWT.js"),
	"./pages/admin/role-user/index.tsx": () => import("./assets/role-user-i-0RxSYk.js").then((n) => n.t),
	"./pages/admin/role-user/show.tsx": () => import("./assets/show-UoNZpjD_.js"),
	"./pages/admin/temple-abbot/create.tsx": () => import("./assets/create-gNk2tiek.js"),
	"./pages/admin/temple-abbot/delete.tsx": () => import("./assets/delete-DznrAB-W.js"),
	"./pages/admin/temple-abbot/index.tsx": () => import("./assets/temple-abbot-C2fDKuMY.js"),
	"./pages/admin/temple-abbot/show.tsx": () => import("./assets/show-DfX0pomq.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-DYfBdftT.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-r3Jt7cTC.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-DuXoqwy7.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-tDwNwoVG.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-a1PhKVsF.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-HW0NAzAf.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-CpMhOg0c.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-BODryd_-.js"),
	"./pages/admin/temple-gallery/create.tsx": () => import("./assets/create-CR1leFxv.js"),
	"./pages/admin/temple-gallery/delete.tsx": () => import("./assets/delete-DkBqLYvd.js"),
	"./pages/admin/temple-gallery/index.tsx": () => import("./assets/temple-gallery-ClAIDQAv.js"),
	"./pages/admin/temple-gallery/show.tsx": () => import("./assets/show-D1gXiCxi.js"),
	"./pages/admin/temple-gallery-category/create.tsx": () => import("./assets/create-M4gWdXBF.js"),
	"./pages/admin/temple-gallery-category/delete.tsx": () => import("./assets/delete-fSlKkcKB.js"),
	"./pages/admin/temple-gallery-category/index.tsx": () => import("./assets/temple-gallery-category-BnEXi2NK.js"),
	"./pages/admin/temple-gallery-category/show.tsx": () => import("./assets/show-CfLYnMP3.js"),
	"./pages/admin/temple-info/index.tsx": () => import("./assets/temple-info-D0CRpaBc.js"),
	"./pages/admin/temple-news/create.tsx": () => import("./assets/create-CxsIAuBy.js"),
	"./pages/admin/temple-news/delete.tsx": () => import("./assets/delete-CJUQpbZc.js"),
	"./pages/admin/temple-news/index.tsx": () => import("./assets/temple-news-BV4KrGjK.js"),
	"./pages/admin/temple-news/show.tsx": () => import("./assets/show-Cn47_4WC.js"),
	"./pages/admin/temple-news-category/create.tsx": () => import("./assets/create-BqDnTK4Z.js"),
	"./pages/admin/temple-news-category/delete.tsx": () => import("./assets/delete-Bpu2obmy.js"),
	"./pages/admin/temple-news-category/index.tsx": () => import("./assets/temple-news-category-CVbEHbu7.js"),
	"./pages/admin/temple-news-category/show.tsx": () => import("./assets/show-0jjQOIC3.js"),
	"./pages/admin/temple-notification-campaign/create.tsx": () => import("./assets/create-cdteytHZ.js"),
	"./pages/admin/temple-notification-campaign/delete.tsx": () => import("./assets/delete-P9ug5ohA.js"),
	"./pages/admin/temple-notification-campaign/index.tsx": () => import("./assets/temple-notification-campaign-DBon8lls.js"),
	"./pages/admin/temple-notification-campaign/show.tsx": () => import("./assets/show-BncflA-Z.js"),
	"./pages/admin/temple-notification-category/create.tsx": () => import("./assets/create-TJ7r0cv4.js"),
	"./pages/admin/temple-notification-category/delete.tsx": () => import("./assets/delete-BIIwS3mM.js"),
	"./pages/admin/temple-notification-category/index.tsx": () => import("./assets/temple-notification-category-Buo_k0ku.js"),
	"./pages/admin/temple-notification-category/show.tsx": () => import("./assets/show-aaP0ZM6G.js"),
	"./pages/admin/temple-notification-log/delete.tsx": () => import("./assets/delete-CI_VNkjv.js"),
	"./pages/admin/temple-notification-log/index.tsx": () => import("./assets/temple-notification-log-D7E6bg_a.js"),
	"./pages/admin/temple-notification-log/show.tsx": () => import("./assets/show-BlYfk3A0.js"),
	"./pages/admin/temple-notification-template/create.tsx": () => import("./assets/create-BlQSm1Gm.js"),
	"./pages/admin/temple-notification-template/delete.tsx": () => import("./assets/delete-DeNQBXh2.js"),
	"./pages/admin/temple-notification-template/index.tsx": () => import("./assets/temple-notification-template-Bsaf2FRG.js"),
	"./pages/admin/temple-notification-template/show.tsx": () => import("./assets/show-CgJ1JwlY.js"),
	"./pages/admin/temple-rule/index.tsx": () => import("./assets/temple-rule-CYgIfLAI.js"),
	"./pages/admin/temple-scripture/create.tsx": () => import("./assets/create-D9p842nG.js"),
	"./pages/admin/temple-scripture/delete.tsx": () => import("./assets/delete-CZAX31ox.js"),
	"./pages/admin/temple-scripture/index.tsx": () => import("./assets/temple-scripture-r4Y56tbM.js"),
	"./pages/admin/temple-scripture/show.tsx": () => import("./assets/show-ilAQ0XXu.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-B-lqsjlK.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-DxCDasz8.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-RJeF395e.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-CgZ7yuhM.js"),
	"./pages/admin/user/create.tsx": () => import("./assets/create-B2-4R0gg.js"),
	"./pages/admin/user/delete.tsx": () => import("./assets/delete-9iCB9458.js"),
	"./pages/admin/user/index.tsx": () => import("./assets/user-BYLJSzc4.js"),
	"./pages/admin/user/show.tsx": () => import("./assets/show-D7jH3Su6.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-BenMf91S.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-CbdSqjYW.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-DSmQe4mB.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-bXICIfTq.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-ClWaVRTZ.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-7rt9vXti.js")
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