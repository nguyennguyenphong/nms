import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-log/delete.tsx
function TempleNotificationLogDelete({ item, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	const displayName = item.recipient_email || item.recipient_phone || `#${item.id}`;
	function removeLog() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("layout.sidebar.deleteNotificationLogTitle", { name: displayName }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationLogDeleteTitle"),
					description: t("pageHeader.templeNotificationLogDeleteDescription", { name: displayName }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.templeNotificationLog"),
							href: urls.index
						},
						{ label: displayName }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "red",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "alertTriangle",
						size: 18
					}),
					title: t("pageHeader.templeNotificationLogDeleteTitle"),
					children: t("pageHeader.templeNotificationLogDeleteDescription", { name: displayName })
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
			message: t("overlay.modal.deleteMessage", { name: displayName }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeLog
		})]
	});
}
export { TempleNotificationLogDelete as default };

//# sourceMappingURL=delete-CBjfnqgz.js.map