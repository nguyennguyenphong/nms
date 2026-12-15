import { Stack } from "@mantine/core";
import { t as EmailSubscriberForm } from "./EmailSubscriberForm-zd0vCe-O.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/email-subscriber/create.tsx
function EmailSubscriberCreate({ users, buddhists, subscriptionTypes, subscriptionFrequencies, statuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.emailSubscriberCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.emailSubscriberCreateTitle"),
				description: t("pageHeader.emailSubscriberCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.emailSubscribers"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createEmailSubscriber") }
				]
			}), /* @__PURE__ */ jsx(EmailSubscriberForm, {
				users,
				buddhists,
				subscriptionTypes,
				subscriptionFrequencies,
				statuses,
				actionUrl: urls.store,
				cancelUrl: urls.index,
				searchUsersUrl: urls.searchUsers,
				searchBuddhistsUrl: urls.searchBuddhists
			})]
		})
	});
}
export { EmailSubscriberCreate as default };

//# sourceMappingURL=create-92NwD_uF.js.map