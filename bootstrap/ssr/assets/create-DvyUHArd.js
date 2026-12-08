import { Stack } from "@mantine/core";
import { t as DonationForm } from "./DonationForm-IinXPTXE.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/donation/create.tsx
function DonationCreate({ funds, buddhists, events, charityActivities, statuses, paymentMethods, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.donationsCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.donationCreateTitle"),
				description: t("pageHeader.donationCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.donations"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createDonation") }
				]
			}), /* @__PURE__ */ jsx(DonationForm, {
				funds,
				buddhists,
				events,
				charityActivities,
				statuses,
				paymentMethods,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { DonationCreate as default };

//# sourceMappingURL=create-DvyUHArd.js.map