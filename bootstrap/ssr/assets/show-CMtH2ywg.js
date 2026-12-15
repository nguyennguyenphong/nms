import { Stack } from "@mantine/core";
import { t as MonasticForm } from "./MonasticForm-kwvd3veH.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CHkSn0n5.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/monastic/show.tsx
function MonasticShow({ item, users, genders, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: item.dharma_name,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.monasticDetailTitle"),
				description: t("pageHeader.monasticDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.monastics"),
						href: urls.index
					},
					{ label: item.dharma_name }
				]
			}), /* @__PURE__ */ jsx(MonasticForm, {
				item,
				users,
				genders,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation,
				searchUsersUrl: urls.searchUsers
			})]
		})
	});
}
export { MonasticShow as default };

//# sourceMappingURL=show-CMtH2ywg.js.map