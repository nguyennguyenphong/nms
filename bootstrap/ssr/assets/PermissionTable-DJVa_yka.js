import { router } from "@inertiajs/react";
import { ActionIcon, Badge, Group, Text } from "@mantine/core";
import { useMemo } from "react";
import { a as QUERY_TO_COLUMN_ACCESSOR, i as PER_PAGE_OPTIONS, o as SORT_ACCESSOR_TO_QUERY } from "./permission-BPw6zg7y.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-EbZ09a0p.js";
import { s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/permission/components/PermissionTable.tsx
function PermissionTable({ permissions, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? permissions.per_page ?? 10;
	const page = filters.page ?? permissions.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = [
		{
			accessor: "index",
			title: t("permission.table.index"),
			width: 68,
			textAlign: "center",
			render: (_record, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "permission_name",
			title: t("permission.table.permissionName"),
			sortable: true,
			render: (record) => /* @__PURE__ */ jsx(Text, {
				fw: 500,
				size: "sm",
				children: record.permission_name
			})
		},
		{
			accessor: "resource",
			title: t("permission.table.resource"),
			sortable: true,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: "blue",
				size: "sm",
				children: record.resource
			})
		},
		{
			accessor: "action",
			title: t("permission.table.action"),
			sortable: true,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "outline",
				color: "teal",
				size: "sm",
				children: record.action
			})
		},
		{
			accessor: "is_active",
			title: t("permission.table.isActive"),
			sortable: true,
			width: 130,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: record.is_active ? "green" : "gray",
				size: "sm",
				children: record.is_active ? t("status.active") : t("status.inactive")
			})
		},
		{
			accessor: "updated_at",
			title: t("permission.table.updatedAt"),
			sortable: true,
			width: 165,
			render: (record) => record.updated_at || "—"
		},
		{
			accessor: "actions",
			title: t("permission.table.actions"),
			width: 100,
			textAlign: "right",
			render: (record) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "flex-end",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(ActionIcon, {
					variant: "subtle",
					color: "blue",
					"aria-label": t("actions.view"),
					onClick: () => router.visit(record.urls.show),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "eye",
						size: 16
					})
				}), /* @__PURE__ */ jsx(ActionIcon, {
					variant: "subtle",
					color: "red",
					"aria-label": t("actions.delete"),
					onClick: () => router.visit(record.urls.deleteConfirmation),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "trash",
						size: 16
					})
				})]
			})
		}
	];
	const additionalColumns = [
		{
			accessor: "description",
			title: t("permission.table.description"),
			render: (record) => record.description || "—"
		},
		{
			accessor: "created_at",
			title: t("permission.table.createdAt"),
			sortable: true,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "created_by_name",
			title: t("permission.table.createdBy"),
			render: (record) => record.created_by_name || "—"
		},
		{
			accessor: "updated_by_name",
			title: t("permission.table.updatedBy"),
			render: (record) => record.updated_by_name || "—"
		}
	];
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-permissions-columns-v1",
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

//# sourceMappingURL=PermissionTable-DJVa_yka.js.map