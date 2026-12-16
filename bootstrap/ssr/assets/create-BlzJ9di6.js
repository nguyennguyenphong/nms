import { Stack } from "@mantine/core";
import { t as UserForm } from "./UserForm-BWRtloQV.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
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

//# sourceMappingURL=create-BlzJ9di6.js.map