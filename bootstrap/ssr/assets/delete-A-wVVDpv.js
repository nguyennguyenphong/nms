import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-gallery/delete.tsx
function TempleGalleryDelete({ item, itemsCount, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeGallery() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.templeGalleryDeleteTitle", { name: item.title }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeGalleryDeleteTitle", { name: item.title }),
					description: t("pageHeader.templeGalleryDeleteDescription", { name: item.title }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.templeGallery"),
							href: urls.index
						},
						{ label: item.title }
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
						title: t("pageHeader.templeGalleryDeleteTitle", { name: item.title }),
						children: t("pageHeader.templeGalleryDeleteDescription", { name: item.title })
					}), itemsCount > 0 ? /* @__PURE__ */ jsx(AppText, {
						fw: 600,
						children: t("templeGallery.galleryItemsSummary", {
							name: item.title,
							count: itemsCount
						})
					}) : /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("templeGallery.galleryDeleteEmpty", { name: item.title })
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
			message: t("overlay.modal.deleteMessage"),
			confirmLabel: t("actions.confirm"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onConfirm: removeGallery,
			onClose: () => setConfirmOpened(false)
		})]
	});
}
export { TempleGalleryDelete as default };

//# sourceMappingURL=delete-A-wVVDpv.js.map