import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/permission-role/create.tsx
var PermissionRoleForm = lazy(() => import("./PermissionRoleForm-DqzYb9Hy.js"));
function PermissionRoleCreate({ roles, permissions, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.permissionRoleCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.permissionRoleCreateTitle"),
				description: t("pageHeader.permissionRoleCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.permissionRoles"),
						href: urls.list
					},
					{ label: t("actions.create") }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(PermissionRoleForm, {
					roles,
					permissions,
					actionUrl: urls.store,
					cancelUrl: urls.list,
					searchPermissionsUrl: urls.searchPermissions
				})
			})]
		})
	});
}
export { PermissionRoleCreate as default };

//# sourceMappingURL=create-CzyZk40P.js.map