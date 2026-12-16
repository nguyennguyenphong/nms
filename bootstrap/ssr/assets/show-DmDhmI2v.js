import { Stack } from "@mantine/core";
import { t as EmailSubscriberForm } from "./EmailSubscriberForm-DVwfZ0Bl.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/email-subscriber/show.tsx
function EmailSubscriberShow({ item, users, buddhists, subscriptionTypes, subscriptionFrequencies, statuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.emailSubscriberDetailTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.emailSubscriberDetailTitle"),
				description: t("pageHeader.emailSubscriberDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.emailSubscribers"),
						href: urls.index
					},
					{ label: item.email }
				]
			}), /* @__PURE__ */ jsx(EmailSubscriberForm, {
				item,
				users,
				buddhists,
				subscriptionTypes,
				subscriptionFrequencies,
				statuses,
				actionUrl: urls.update,
				cancelUrl: urls.index,
				previewDigestUrl: urls.previewDigest,
				sendDigestUrl: urls.sendDigest,
				deleteConfirmationUrl: urls.deleteConfirmation,
				searchUsersUrl: urls.searchUsers,
				searchBuddhistsUrl: urls.searchBuddhists
			})]
		})
	});
}
export { EmailSubscriberShow as default };

//# sourceMappingURL=show-DmDhmI2v.js.map