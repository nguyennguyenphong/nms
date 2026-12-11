import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-DRFUfsvR.js
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { t as AppActions } from "./AppActions-CDXGF8h1.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
========
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { t as AppActions } from "./AppActions-BBw0gmSR.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, i as Icon, s as SectionCard } from "./LanguageSwitcher-gf3Hrzpy.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-BF3TbmsE.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice-category/delete.tsx
function DharmaVoiceCategoryDelete({ item, voices, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeCategory() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.dharmaVoiceCategoryTitle", { name: item.dharma_category_name }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.dharmaVoiceCategoryDeleteTitle", { name: item.dharma_category_name }),
					description: t("pageHeader.dharmaVoiceCategoryDeleteDescription", { name: item.dharma_category_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.dharmaVoiceCategories"),
							href: urls.index
						},
						{ label: item.dharma_category_name }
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
						title: t("pageHeader.dharmaVoiceCategoryDeleteTitle", { name: item.dharma_category_name }),
						children: t("pageHeader.dharmaVoiceCategoryDeleteDescription", { name: item.dharma_category_name })
					}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
						fw: 600,
						mb: "xs",
						children: [
							t("dharmaVoiceCategory.dharmaVoiceCategoryDeleteVoices", { name: item.dharma_category_name }),
							" ",
							"(",
							voices.length,
							")"
						]
					}), voices.length > 0 ? /* @__PURE__ */ jsx(List, {
						withPadding: true,
						children: voices.map((voice) => /* @__PURE__ */ jsx(List.Item, { children: voice.title }, voice.id))
					}) : /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("dharmaVoiceCategory.dharmaVoiceCategoryDeleteEmpty", { name: item.dharma_category_name })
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
					},
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		}), /* @__PURE__ */ jsx(ConfirmDialog, {
			opened: confirmOpened,
			title: t("overlay.modal.deleteTitle"),
			message: t("overlay.modal.deleteMessage", { name: item.dharma_category_name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeCategory
		})]
	});
}
export { DharmaVoiceCategoryDelete as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/delete-DRFUfsvR.js
//# sourceMappingURL=delete-DRFUfsvR.js.map
========
//# sourceMappingURL=delete-BF3TbmsE.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-BF3TbmsE.js
