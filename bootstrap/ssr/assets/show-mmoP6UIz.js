import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-R1G5AwZZ.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-TL90jl2X.js";
import { n as useTranslation } from "../ssr.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event-category/show.tsx
function EventCategoryShow({ item, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showEventCategoryTitle", { name: item.event_category_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeEventCategoryTitle", { name: item.event_category_name }),
				description: t("pageHeader.templeEventCategoryDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.eventCategories"),
						href: urls.index
					},
					{ label: item.event_category_name }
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
export { EventCategoryShow as default };

//# sourceMappingURL=show-mmoP6UIz.js.map