import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-BvA7ZLO6.js
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { t as AppActions } from "./AppActions-CDXGF8h1.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat-category/delete.tsx
function RetreatCategoryDelete({ item, retreats, urls }) {
========
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { t as AppActions } from "./AppActions-BBw0gmSR.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, i as Icon, s as SectionCard } from "./LanguageSwitcher-gf3Hrzpy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/donation-fund/delete.tsx
function DonationFundDelete({ item, donations, urls }) {
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-DhpclMgH.js
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeFund() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-BvA7ZLO6.js
		title: t("pageHeader.retreatCategoryDeleteTitle"),
========
		title: t("pageHeader.donationFundDeleteTitle", { name: item.fund_name }),
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-DhpclMgH.js
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-BvA7ZLO6.js
					title: t("pageHeader.retreatCategoryDeleteTitle"),
					description: t("pageHeader.retreatCategoryDeleteDescription", { name: item.retreat_category_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.retreatCategories"),
							href: urls.index
						},
						{ label: item.retreat_category_name }
========
					title: t("pageHeader.donationFundDeleteTitle", { name: item.fund_name }),
					description: t("pageHeader.donationFundDeleteDescription", { name: item.fund_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.donationFunds"),
							href: urls.index
						},
						{ label: item.fund_name }
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-DhpclMgH.js
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [/* @__PURE__ */ jsx(FeedbackAlert, {
						color: "red",
						icon: /* @__PURE__ */ jsx(Icon, {
							name: "alertTriangle",
							size: 18
						}),
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-BvA7ZLO6.js
						title: t("pageHeader.retreatCategoryDeleteTitle"),
						children: t("pageHeader.retreatCategoryDeleteDescription", { name: item.retreat_category_name })
					}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
						fw: 600,
						mb: "xs",
						children: [
							t("retreatCategory.deleteRetreats", { name: item.retreat_category_name }),
							" (",
							retreats.length,
							")"
						]
					}), retreats.length > 0 ? /* @__PURE__ */ jsx(List, {
						withPadding: true,
						children: retreats.map((retreat) => /* @__PURE__ */ jsx(List.Item, { children: retreat.title }, retreat.id))
					}) : /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("retreatCategory.deleteEmpty", { name: item.retreat_category_name })
========
						title: t("pageHeader.donationFundDeleteTitle", { name: item.fund_name }),
						children: t("pageHeader.donationFundDeleteDescription", { name: item.fund_name })
					}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(AppText, {
						variant: "label",
						mb: "xs",
						children: t("donationFund.deleteDonationsTitle", { name: item.fund_name })
					}), donations.length > 0 ? /* @__PURE__ */ jsx(List, {
						size: "sm",
						spacing: "xs",
						children: donations.map((donation) => /* @__PURE__ */ jsx(List.Item, { children: donation.title }, donation.id))
					}) : /* @__PURE__ */ jsx(AppText, {
						variant: "secondary",
						children: t("donationFund.deleteDonationsEmpty", { name: item.fund_name })
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-DhpclMgH.js
					})] })]
				}) }),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: urls.index,
						label: t("actions.cancel")
					},
					save: false,
					delete: {
						show: true,
						label: t("actions.delete"),
						loading: form.processing,
						variant: "filled",
						onClick: () => setConfirmOpened(true)
					}
				})
			]
		}), /* @__PURE__ */ jsx(ConfirmDialog, {
			opened: confirmOpened,
			title: t("overlay.modal.deleteTitle"),
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-BvA7ZLO6.js
			message: t("overlay.modal.deleteMessage", { name: item.retreat_category_name }),
========
			message: t("overlay.modal.deleteMessage", { name: item.fund_name }),
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-DhpclMgH.js
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeFund
		})]
	});
}
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-BvA7ZLO6.js
export { RetreatCategoryDelete as default };

//# sourceMappingURL=delete-BvA7ZLO6.js.map
========
export { DonationFundDelete as default };

//# sourceMappingURL=delete-DhpclMgH.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-DhpclMgH.js
