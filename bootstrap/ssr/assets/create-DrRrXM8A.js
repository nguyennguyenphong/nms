import { router } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-DUdck4l7.js";
import { n as AdminLayout, r as Icon, t as PageHeader } from "./PageHeader-j1BkaPNM.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event-category/create.tsx
function EventCategoryCreate({ urls, labels }) {
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: labels.create_title,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: labels.create_title,
				description: labels.form_description,
				breadcrumbs: [
					{ label: labels.admin_area },
					{
						label: labels.title,
						href: urls.index
					},
					{ label: labels.create_title }
				],
				actions: /* @__PURE__ */ jsx(AppButton, {
					onClick: () => router.visit(urls.create ?? urls.index),
					"aria-label": labels.create,
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "arrowLeft",
						size: 17
					}),
					children: labels.back_to_list
				})
			}), /* @__PURE__ */ jsx(CategoryForm, {
				labels,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { EventCategoryCreate as default };

//# sourceMappingURL=create-DrRrXM8A.js.map