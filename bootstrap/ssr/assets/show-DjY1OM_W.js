import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/role/show.tsx
var RoleForm = lazy(() => import("./RoleForm-BHEpcYbX.js"));
function RoleShow({ item, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: item.role_name,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.roleDetailTitle"),
				description: t("pageHeader.roleDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.roles"),
						href: urls.list
					},
					{ label: item.role_name }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(RoleForm, {
					item,
					actionUrl: urls.update,
					cancelUrl: urls.list,
					deleteConfirmationUrl: urls.deleteConfirmation
				})
			})]
		})
	});
}
export { RoleShow as default };

//# sourceMappingURL=show-DjY1OM_W.js.map