import { router } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-DUdck4l7.js";
import { n as AdminLayout, r as Icon, t as PageHeader } from "./PageHeader-j1BkaPNM.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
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
				],
				actions: /* @__PURE__ */ jsx(AppButton, {
					onClick: () => router.visit(urls.deleteConfirmation ?? urls.index),
					"aria-label": labels.delete,
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "trash",
						size: 17
					}),
					variant: "filled",
					color: "red",
					children: labels.delete
				})
			}), /* @__PURE__ */ jsx(CategoryForm, {
				item,
				labels,
				indexUrl: urls.index,
				actionUrl: urls.update
			})]
		})
	});
}
export { EventCategoryShow as default };

//# sourceMappingURL=show-BRX9AJp7.js.map