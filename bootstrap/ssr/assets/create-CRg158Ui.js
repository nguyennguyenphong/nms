import { Stack } from "@mantine/core";
import { t as MonasticForm } from "./MonasticForm-bfPIzswL.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/monastic/create.tsx
function MonasticCreate({ users, genders, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.monasticCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.monasticCreateTitle"),
				description: t("pageHeader.monasticCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.monastics"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createMonastic") }
				]
			}), /* @__PURE__ */ jsx(MonasticForm, {
				item: null,
				users,
				genders,
				indexUrl: urls.index,
				actionUrl: urls.store,
				searchUsersUrl: urls.searchUsers
			})]
		})
	});
}
export { MonasticCreate as default };

//# sourceMappingURL=create-CRg158Ui.js.map