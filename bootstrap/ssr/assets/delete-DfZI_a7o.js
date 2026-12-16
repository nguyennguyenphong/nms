import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-news/delete.tsx
function TempleNewsDelete({ item, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeNews() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: item.title,
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.deleteNewsTitle"),
					description: t("pageHeader.deleteNewsDescription", { name: item.title }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.templeNews"),
							href: urls.index
						},
						{ label: item.title }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
					gap: "sm",
					children: [
						/* @__PURE__ */ jsx(FeedbackAlert, {
							color: "red",
							icon: /* @__PURE__ */ jsx(Icon, {
								name: "alertTriangle",
								size: 18
							}),
							title: t("pageHeader.deleteNewsTitle"),
							children: t("pageHeader.deleteNewsDescription", { name: item.title })
						}),
						/* @__PURE__ */ jsxs(AppText, {
							size: "sm",
							c: "dimmed",
							children: [
								t("templeNews.newsTitle"),
								": ",
								/* @__PURE__ */ jsx("strong", { children: item.title })
							]
						}),
						item.category_name && /* @__PURE__ */ jsxs(AppText, {
							size: "sm",
							c: "dimmed",
							children: [
								t("templeNews.newsCategory"),
								": ",
								item.category_name
							]
						})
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
			message: t("overlay.modal.deleteMessage", { name: item.title }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeNews
		})]
	});
}
export { TempleNewsDelete as default };

//# sourceMappingURL=delete-DfZI_a7o.js.map