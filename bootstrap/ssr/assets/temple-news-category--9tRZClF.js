import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { a as useNewsCategoryAdditionalColumns, i as useNewsCategoryColumns, n as PER_PAGE_OPTIONS, r as QUERY_TO_SORT_ACCESSOR, t as useTempleNewsCategory } from "./hooks-B2qrGbBN.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
// resources/js/features/admin/temple-news-category/components/NewsCategoryTable.tsx
function NewsCategoryTable({ categories, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const rowOffset = (categories.current_page - 1) * categories.per_page;
	const columns = useNewsCategoryColumns({ rowOffset });
	const additionalColumns = useNewsCategoryAdditionalColumns({
		onEdit,
		onDelete
	});
	const { numberFormat } = useSystemFormat();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: categories.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-news-category-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeNewsCategory.noRecordsFound"),
		emptyDescription: t("templeNewsCategory.emptyDescription"),
		search: {
			value: search,
			label: t("templeNewsCategory.search"),
			placeholder: t("templeNewsCategory.placeholderSearch"),
			buttonLabel: t("actions.search"),
			onChange: onSearchChange,
			onSearch
		},
		hasActiveFilters,
		clearFiltersLabel: t("actions.resetFilters"),
		onClearFilters,
		columnVisibility: {
			label: t("actions.columnVisibility"),
			resetLabel: t("actions.resetColumns"),
			columns: additionalColumns
		},
		sortStatus,
		onSortStatusChange: (status) => {
			const sortBy = status.sortKey ?? status.columnAccessor;
			if (typeof sortBy === "string") onSortChange(sortBy, status.direction);
		},
		pagination: {
			page: categories.current_page,
			onPageChange,
			totalRecords: categories.total,
			recordsPerPage: categories.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			recordsPerPageLabel: t("templeNewsCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeNewsCategory.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-news-category/components/TempleNewsCategoryStats.tsx
function TempleNewsCategoryStats(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		...props,
		labels: {
			total: t("templeNewsCategory.totalCategories"),
			active: t("templeNewsCategory.activeCount"),
			hidden: t("templeNewsCategory.hiddenCount"),
			deleted: t("templeNewsCategory.deletedCount")
		}
	});
}
// resources/js/pages/admin/temple-news-category/index.tsx
function NewsCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useTempleNewsCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.newsCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNewsCategoryTitle"),
					description: t("pageHeader.templeNewsCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.newsCategories") }],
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
				/* @__PURE__ */ jsx(TempleNewsCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(NewsCategoryTable, {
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
export { NewsCategoryIndex as default };

//# sourceMappingURL=temple-news-category--9tRZClF.js.map