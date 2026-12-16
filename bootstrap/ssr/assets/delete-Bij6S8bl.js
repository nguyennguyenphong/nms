import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/user/delete.tsx
function UserDelete({ item, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function handleDelete() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.userDeleteTitle"),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.userDeleteTitle"),
					description: t("pageHeader.userDeleteDescription", { name: item.username }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.users"),
							href: urls.index
						},
						{
							label: item.username,
							href: urls.detail
						},
						{ label: t("actions.delete") }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					title: item.username,
					description: item.email,
					children: /* @__PURE__ */ jsx(FeedbackAlert, {
						color: "red",
						icon: /* @__PURE__ */ jsx(Icon, {
							name: "alertTriangle",
							size: 18
						}),
						title: t("pageHeader.userDeleteTitle"),
						children: t("pageHeader.userDeleteDescription", { name: item.username })
					})
				}),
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
			message: t("overlay.modal.deleteMessage", { name: item.username }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: handleDelete
		})]
	});
}
export { UserDelete as default };

//# sourceMappingURL=delete-Bij6S8bl.js.map