import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { c as SORT_ACCESSOR_TO_QUERY, n as useSettingColumns, o as PER_PAGE_OPTIONS, r as useSettingAdditionalColumns, s as QUERY_TO_COLUMN_ACCESSOR } from "./setting-CR7VY-sQ.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/setting/components/SettingTable.tsx
function SettingTable({ settings, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? settings.per_page ?? 10;
	const page = filters.page ?? settings.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = useSettingColumns({
		page,
		perPage
	});
	const additionalColumns = useSettingAdditionalColumns();
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-settings-columns-v1",
		records: settings.data,
		columns,
		idAccessor: "id",
		minWidth: 780,
		fetching,
		emptyTitle: t("setting.table.emptyTitle"),
		emptyDescription: t("setting.table.emptyDescription"),
		search: {
			value: search,
			label: t("setting.table.search"),
			placeholder: t("setting.table.placeholderSearch"),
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
			page: settings.current_page,
			onPageChange,
			totalRecords: settings.total,
			recordsPerPage: settings.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
export { SettingTable as default };

//# sourceMappingURL=SettingTable-Dr1aRUBX.js.map