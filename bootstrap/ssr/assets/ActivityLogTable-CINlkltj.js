import { Grid, Stack } from "@mantine/core";
import { useMemo } from "react";
import { a as PER_PAGE_OPTIONS, n as useActivityLogColumns, o as QUERY_TO_COLUMN_ACCESSOR, r as useActivityLogAdditionalColumns, s as SORT_ACCESSOR_TO_QUERY } from "./activity-log-BHE6OBrb.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { o as SelectField } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/activity-log/components/ActivityLogTable.tsx
function ActivityLogTable({ logs, filters, locale, search, fetching, hasActiveFilters, actionOptions, severityOptions, statusOptions, onSearchChange, onSearchSubmit, onActionFilterChange, onSeverityFilterChange, onStatusFilterChange, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? logs.per_page ?? 10;
	const page = filters.page ?? logs.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "id"] ?? "created_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = useActivityLogColumns({
		page,
		perPage
	});
	const additionalColumns = useActivityLogAdditionalColumns();
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "md",
		children: [/* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					sm: 4
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					clearable: true,
					searchable: true,
					label: t("activityLog.fields.action"),
					placeholder: t("activityLog.filters.allActions"),
					data: actionOptions,
					value: filters.action ?? null,
					onChange: onActionFilterChange
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					sm: 4
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					clearable: true,
					label: t("activityLog.fields.severity"),
					placeholder: t("activityLog.filters.allSeverities"),
					data: severityOptions,
					value: filters.severity ?? null,
					onChange: onSeverityFilterChange
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					sm: 4
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					clearable: true,
					label: t("activityLog.fields.status"),
					placeholder: t("activityLog.filters.allStatuses"),
					data: statusOptions,
					value: filters.status ?? null,
					onChange: onStatusFilterChange
				})
			})
		] }), /* @__PURE__ */ jsx(DataTable, {
			storeColumnsKey: "admin-activity-logs-columns-v1",
			records: logs.data,
			columns,
			idAccessor: "id",
			minWidth: 860,
			fetching,
			emptyTitle: t("activityLog.table.emptyTitle"),
			emptyDescription: t("activityLog.table.emptyDescription"),
			search: {
				value: search,
				label: t("activityLog.table.search"),
				placeholder: t("activityLog.table.placeholderSearch"),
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
				onSortChange(SORT_ACCESSOR_TO_QUERY[String(nextStatus.columnAccessor)] ?? "id", nextStatus.direction);
			},
			pagination: {
				page: logs.current_page,
				onPageChange,
				totalRecords: logs.total,
				recordsPerPage: logs.per_page,
				onRecordsPerPageChange,
				recordsPerPageOptions: [...PER_PAGE_OPTIONS],
				paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
			}
		})]
	});
}
export { ActivityLogTable as default };

//# sourceMappingURL=ActivityLogTable-CINlkltj.js.map