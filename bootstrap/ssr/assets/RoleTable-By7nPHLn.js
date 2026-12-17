import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { c as SORT_ACCESSOR_TO_QUERY, n as useRoleColumns, o as PER_PAGE_OPTIONS, r as useRoleAdditionalColumns, s as QUERY_TO_COLUMN_ACCESSOR } from "./role-aE6I5zg2.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/role/components/RoleTable.tsx
function RoleTable({ roles, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? roles.per_page ?? 10;
	const page = filters.page ?? roles.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = useRoleColumns({
		page,
		perPage
	});
	const additionalColumns = useRoleAdditionalColumns();
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-roles-columns-v2",
		records: roles.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("role.table.emptyTitle"),
		emptyDescription: t("role.table.emptyDescription"),
		search: {
			value: search,
			label: t("role.table.search"),
			placeholder: t("role.table.placeholderSearch"),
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
			page: roles.current_page,
			onPageChange,
			totalRecords: roles.total,
			recordsPerPage: roles.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
export { RoleTable as default };

//# sourceMappingURL=RoleTable-By7nPHLn.js.map