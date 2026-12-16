import { Grid, Stack } from "@mantine/core";
import { useMemo } from "react";
import { a as PER_PAGE_OPTIONS, n as useSecurityLogColumns, o as QUERY_TO_COLUMN_ACCESSOR, r as useSecurityLogAdditionalColumns, s as SORT_ACCESSOR_TO_QUERY } from "./security-log-BAPM8lQ5.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { o as SelectField } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/security-log/components/SecurityLogTable.tsx
function SecurityLogTable({ logs, filters, locale, search, fetching, hasActiveFilters, eventTypeOptions, severityOptions, statusOptions, onSearchChange, onSearchSubmit, onEventTypeFilterChange, onSeverityFilterChange, onStatusFilterChange, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? logs.per_page ?? 10;
	const page = filters.page ?? logs.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "id"] ?? "id",
		direction: filters.sortDir ?? "desc"
	};
	const columns = useSecurityLogColumns({
		page,
		perPage
	});
	const additionalColumns = useSecurityLogAdditionalColumns();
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
					label: t("securityLog.fields.eventType"),
					placeholder: t("securityLog.filters.allEventTypes"),
					data: eventTypeOptions,
					value: filters.eventType ?? null,
					onChange: onEventTypeFilterChange
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					sm: 4
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					clearable: true,
					label: t("securityLog.fields.severity"),
					placeholder: t("securityLog.filters.allSeverities"),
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
					label: t("securityLog.fields.status"),
					placeholder: t("securityLog.filters.allStatuses"),
					data: statusOptions,
					value: filters.status ?? null,
					onChange: onStatusFilterChange
				})
			})
		] }), /* @__PURE__ */ jsx(DataTable, {
			storeColumnsKey: "admin-security-logs-columns-v1",
			records: logs.data,
			columns,
			idAccessor: "id",
			minWidth: 860,
			fetching,
			emptyTitle: t("securityLog.table.emptyTitle"),
			emptyDescription: t("securityLog.table.emptyDescription"),
			search: {
				value: search,
				label: t("securityLog.table.search"),
				placeholder: t("securityLog.table.placeholderSearch"),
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
export { SecurityLogTable as default };

//# sourceMappingURL=SecurityLogTable-DywaM4zA.js.map