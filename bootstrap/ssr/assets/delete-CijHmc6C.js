import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/role-user/delete.tsx
function RoleUserDelete({ item, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	const displayLabel = `${item.user_name ?? item.user_id} - ${item.role_name ?? item.role_id}`;
	function handleDelete() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.roleUserDeleteTitle"),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.roleUserDeleteTitle"),
					description: t("pageHeader.roleUserDeleteDescription", { name: displayLabel }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.roleUsers"),
							href: urls.list
						},
						{
							label: displayLabel,
							href: urls.show
						},
						{ label: t("actions.delete") }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					title: item.user_name || String(item.user_id),
					description: item.role_name || String(item.role_id),
					children: /* @__PURE__ */ jsx(FeedbackAlert, {
						color: "red",
						icon: /* @__PURE__ */ jsx(Icon, {
							name: "alertTriangle",
							size: 18
						}),
						title: t("pageHeader.roleUserDeleteTitle"),
						children: t("pageHeader.roleUserDeleteDescription", { name: displayLabel })
					})
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: urls.list,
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
			message: t("overlay.modal.deleteMessage", { name: displayLabel }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: handleDelete
		})]
	});
}
export { RoleUserDelete as default };

//# sourceMappingURL=delete-CijHmc6C.js.map