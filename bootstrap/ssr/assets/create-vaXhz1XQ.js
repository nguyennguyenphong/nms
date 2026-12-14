import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-BHRZvpCC.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-gallery-category/create.tsx
function GalleryCategoryCreate({ parentCategories, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.createGalleryCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeGalleryCategoryCreateTitle"),
				description: t("pageHeader.templeGalleryCategoryCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.galleryCategories"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createGalleryCategory") }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				parentCategories,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { GalleryCategoryCreate as default };

//# sourceMappingURL=create-vaXhz1XQ.js.map