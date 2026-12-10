import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-OXBCNada.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat-category/show.tsx
function RetreatCategoryShow({ item, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showRetreatCategoryTitle", { name: item.retreat_category_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.retreatCategoryTitle"),
				description: t("pageHeader.retreatCategoryDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.retreatCategories"),
						href: urls.index
					},
					{ label: item.retreat_category_name }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				item,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { RetreatCategoryShow as default };

//# sourceMappingURL=show-D0B7mFk1.js.map