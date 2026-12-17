import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { c as SORT_ACCESSOR_TO_QUERY, n as useRoleUserColumns, o as PER_PAGE_OPTIONS, r as useRoleUserAdditionalColumns, s as QUERY_TO_COLUMN_ACCESSOR } from "./role-user-BYsmuGXp.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/role-user/components/RoleUserTable.tsx
function RoleUserTable({ roleUsers, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? roleUsers.per_page ?? 10;
	const page = filters.page ?? roleUsers.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = useRoleUserColumns({
		page,
		perPage
	});
	const additionalColumns = useRoleUserAdditionalColumns();
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-role-users-columns-v2",
		records: roleUsers.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("roleUser.table.emptyTitle"),
		emptyDescription: t("roleUser.table.emptyDescription"),
		search: {
			value: search,
			label: t("roleUser.table.search"),
			placeholder: t("roleUser.table.placeholderSearch"),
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
			page: roleUsers.current_page,
			onPageChange,
			totalRecords: roleUsers.total,
			recordsPerPage: roleUsers.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
export { RoleUserTable as default };

//# sourceMappingURL=RoleUserTable-CyBJNnuW.js.map