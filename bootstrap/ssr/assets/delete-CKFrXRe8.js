import { useForm } from "@inertiajs/react";
import { List, Stack, Text } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-template/delete.tsx
function TempleNotificationTemplateDelete({ item, campaignCount, campaigns, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeTemplate() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("layout.sidebar.deleteNotificationTemplateTitle", { name: item.name }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationTemplateDeleteTitle"),
					description: t("pageHeader.templeNotificationTemplateDeleteDescription", { name: item.name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.templeNotificationTemplate"),
							href: urls.index
						},
						{ label: item.name }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
					gap: "sm",
					children: [/* @__PURE__ */ jsx(FeedbackAlert, {
						color: "red",
						icon: /* @__PURE__ */ jsx(Icon, {
							name: "alertTriangle",
							size: 18
						}),
						title: t("pageHeader.templeNotificationTemplateDeleteTitle"),
						children: t("pageHeader.templeNotificationTemplateDeleteDescription", { name: item.name })
					}), campaignCount > 0 ? /* @__PURE__ */ jsxs(Stack, {
						gap: "xs",
						children: [/* @__PURE__ */ jsx(Text, {
							size: "sm",
							fw: 500,
							children: t("templeNotificationTemplate.deleteRelatedCampaigns", {
								count: campaignCount,
								name: item.name
							})
						}), /* @__PURE__ */ jsx(List, {
							size: "sm",
							withPadding: true,
							children: campaigns.map((campaign) => /* @__PURE__ */ jsx(List.Item, { children: campaign.title }, campaign.id))
						})]
					}) : /* @__PURE__ */ jsx(Text, {
						size: "sm",
						c: "dimmed",
						children: t("templeNotificationTemplate.deleteNoRelatedCampaigns", { name: item.name })
					})]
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
			message: t("overlay.modal.deleteMessage", { name: item.name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeTemplate
		})]
	});
}
export { TempleNotificationTemplateDelete as default };

//# sourceMappingURL=delete-CKFrXRe8.js.map