import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { t as AppActions } from "./AppActions-Dzs6CFeI.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-category/delete 2.tsx
function NotificationCategoryDelete({ item, children, campaigns, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeCategory() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.templeNotificationCategoryDeleteTitle", { name: item.notification_category_name }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationCategoryDeleteTitle", { name: item.notification_category_name }),
					description: t("pageHeader.templeNotificationCategoryDeleteDescription", { name: item.notification_category_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.notificationCategories"),
							href: urls.index
						},
						{ label: item.notification_category_name }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [
						/* @__PURE__ */ jsx(FeedbackAlert, {
							color: "red",
							icon: /* @__PURE__ */ jsx(Icon, {
								name: "alertTriangle",
								size: 18
							}),
							title: t("pageHeader.templeNotificationCategoryDeleteTitle", { name: item.notification_category_name }),
							children: t("pageHeader.templeNotificationCategoryDeleteDescription", { name: item.notification_category_name })
						}),
						children.length > 0 && /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
							fw: 600,
							mb: "xs",
							children: [
								t("templeNotificationCategory.templeNotificationCategoryDeleteChildren", { name: item.notification_category_name }),
								" ",
								"(",
								children.length,
								")"
							]
						}), /* @__PURE__ */ jsx(List, {
							withPadding: true,
							children: children.map((child) => /* @__PURE__ */ jsx(List.Item, { children: child.title }, child.id))
						})] }),
						/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
							fw: 600,
							mb: "xs",
							children: [
								t("templeNotificationCategory.templeNotificationCategoryDeleteCampaigns", { name: item.notification_category_name }),
								" ",
								"(",
								campaigns.length,
								")"
							]
						}), campaigns.length > 0 ? /* @__PURE__ */ jsx(List, {
							withPadding: true,
							children: campaigns.map((campaign) => /* @__PURE__ */ jsx(List.Item, { children: campaign.title }, campaign.id))
						}) : /* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("templeNotificationCategory.templeNotificationCategoryDeleteEmpty", { name: item.notification_category_name })
						})] })
					]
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
					},
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		}), /* @__PURE__ */ jsx(ConfirmDialog, {
			opened: confirmOpened,
			title: t("overlay.modal.deleteTitle"),
			message: t("overlay.modal.deleteMessage"),
			confirmLabel: t("actions.confirm"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onConfirm: removeCategory,
			onClose: () => setConfirmOpened(false)
		})]
	});
}
export { NotificationCategoryDelete as default };

//# sourceMappingURL=delete%202-CWavFTSg.js.map