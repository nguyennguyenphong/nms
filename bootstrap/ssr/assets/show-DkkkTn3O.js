import { Stack } from "@mantine/core";
import { t as UserForm } from "./UserForm-DvDz7JnP.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/user/show.tsx
function UserShow({ item, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.userDetailTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.userDetailTitle"),
				description: t("pageHeader.userDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.users"),
						href: urls.index
					},
					{ label: item.username }
				]
			}), /* @__PURE__ */ jsx(UserForm, {
				item,
				actionUrl: urls.update,
				cancelUrl: urls.index,
				lockUrl: urls.lock,
				resetPasswordUrl: urls.resetPassword,
				deleteConfirmationUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { UserShow as default };

//# sourceMappingURL=show-DkkkTn3O.js.map