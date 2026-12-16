import { useMemo } from "react";
import { c as SORT_ACCESSOR_TO_QUERY, n as usePermissionRoleColumns, o as PER_PAGE_OPTIONS, r as usePermissionRoleAdditionalColumns, s as QUERY_TO_COLUMN_ACCESSOR } from "./permission-role-DOp85bcc.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-DYdwHpTK.js";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/permission-role/components/PermissionRoleTable.tsx
function PermissionRoleTable({ permissionRoles, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? permissionRoles.per_page ?? 10;
	const page = filters.page ?? permissionRoles.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = usePermissionRoleColumns({
		page,
		perPage
	});
	const additionalColumns = usePermissionRoleAdditionalColumns();
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-permission-roles-columns-v2",
		records: permissionRoles.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("permissionRole.table.emptyTitle"),
		emptyDescription: t("permissionRole.table.emptyDescription"),
		search: {
			value: search,
			label: t("permissionRole.table.search"),
			placeholder: t("permissionRole.table.placeholderSearch"),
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
			page: permissionRoles.current_page,
			onPageChange,
			totalRecords: permissionRoles.total,
			recordsPerPage: permissionRoles.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
export { PermissionRoleTable as default };

//# sourceMappingURL=PermissionRoleTable-CxSGf6bQ.js.map