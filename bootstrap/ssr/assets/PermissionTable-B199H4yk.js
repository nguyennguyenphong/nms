import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { c as SORT_ACCESSOR_TO_QUERY, n as usePermissionColumns, o as PER_PAGE_OPTIONS, r as usePermissionAdditionalColumns, s as QUERY_TO_COLUMN_ACCESSOR } from "./permission-Cz7f1dbP.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/permission/components/PermissionTable.tsx
function PermissionTable({ permissions, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? permissions.per_page ?? 10;
	const page = filters.page ?? permissions.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = usePermissionColumns({
		page,
		perPage
	});
	const additionalColumns = usePermissionAdditionalColumns();
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-permissions-columns-v3",
		records: permissions.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("permission.table.emptyTitle"),
		emptyDescription: t("permission.table.emptyDescription"),
		search: {
			value: search,
			label: t("permission.table.search"),
			placeholder: t("permission.table.placeholderSearch"),
			buttonLabel: t("actions.search"),
			onChange: onSearchChange,
			onSearch: onSearchSubmit
		},
		hasActiveFilters,
		clearFiltersLabel: t("actions.resetFilters"),
		onClearFilters: onResetFilters,
		columnVisibility: {
			label: t("actions.columnVisibility"),
			resetLabel: t("actions.resetColumns"),
			columns: additionalColumns
		},
		sortStatus,
		onSortStatusChange: (nextStatus) => {
			onSortChange(SORT_ACCESSOR_TO_QUERY[String(nextStatus.columnAccessor)] ?? "updatedAt", nextStatus.direction);
		},
		pagination: {
			page: permissions.current_page,
			onPageChange,
			totalRecords: permissions.total,
			recordsPerPage: permissions.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
export { PermissionTable as default };

//# sourceMappingURL=PermissionTable-B199H4yk.js.map