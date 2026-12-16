import { Stack } from "@mantine/core";
import { t as DonationForm } from "./DonationForm-pBBUQfoW.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/donation/show.tsx
function DonationShow({ item, templeInfo, pdfAssets, funds, buddhists, events, charityActivities, statuses, paymentMethods, urls }) {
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
				]
			}), /* @__PURE__ */ jsx(DonationForm, {
				item,
				templeInfo,
				pdfAssets,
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

//# sourceMappingURL=show-Dz5VJl9x.js.map