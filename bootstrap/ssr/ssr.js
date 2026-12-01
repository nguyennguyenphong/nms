import { createInertiaApp } from "@inertiajs/react";
import createServer from "@inertiajs/react/server";
import { renderToString } from "react-dom/server";
import { MantineProvider, createTheme } from "@mantine/core";
import { Notifications } from "@mantine/notifications";
import "react";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/providers/AppProviders.tsx
var theme = createTheme({
	primaryColor: "blue",
	fontFamily: "Inter, sans-serif",
	defaultRadius: "md",
	cursorType: "pointer"
});
function AppProviders({ children }) {
	return /* @__PURE__ */ jsxs(MantineProvider, {
		theme,
		children: [/* @__PURE__ */ jsx(Notifications, { position: "top-right" }), children]
	});
}
// resources/js/ssr.tsx
var pages = /* #__PURE__ */ Object.assign({
	"./pages/admin/auth/confirm-password.tsx": () => import("./assets/confirm-password-CgOoa1zR.js"),
	"./pages/admin/auth/forgot-password.tsx": () => import("./assets/forgot-password-BB-K3o1D.js"),
	"./pages/admin/auth/login.tsx": () => import("./assets/login-CPYchlix.js"),
	"./pages/admin/auth/verify-otp.tsx": () => import("./assets/verify-otp-p2ulkfSH.js"),
	"./pages/admin/dashboard/index.tsx": () => import("./assets/dashboard-C2Zlh7ob.js"),
	"./pages/errors/too-many-requests.tsx": () => import("./assets/too-many-requests-BZj_WsOT.js")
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
export { renderPage as default };

//# sourceMappingURL=ssr.js.map