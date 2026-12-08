import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-COe7ENqU.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event-category/create.tsx
function EventCategoryCreate({ urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.createEventCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeEventCategoryCreateTitle"),
				description: t("pageHeader.templeEventCategoryCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.eventCategories"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createEventCategory") }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { EventCategoryCreate as default };

//# sourceMappingURL=create-B99IVF62.js.map