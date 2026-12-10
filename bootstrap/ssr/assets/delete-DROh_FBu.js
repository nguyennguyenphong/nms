import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/delete-DIAxTgY7.js
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { t as AppActions } from "./AppActions-Dzs6CFeI.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { t as AppActions } from "./AppActions-DlYTWFki.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as AppText, i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/delete-DROh_FBu.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-news-category/delete.tsx
function NewsCategoryDelete({ item, newsItems, urls }) {
	const { t } = useTranslation();
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeCategory() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: t("pageHeader.templeNewsCategoryTitle", { name: item.news_category_name }),
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNewsCategoryDeleteTitle", { name: item.news_category_name }),
					description: t("pageHeader.templeNewsCategoryDeleteDescription", { name: item.news_category_name }),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.newsCategories"),
							href: urls.index
						},
						{ label: item.news_category_name }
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
						title: t("pageHeader.templeNewsCategoryDeleteTitle", { name: item.news_category_name }),
						children: t("pageHeader.templeNewsCategoryDeleteDescription", { name: item.news_category_name })
					}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
						fw: 600,
						mb: "xs",
						children: [
							t("templeNewsCategory.templeNewsCategoryDeleteNews", { name: item.news_category_name }),
							" (",
							newsItems.length,
							")"
						]
					}), newsItems.length > 0 ? /* @__PURE__ */ jsx(List, {
						withPadding: true,
						children: newsItems.map((news) => /* @__PURE__ */ jsx(List.Item, { children: news.title }, news.id))
					}) : /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("templeNewsCategory.templeNewsCategoryDeleteEmpty", { name: item.news_category_name })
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
			message: t("overlay.modal.deleteMessage", { name: item.news_category_name }),
			confirmLabel: t("actions.delete"),
			cancelLabel: t("actions.cancel"),
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeCategory
		})]
	});
}
export { NewsCategoryDelete as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/delete-DIAxTgY7.js
//# sourceMappingURL=delete-DIAxTgY7.js.map
========
//# sourceMappingURL=delete-DROh_FBu.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/delete-DROh_FBu.js
