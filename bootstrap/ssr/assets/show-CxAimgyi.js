import { Stack } from "@mantine/core";
import { r as CategoryForm } from "./components-BKYss-GM.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-scripture-category/show.tsx
function TempleScriptureCategoryShow({ item, parentCategories, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showScriptureCategoryTitle", { name: item.scripture_category_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeScriptureCategoryTitle", { name: item.scripture_category_name }),
				description: t("pageHeader.templeScriptureCategoryDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeScriptureCategories"),
						href: urls.index
					},
					{ label: item.scripture_category_name }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				item,
				parentCategories,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { TempleScriptureCategoryShow as default };

//# sourceMappingURL=show-CxAimgyi.js.map