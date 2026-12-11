import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-iIItv_L1.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-news-category/show.tsx
function NewsCategoryShow({ item, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showNewsCategoryTitle", { name: item.news_category_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNewsCategoryTitle", { name: item.news_category_name }),
				description: t("pageHeader.templeNewsCategoryDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.newsCategories"),
						href: urls.index
					},
					{ label: item.news_category_name }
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
export { NewsCategoryShow as default };

//# sourceMappingURL=show-BSWW7r3j.js.map