import { Stack } from "@mantine/core";
import { t as FundForm } from "./FundForm-7w0NG-AY.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/donation-fund/create.tsx
function DonationFundCreate({ urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.donationFundsCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.donationFundCreateTitle"),
				description: t("pageHeader.donationFundCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.donationFunds"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createDonationFund") }
				]
			}), /* @__PURE__ */ jsx(FundForm, {
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { DonationFundCreate as default };

//# sourceMappingURL=create-bjzVgjrd.js.map