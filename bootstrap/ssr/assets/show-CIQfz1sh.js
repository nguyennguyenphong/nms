import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/show-CFLEaV8p.js
import { t as CategoryForm } from "./CategoryForm-D0aGhO2z.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
========
import { r as CategoryForm } from "./components-BUDslnfp.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-CIQfz1sh.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-category/show.tsx
function NotificationCategoryShow({ item, parentCategories, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: item.notification_category_name,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: item.notification_category_name,
				description: t("pageHeader.templeNotificationCategoryDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.notificationCategories"),
						href: urls.index
					},
					{ label: item.notification_category_name }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				item,
				parentCategories,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { NotificationCategoryShow as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/show-CFLEaV8p.js
//# sourceMappingURL=show-CFLEaV8p.js.map
========
//# sourceMappingURL=show-CIQfz1sh.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-CIQfz1sh.js
