import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-C20NkHLa.js
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { t as AppActions } from "./AppActions-CDXGF8h1.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
========
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { t as AppActions } from "./AppActions-BBw0gmSR.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-gf3Hrzpy.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-CNohzjtk.js
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/delete.tsx
function TempleEventDelete({ item, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeEvent() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("layout.deleteEventTitle", { name: item.title }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.deleteEventTitle", { name: item.title }),
					description: t("pageHeader.deleteEventDescription"),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.templeEvent"),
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
					title: t("pageHeader.deleteEventTitle", { name: item.title }),
					children: t("pageHeader.deleteEventDescription", { name: item.title })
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
			message: t("overlay.modal.deleteMessage", { name: item.title }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeEvent
		})]
	});
}
export { TempleEventDelete as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/delete-C20NkHLa.js
//# sourceMappingURL=delete-C20NkHLa.js.map
========
//# sourceMappingURL=delete-CNohzjtk.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-CNohzjtk.js
