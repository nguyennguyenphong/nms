import { Stack } from "@mantine/core";
import { t as TempleGalleryForm } from "./TempleGalleryForm-Cg4Id86o.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-gallery/create.tsx
function TempleGalleryCreate({ categories, publicationStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.templeGalleryCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeGalleryCreateTitle"),
				description: t("pageHeader.templeGalleryCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeGallery"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createTempleGallery") }
				]
			}), /* @__PURE__ */ jsx(TempleGalleryForm, {
				categories,
				publicationStatuses,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleGalleryCreate as default };

//# sourceMappingURL=create-BTmjlACR.js.map