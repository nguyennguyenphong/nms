import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/temple-scripture-category-DSQ16jiQ.js
import { i as useTempleScriptureCategory, n as TempleScriptureCategoryStats, t as TempleScriptureCategoryTable } from "./components-B6i5GRoi.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { i as useDharmaVoiceCategory, n as DharmaVoiceCategoryStats, t as DharmaVoiceCategoryTable } from "./components-BUDslnfp.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/dharma-voice-category-Cdgh5csZ.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-scripture-category/index.tsx
function TempleScriptureCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useTempleScriptureCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.scripturesCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeScriptureCategoryTitle"),
					description: t("pageHeader.templeScriptureCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeScriptureCategories") }],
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
				/* @__PURE__ */ jsx(TempleScriptureCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(TempleScriptureCategoryTable, {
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
export { TempleScriptureCategoryIndex as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/temple-scripture-category-DSQ16jiQ.js
//# sourceMappingURL=temple-scripture-category-DSQ16jiQ.js.map
========
//# sourceMappingURL=dharma-voice-category-Cdgh5csZ.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/dharma-voice-category-Cdgh5csZ.js
