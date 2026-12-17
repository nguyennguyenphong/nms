import { Stack } from "@mantine/core";
import { t as TempleNotificationCampaignForm } from "./TempleNotificationCampaignForm-CcZUZQkI.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-campaign/show.tsx
function TempleNotificationCampaignShow({ item, categories, templates, statuses, channels, targetTypes, scheduleTypes, subscriptionTypes, subscriptionFrequencies, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showNotificationCampaignTitle", { name: item.title }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNotificationCampaignTitle"),
				description: t("pageHeader.templeNotificationCampaignDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeNotificationCampaign"),
						href: urls.index
					},
					{ label: item.title }
				]
			}), /* @__PURE__ */ jsx(TempleNotificationCampaignForm, {
				item,
				categories,
				templates,
				statuses,
				channels,
				targetTypes,
				scheduleTypes,
				subscriptionTypes,
				subscriptionFrequencies,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { TempleNotificationCampaignShow as default };

//# sourceMappingURL=show-BsCOuJPi.js.map