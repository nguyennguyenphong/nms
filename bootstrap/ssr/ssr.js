import { createInertiaApp, router, usePage } from "@inertiajs/react";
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
// resources/js/shared/i18n/translate.ts
function translate(translations, key, replacements) {
	const value = key.split(".").reduce((current, segment) => {
		if (current === null || typeof current !== "object" || !(segment in current)) return;
		return current[segment];
	}, translations);
	if (typeof value !== "string") return key;
	if (!replacements) return value;
	return value.replace(/:([a-zA-Z_][a-zA-Z0-9_]*)/g, (placeholder, name) => {
		return name in replacements ? String(replacements[name]) : placeholder;
	});
}
// resources/js/shared/i18n/useTranslation.ts
function useTranslation() {
	const { translations } = usePage().props;
	return { t: (key, replacements) => translate(translations.admin, key, replacements) };
}
// resources/js/shared/ui/feedback/LoadingOverley.tsx
function LoadingOverlay({ visible = true, size = "xl", type = "dots", color = "blue", message, ...props }) {
	const { t } = useTranslation();
	if (!visible) return null;
	const resolvedMessage = message === void 0 ? t("feedback.loading") : message;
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
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-ZHC1qTYH.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-CcZstCSy.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-CyTYR4wI.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp--I6LVO91.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-tJG0xX8P.js"),
	"./pages/admin/dharma-voice-category/create.tsx": () => import("./assets/create-D4hbFTRq.js"),
	"./pages/admin/dharma-voice-category/delete.tsx": () => import("./assets/delete-BVOxEv1K.js"),
	"./pages/admin/dharma-voice-category/index.tsx": () => import("./assets/dharma-voice-category-Cd7cDOsh.js"),
	"./pages/admin/dharma-voice-category/show.tsx": () => import("./assets/show-gqA-Ebba.js"),
	"./pages/admin/temple-event/create.tsx": () => import("./assets/create-D8oJuPeN.js"),
	"./pages/admin/temple-event/delete.tsx": () => import("./assets/delete-pnyG5pSx.js"),
	"./pages/admin/temple-event/index.tsx": () => import("./assets/temple-event-B1zPnrgp.js"),
	"./pages/admin/temple-event/show.tsx": () => import("./assets/show-CikW57mg.js"),
	"./pages/admin/temple-event-category/create.tsx": () => import("./assets/create-GyTvmUUi.js"),
	"./pages/admin/temple-event-category/delete.tsx": () => import("./assets/delete-BYeqcKzo.js"),
	"./pages/admin/temple-event-category/index.tsx": () => import("./assets/temple-event-category-isEf5N7z.js"),
	"./pages/admin/temple-event-category/show.tsx": () => import("./assets/show-mmoP6UIz.js"),
	"./pages/admin/temple-scripture-category/create.tsx": () => import("./assets/create-B-ctGb9I.js"),
	"./pages/admin/temple-scripture-category/delete.tsx": () => import("./assets/delete-CyQcBPbz.js"),
	"./pages/admin/temple-scripture-category/index.tsx": () => import("./assets/temple-scripture-category-C-i-jGAA.js"),
	"./pages/admin/temple-scripture-category/show.tsx": () => import("./assets/show-DSFQ-txp.js"),
	"./pages/errors/forbidden.tsx": () => import("./assets/forbidden-D5vjQtRf.js"),
	"./pages/errors/method-not-allowed.tsx": () => import("./assets/method-not-allowed-XIgBJYeL.js"),
	"./pages/errors/not-found.tsx": () => import("./assets/not-found-B2aLTNA-.js"),
	"./pages/errors/server-error.tsx": () => import("./assets/server-error-DjzAr8RY.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-_593MYEP.js"),
	"./pages/errors/unauthorized.tsx": () => import("./assets/unauthorized-C5otsHDl.js")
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
export { renderPage as default, useTranslation as n, getDateLocaleConfig as r, InertiaLoadingButtonContext as t };

//# sourceMappingURL=ssr.js.map