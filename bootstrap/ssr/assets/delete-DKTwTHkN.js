import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-SsV7yMzf.js
========
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { t as AppActions } from "./AppActions-DlYTWFki.js";
import { a as AppText, i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/delete-DKTwTHkN.js
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { t as AppActions } from "./AppActions-Dzs6CFeI.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat-category/delete.tsx
function RetreatCategoryDelete({ item, retreats, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeCategory() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.retreatCategoryDeleteTitle"),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.retreatCategoryDeleteTitle"),
					description: t("pageHeader.retreatCategoryDeleteDescription", { name: item.retreat_category_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.retreatCategories"),
							href: urls.index
						},
						{ label: item.retreat_category_name }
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
						title: t("pageHeader.retreatCategoryDeleteTitle"),
						children: t("pageHeader.retreatCategoryDeleteDescription", { name: item.retreat_category_name })
					}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
						fw: 600,
						mb: "xs",
						children: [
							t("retreatCategory.deleteRetreats", { name: item.retreat_category_name }),
							" (",
							retreats.length,
							")"
						]
					}), retreats.length > 0 ? /* @__PURE__ */ jsx(List, {
						withPadding: true,
						children: retreats.map((retreat) => /* @__PURE__ */ jsx(List.Item, { children: retreat.title }, retreat.id))
					}) : /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("retreatCategory.deleteEmpty", { name: item.retreat_category_name })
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
			message: t("overlay.modal.deleteMessage", { name: item.retreat_category_name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeCategory
		})]
	});
}
export { RetreatCategoryDelete as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/delete-SsV7yMzf.js
//# sourceMappingURL=delete-SsV7yMzf.js.map
========
//# sourceMappingURL=delete-DKTwTHkN.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/delete-DKTwTHkN.js
