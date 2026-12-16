import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/permission/show.tsx
var PermissionForm = lazy(() => import("./PermissionForm-Sw4aDwPG.js"));
function PermissionShow({ item, resources, actions, existingActionsByResource, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: item.permission_name,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.permissionDetailTitle"),
				description: t("pageHeader.permissionDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.permissions"),
						href: urls.list
					},
					{ label: item.permission_name }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(PermissionForm, {
					item,
					resources,
					actions,
					existingActionsByResource,
					actionUrl: urls.update,
					cancelUrl: urls.list,
					deleteConfirmationUrl: urls.deleteConfirmation
				})
			})]
		})
	});
}
export { PermissionShow as default };

//# sourceMappingURL=show-CU_z6Nld.js.map