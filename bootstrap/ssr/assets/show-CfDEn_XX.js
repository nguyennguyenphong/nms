import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/permission-role/show.tsx
var PermissionRoleForm = lazy(() => import("./PermissionRoleForm-DqzYb9Hy.js"));
function PermissionRoleShow({ item, roles, permissions, urls }) {
	const { t } = useTranslation();
	const displayLabel = `${item.role_name ?? item.role_id} - ${item.permission_name ?? item.permission_id}`;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: displayLabel,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.permissionRoleDetailTitle"),
				description: t("pageHeader.permissionRoleDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.permissionRoles"),
						href: urls.list
					},
					{ label: displayLabel }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(PermissionRoleForm, {
					item,
					roles,
					permissions,
					actionUrl: urls.update,
					cancelUrl: urls.list,
					deleteConfirmationUrl: urls.deleteConfirmation,
					searchPermissionsUrl: urls.searchPermissions
				})
			})]
		})
	});
}
export { PermissionRoleShow as default };

//# sourceMappingURL=show-CfDEn_XX.js.map