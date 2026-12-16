import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-scripture-category/delete.tsx
function TempleScriptureCategoryDelete({ item, childCategories, scriptures, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeCategory() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.templeScriptureCategoryTitle", { name: item.scripture_category_name }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeScriptureCategoryDeleteTitle", { name: item.scripture_category_name }),
					description: t("pageHeader.templeScriptureCategoryDeleteDescription", { name: item.scripture_category_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.templeScriptureCategories"),
							href: urls.index
						},
						{ label: item.scripture_category_name }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [
						/* @__PURE__ */ jsx(FeedbackAlert, {
							color: "red",
							icon: /* @__PURE__ */ jsx(Icon, {
								name: "alertTriangle",
								size: 18
							}),
							title: t("pageHeader.templeScriptureCategoryDeleteTitle", { name: item.scripture_category_name }),
							children: t("pageHeader.templeScriptureCategoryDeleteDescription", { name: item.scripture_category_name })
						}),
						/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
							fw: 600,
							mb: "xs",
							children: [
								t("templeScriptureCategory.templeScriptureCategoryDeleteChildren", { name: item.scripture_category_name }),
								" ",
								"(",
								childCategories.length,
								")"
							]
						}), childCategories.length > 0 ? /* @__PURE__ */ jsx(List, {
							withPadding: true,
							children: childCategories.map((child) => /* @__PURE__ */ jsx(List.Item, { children: child.title }, child.id))
						}) : /* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("templeScriptureCategory.templeScriptureCategoryDeleteChildrenEmpty", { name: item.scripture_category_name })
						})] }),
						/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
							fw: 600,
							mb: "xs",
							children: [
								t("templeScriptureCategory.templeScriptureCategoryDeleteScriptures", { name: item.scripture_category_name }),
								" ",
								"(",
								scriptures.length,
								")"
							]
						}), scriptures.length > 0 ? /* @__PURE__ */ jsx(List, {
							withPadding: true,
							children: scriptures.map((scripture) => /* @__PURE__ */ jsx(List.Item, { children: scripture.title }, scripture.id))
						}) : /* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("templeScriptureCategory.templeScriptureCategoryDeleteEmpty", { name: item.scripture_category_name })
						})] })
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
			message: t("overlay.modal.deleteMessage", { name: item.scripture_category_name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeCategory
		})]
	});
}
export { TempleScriptureCategoryDelete as default };

//# sourceMappingURL=delete-D4NHJWXs.js.map