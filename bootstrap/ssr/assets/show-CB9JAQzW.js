import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-C9MUkmWW.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-gallery-category/show.tsx
function GalleryCategoryShow({ item, parentCategories, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showGalleryCategoryTitle", { name: item.gallery_category_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeGalleryCategoryTitle", { name: item.gallery_category_name }),
				description: t("pageHeader.templeGalleryCategoryDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.galleryCategories"),
						href: urls.index
					},
					{ label: item.gallery_category_name }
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
export { GalleryCategoryShow as default };

//# sourceMappingURL=show-CB9JAQzW.js.map