import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { i as useTempleScriptureCategory, n as TempleScriptureCategoryStats, t as TempleScriptureCategoryTable } from "./components-Dywu7Ohc.js";
import { n as useTranslation } from "../ssr.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-TL90jl2X.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-CXnGGUly.js";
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

//# sourceMappingURL=temple-scripture-category-C-i-jGAA.js.map