import { Stack } from "@mantine/core";
import { t as TempleNotificationCampaignForm } from "./TempleNotificationCampaignForm-D-6DB190.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-campaign/create.tsx
function TempleNotificationCampaignCreate({ categories, templates, statuses, channels, targetTypes, scheduleTypes, subscriptionTypes, subscriptionFrequencies, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.notificationsCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNotificationCampaignCreateTitle"),
				description: t("pageHeader.templeNotificationCampaignCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeNotificationCampaign"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createTempleNotificationCampaign") }
				]
			}), /* @__PURE__ */ jsx(TempleNotificationCampaignForm, {
				categories,
				templates,
				statuses,
				channels,
				targetTypes,
				scheduleTypes,
				subscriptionTypes,
				subscriptionFrequencies,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleNotificationCampaignCreate as default };

//# sourceMappingURL=create-cdteytHZ.js.map