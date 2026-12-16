import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/permission/create.tsx
var PermissionForm = lazy(() => import("./PermissionForm-PtvqyQ5R.js"));
function PermissionCreate({ resources, actions, existingActionsByResource, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.permissionCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.permissionCreateTitle"),
				description: t("pageHeader.permissionCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.permissions"),
						href: urls.list
					},
					{ label: t("actions.create") }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(PermissionForm, {
					resources,
					actions,
					existingActionsByResource,
					actionUrl: urls.store,
					cancelUrl: urls.list
				})
			})]
		})
	});
}
export { PermissionCreate as default };

//# sourceMappingURL=create-CS1bl8Xl.js.map