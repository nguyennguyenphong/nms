import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-dl0gNtWn.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-1mHYHsIp.js";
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
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				labels,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { EventCategoryCreate as default };

//# sourceMappingURL=create-CQTewRKA.js.map