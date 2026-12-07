import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { t as AppActions } from "./AppActions-CC8_CkCM.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, i as Icon, s as SectionCard } from "./LanguageSwitcher-CBPFjzMr.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat/delete.tsx
function RetreatDelete({ item, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeRetreat() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("retreat.deleteTitle"),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("retreat.deleteTitle"),
					description: t("retreat.deleteDescription", { name: item.retreat_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("layout.sidebar.retreatsList"),
							href: urls.index
						},
						{ label: item.retreat_name }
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
						title: t("retreat.deleteTitle"),
						children: t("retreat.deleteDescription", { name: item.retreat_name })
					}), /* @__PURE__ */ jsxs(AppText, {
						size: "sm",
						c: "dimmed",
						children: [
							t("retreat.retreatName"),
							": ",
							/* @__PURE__ */ jsx("strong", { children: item.retreat_name })
						]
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
					},
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		}), /* @__PURE__ */ jsx(ConfirmDialog, {
			opened: confirmOpened,
			title: t("overlay.modal.deleteTitle"),
			message: t("overlay.modal.deleteMessage", { name: item.retreat_name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeRetreat
		})]
	});
}
export { RetreatDelete as default };

//# sourceMappingURL=delete-CW45q4xE.js.map