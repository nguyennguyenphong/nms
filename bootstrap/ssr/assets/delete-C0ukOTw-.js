import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-C0ukOTw-.js
========
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { t as AppActions } from "./AppActions-DlYTWFki.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/delete-YBIIXu3j.js
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { t as AppActions } from "./AppActions-Dzs6CFeI.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice/delete.tsx
function DharmaVoiceDelete({ item, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeVoice() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.dharmaVoiceTitle", { name: item.title }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.dharmaVoiceDeleteTitle", { name: item.title }),
					description: t("pageHeader.dharmaVoiceDeleteDescription", { name: item.title }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.dharmaVoice"),
							href: urls.index
						},
						{ label: item.title }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "red",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "alertTriangle",
						size: 18
					}),
					title: t("pageHeader.dharmaVoiceDeleteTitle", { name: item.title }),
					children: t("pageHeader.dharmaVoiceDeleteDescription", { name: item.title })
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
			onConfirm: removeVoice
		})]
	});
}
export { DharmaVoiceDelete as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/delete-C0ukOTw-.js
//# sourceMappingURL=delete-C0ukOTw-.js.map
========
//# sourceMappingURL=delete-YBIIXu3j.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/delete-YBIIXu3j.js
