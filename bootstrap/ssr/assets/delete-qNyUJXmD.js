import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/donation-fund/delete.tsx
function DonationFundDelete({ item, donations, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeFund() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.donationFundDeleteTitle", { name: item.fund_name }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.donationFundDeleteTitle", { name: item.fund_name }),
					description: t("pageHeader.donationFundDeleteDescription", { name: item.fund_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.donationFunds"),
							href: urls.index
						},
						{ label: item.fund_name }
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
			message: t("overlay.modal.deleteMessage", { name: item.fund_name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeFund
		})]
	});
}
export { DonationFundDelete as default };

//# sourceMappingURL=delete-qNyUJXmD.js.map