import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-yQ97VrJU.js";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-CcCU8cjw.js";
import { a as useNotificationCategoryAdditionalColumns, i as useNotificationCategoryColumns, n as PER_PAGE_OPTIONS, r as QUERY_TO_SORT_ACCESSOR } from "./hooks-Cj9GpcId.js";
import { useMemo } from "react";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/temple-notification-category/components/NotificationCategoryTable.tsx
function NotificationCategoryTable({ categories, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const rowOffset = (categories.current_page - 1) * categories.per_page;
	const columns = useNotificationCategoryColumns({ rowOffset });
	const additionalColumns = useNotificationCategoryAdditionalColumns({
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
		storeColumnsKey: "admin-temple-notification-category-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeNotificationCategory.noRecordsFound"),
		emptyDescription: t("templeNotificationCategory.emptyDescription"),
		search: {
			value: search,
			label: t("templeNotificationCategory.search"),
			placeholder: t("templeNotificationCategory.placeholderSearch"),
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
			recordsPerPageLabel: t("templeNotificationCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeNotificationCategory.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-notification-category/components/TempleNotificationCategoryStats.tsx
function TempleNotificationCategoryStats(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		...props,
		labels: {
			total: t("templeNotificationCategory.totalCategories"),
			active: t("templeNotificationCategory.activeCount"),
			hidden: t("templeNotificationCategory.hiddenCount"),
			deleted: t("templeNotificationCategory.deletedCount")
		}
	});
}
export { NotificationCategoryTable as n, TempleNotificationCategoryStats as t };

//# sourceMappingURL=TempleNotificationCategoryStats-C-0zfXco.js.map