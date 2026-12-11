import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/create-Cw3jfmCE.js
import { t as CategoryForm } from "./CategoryForm-CVHa5uGT.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
========
import { t as CategoryForm } from "./CategoryForm-vagsdj6L.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/create-CiO5WOA2.js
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

<<<<<<<< HEAD:bootstrap/ssr/assets/create-Cw3jfmCE.js
//# sourceMappingURL=create-Cw3jfmCE.js.map
========
//# sourceMappingURL=create-CiO5WOA2.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/create-CiO5WOA2.js
