import { Stack } from "@mantine/core";
import { t as DonationForm } from "./DonationForm-BdX0SdxA.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { i as Icon } from "./LanguageSwitcher-CBPFjzMr.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/donation/show.tsx
function DonationShow({ item, funds, buddhists, events, charityActivities, statuses, paymentMethods, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showDonationTitle", { name: item.donor_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.donationTitle", { name: item.donor_name }),
				description: t("pageHeader.donationDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.donations"),
						href: urls.index
					},
					{ label: item.donor_name }
				],
				actions: urls.exportPdf ? /* @__PURE__ */ jsx(AppButton, {
					component: "a",
					href: urls.exportPdf,
					target: "_blank",
					rel: "noopener noreferrer",
					variant: "default",
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "fileText",
						size: 17
					}),
					children: t("donation.exportPdf")
				}) : void 0
			}), /* @__PURE__ */ jsx(DonationForm, {
				item,
				funds,
				buddhists,
				events,
				charityActivities,
				statuses,
				paymentMethods,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation,
				exportPdfUrl: urls.exportPdf
			})]
		})
	});
}
export { DonationShow as default };

//# sourceMappingURL=show-C6MqLo2H.js.map