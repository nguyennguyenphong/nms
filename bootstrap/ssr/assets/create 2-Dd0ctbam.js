import { Stack } from "@mantine/core";
import { t as CategoryForm } from "./CategoryForm-KYk9C4-T.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-category/create 2.tsx
function NotificationCategoryCreate({ parentCategories, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.templeNotificationCategoryCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNotificationCategoryCreateTitle"),
				description: t("pageHeader.templeNotificationCategoryCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.notificationCategories"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createNotificationCategory") }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				parentCategories,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { NotificationCategoryCreate as default };

//# sourceMappingURL=create%202-Dd0ctbam.js.map