import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/create-BtaEMcsN.js
import { t as CategoryForm } from "./CategoryForm-BAoVr5jM.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
========
import { t as CategoryForm } from "./CategoryForm-COe7ENqU.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/create-B99IVF62 2.js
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

<<<<<<<< HEAD:bootstrap/ssr/assets/create-BtaEMcsN.js
//# sourceMappingURL=create-BtaEMcsN.js.map
========
//# sourceMappingURL=create-B99IVF62.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/create-B99IVF62 2.js
