import { Stack } from "@mantine/core";
import { t as BuddhistForm } from "./BuddhistForm-DMjdcp9j.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/buddhist/create 2.tsx
function BuddhistCreate({ users, genders, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.buddhistCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.buddhistCreateTitle"),
				description: t("pageHeader.buddhistCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.buddhists"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createBuddhist") }
				]
			}), /* @__PURE__ */ jsx(BuddhistForm, {
				users,
				genders,
				actionUrl: urls.store,
				cancelUrl: urls.index,
				searchUsersUrl: urls.searchUsers
			})]
		})
	});
}
export { BuddhistCreate as default };

//# sourceMappingURL=create%202-CfS1G5Dp.js.map