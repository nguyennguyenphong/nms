import { Stack } from "@mantine/core";
import { t as FundForm } from "./FundForm-BsFnArOB.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/donation-fund/show.tsx
function DonationFundShow({ item, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showDonationFundTitle", { name: item.fund_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.donationFundTitle", { name: item.fund_name }),
				description: t("pageHeader.donationFundDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.donationFunds"),
						href: urls.index
					},
					{ label: item.fund_name }
				]
			}), /* @__PURE__ */ jsx(FundForm, {
				item,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { DonationFundShow as default };

//# sourceMappingURL=show-BFCUvj4_.js.map