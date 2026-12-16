import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/role-user/show.tsx
var RoleUserForm = lazy(() => import("./RoleUserForm-C8bhbKr4.js"));
function RoleUserShow({ item, users, roles, urls }) {
	const { t } = useTranslation();
	const displayLabel = `${item.user_name ?? item.user_id} - ${item.role_name ?? item.role_id}`;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: displayLabel,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.roleUserDetailTitle"),
				description: t("pageHeader.roleUserDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.roleUsers"),
						href: urls.list
					},
					{ label: displayLabel }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(RoleUserForm, {
					item,
					users,
					roles,
					actionUrl: urls.update,
					cancelUrl: urls.list,
					deleteConfirmationUrl: urls.deleteConfirmation,
					searchUsersUrl: urls.searchUsers
				})
			})]
		})
	});
}
export { RoleUserShow as default };

//# sourceMappingURL=show-UoNZpjD_.js.map