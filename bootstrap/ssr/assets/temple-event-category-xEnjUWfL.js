import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useMemo } from "react";
<<<<<<<< HEAD:bootstrap/ssr/assets/temple-event-category-lPu8dbnT.js
import { a as useEventCategoryAdditionalColumns, i as useEventCategoryColumns, n as PER_PAGE_OPTIONS, r as QUERY_TO_SORT_ACCESSOR, t as useTempleEventCategory } from "./hooks-wQDZbjXH.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-yQ97VrJU.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-CcCU8cjw.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { a as useEventCategoryAdditionalColumns, i as useEventCategoryColumns, n as PER_PAGE_OPTIONS, r as QUERY_TO_SORT_ACCESSOR, t as useTempleEventCategory } from "./hooks-CUurRHrT.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CG6MzSWd.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
import { t as StatCard } from "./StatCard-BpfwZm0D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/temple-event-category-xEnjUWfL.js
// resources/js/features/admin/temple-event-category/components/EventCategoryTable.tsx
function EventCategoryTable({ categories, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const rowOffset = (categories.current_page - 1) * categories.per_page;
	const columns = useEventCategoryColumns({ rowOffset });
	const additionalColumns = useEventCategoryAdditionalColumns({
		onEdit,
		onDelete
	});
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: categories.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-event-category-columns-v4",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeEventCategory.noRecordsFound"),
		emptyDescription: t("templeEventCategory.emptyDescription"),
		search: {
			value: search,
			label: t("templeEventCategory.search"),
			placeholder: t("templeEventCategory.placeholderSearch"),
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
			recordsPerPageLabel: t("templeEventCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeEventCategory.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-event-category/components/TempleEventCategoryStats.tsx
function TempleEventCategoryStats(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		...props,
		labels: {
			total: t("templeEventCategory.totalCategories"),
			active: t("templeEventCategory.activeCount"),
			hidden: t("templeEventCategory.hiddenCount"),
			deleted: t("templeEventCategory.deletedCount")
		}
	});
}
// resources/js/pages/admin/temple-event-category/index.tsx
function EventCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useTempleEventCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.eventCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeEventCategoryTitle"),
					description: t("pageHeader.templeEventCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.eventCategories") }],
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
				/* @__PURE__ */ jsx(TempleEventCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(EventCategoryTable, {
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
export { EventCategoryIndex as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/temple-event-category-lPu8dbnT.js
//# sourceMappingURL=temple-event-category-lPu8dbnT.js.map
========
//# sourceMappingURL=temple-event-category-xEnjUWfL.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/temple-event-category-xEnjUWfL.js
