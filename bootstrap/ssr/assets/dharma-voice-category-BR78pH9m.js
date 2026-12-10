import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/dharma-voice-category-BR78pH9m.js
import { i as useDharmaVoiceCategory, n as DharmaVoiceCategoryStats, t as DharmaVoiceCategoryTable } from "./components-Dul76Fiw.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { i as useDharmaVoiceCategory, n as DharmaVoiceCategoryStats, t as DharmaVoiceCategoryTable } from "./components-BUDslnfp.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/dharma-voice-category-Cdgh5csZ 2.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice-category/index.tsx
function DharmaVoiceCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useDharmaVoiceCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.dharmaVoicesCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.dharmaVoiceCategoryTitle"),
					description: t("pageHeader.dharmaVoiceCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.dharmaVoiceCategories") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						"aria-label": t("actions.create"),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(DharmaVoiceCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(DharmaVoiceCategoryTable, {
						categories,
						filters,
						locale,
						search: index.search,
						fetching: index.fetching,
						hasActiveFilters: index.hasActiveFilters,
						onSearchChange: index.setSearch,
						onSearch: index.searchCategories,
						onClearFilters: index.resetFilters,
						onSortChange: index.changeSort,
						onPageChange: index.changePage,
						onRecordsPerPageChange: index.changeRecordsPerPage,
						onEdit: index.navigateToDetail,
						onDelete: index.navigateToDelete
					})
				})
			]
		})
	});
}
export { DharmaVoiceCategoryIndex as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/dharma-voice-category-BR78pH9m.js
//# sourceMappingURL=dharma-voice-category-BR78pH9m.js.map
========
//# sourceMappingURL=dharma-voice-category-Cdgh5csZ.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/dharma-voice-category-Cdgh5csZ 2.js
