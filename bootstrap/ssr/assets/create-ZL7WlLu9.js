import { Stack } from "@mantine/core";
import { r as CategoryForm } from "./components-B6i5GRoi.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-scripture-category/create.tsx
function TempleScriptureCategoryCreate({ parentCategories, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.createScriptureCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeScriptureCategoryCreateTitle"),
				description: t("pageHeader.templeScriptureCategoryCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeScriptureCategories"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createTempleScriptureCategory") }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				parentCategories,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleScriptureCategoryCreate as default };

//# sourceMappingURL=create-ZL7WlLu9.js.map