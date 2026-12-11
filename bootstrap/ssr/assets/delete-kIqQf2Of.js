import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-kIqQf2Of.js
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { t as AppActions } from "./AppActions-CDXGF8h1.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
========
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { t as AppActions } from "./AppActions-BBw0gmSR.js";
import { a as AppText, i as Icon, s as SectionCard } from "./LanguageSwitcher-gf3Hrzpy.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-CUcjO_JL.js
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event-category/delete.tsx
function EventCategoryDelete({ item, events, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeCategory() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.templeEventCategoryTitle", { name: item.event_category_name }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeEventCategoryDeleteTitle", { name: item.event_category_name }),
					description: t("pageHeader.templeEventCategoryDeleteDescription", { name: item.event_category_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.eventCategories"),
							href: urls.index
						},
						{ label: item.event_category_name }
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
						title: t("pageHeader.templeEventCategoryDeleteTitle", { name: item.event_category_name }),
						children: t("pageHeader.templeEventCategoryDeleteDescription", { name: item.event_category_name })
					}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
						fw: 600,
						mb: "xs",
						children: [
							t("templeEventCategory.templeEventCategoryDeleteEvents", { name: item.event_category_name }),
							" (",
							events.length,
							")"
						]
					}), events.length > 0 ? /* @__PURE__ */ jsx(List, {
						withPadding: true,
						children: events.map((event) => /* @__PURE__ */ jsx(List.Item, { children: event.title }, event.id))
					}) : /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("templeEventCategory.templeEventCategoryDeleteEmpty", { name: item.event_category_name })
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
			message: t("overlay.modal.deleteMessage", { name: item.event_category_name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeCategory
		})]
	});
}
export { EventCategoryDelete as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/delete-kIqQf2Of.js
//# sourceMappingURL=delete-kIqQf2Of.js.map
========
//# sourceMappingURL=delete-CUcjO_JL.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/delete-CUcjO_JL.js
