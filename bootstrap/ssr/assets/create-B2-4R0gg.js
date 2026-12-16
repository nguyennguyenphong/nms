import { Stack } from "@mantine/core";
import { t as UserForm } from "./UserForm--DiSpx4b.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/user/create.tsx
function UserCreate({ urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.userCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.userCreateTitle"),
				description: t("pageHeader.userCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.users"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createUser") }
				]
			}), /* @__PURE__ */ jsx(UserForm, {
				actionUrl: urls.store,
				cancelUrl: urls.index
			})]
		})
	});
}
export { UserCreate as default };

//# sourceMappingURL=create-B2-4R0gg.js.map