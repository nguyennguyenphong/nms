import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-BKdxBaCt.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-news-category/create.tsx
function NewsCategoryCreate({ urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.createNewsCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNewsCategoryCreateTitle"),
				description: t("pageHeader.templeNewsCategoryCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.newsCategories"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createNewsCategory") }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { NewsCategoryCreate as default };

//# sourceMappingURL=create-CWs-5a3B.js.map