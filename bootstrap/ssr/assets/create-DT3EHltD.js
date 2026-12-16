import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/role-user/create.tsx
var RoleUserForm = lazy(() => import("./RoleUserForm-D0xFe-ym.js"));
function RoleUserCreate({ users, roles, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.roleUserCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.roleUserCreateTitle"),
				description: t("pageHeader.roleUserCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.roleUsers"),
						href: urls.list
					},
					{ label: t("actions.create") }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(RoleUserForm, {
					users,
					roles,
					actionUrl: urls.store,
					cancelUrl: urls.list,
					searchUsersUrl: urls.searchUsers
				})
			})]
		})
	});
}
export { RoleUserCreate as default };

//# sourceMappingURL=create-DT3EHltD.js.map