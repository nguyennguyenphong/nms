import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/show-CqRdcZkw.js
import { t as CategoryForm } from "./CategoryForm-BAoVr5jM.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
========
import { t as CategoryForm } from "./CategoryForm-COe7ENqU.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-Cu4sPXwj 2.js
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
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

<<<<<<<< HEAD:bootstrap/ssr/assets/show-CqRdcZkw.js
//# sourceMappingURL=show-CqRdcZkw.js.map
========
//# sourceMappingURL=show-Cu4sPXwj.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-Cu4sPXwj 2.js
