import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-B0SBfnuQ.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat-category/create.tsx
function RetreatCategoryCreate({ urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("retreatCategory.createTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("retreatCategory.createTitle"),
				description: t("retreatCategory.createDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("layout.sidebar.retreatsCategories"),
						href: urls.index
					},
					{ label: t("retreatCategory.createTitle") }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { RetreatCategoryCreate as default };

//# sourceMappingURL=create-BdE2pvzC.js.map