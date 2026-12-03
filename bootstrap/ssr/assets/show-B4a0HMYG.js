import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-DbsUeon8.js";
import { r as AdminLayout, t as PageHeader } from "./PageHeader-C42z8w7A.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event-category/show.tsx
function EventCategoryShow({ item, urls, labels }) {
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: labels.edit_title,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: labels.edit_title,
				description: labels.form_description,
				breadcrumbs: [
					{ label: labels.admin_area },
					{
						label: labels.title,
						href: urls.index
					},
					{ label: item.event_category_name }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				item,
				labels,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { EventCategoryShow as default };

//# sourceMappingURL=show-B4a0HMYG.js.map