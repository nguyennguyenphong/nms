import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-KYk9C4-T.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-category/show 2.tsx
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

//# sourceMappingURL=show%202-Df6ocdrr.js.map