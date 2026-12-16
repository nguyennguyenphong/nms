import { router } from "@inertiajs/react";
import { Badge, Group, Stack, Text } from "@mantine/core";
import { useMemo } from "react";
import { a as QUERY_TO_COLUMN_ACCESSOR, i as PER_PAGE_OPTIONS, o as SORT_ACCESSOR_TO_QUERY } from "./role-user-2bmBfZ1h.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as DataTable } from "./DataTable-CYvHy-F1.js";
import { s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { i as AppTooltip } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/role-user/components/RoleUserTable.tsx
function RoleUserTable({ roleUsers, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? roleUsers.per_page ?? 10;
	const page = filters.page ?? roleUsers.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = [
		{
			accessor: "index",
			title: t("roleUser.table.index"),
			width: 68,
			textAlign: "center",
			render: (_record, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "user_name",
			title: t("roleUser.table.user"),
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [/* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.user_name || "—"
				}), record.user_email && /* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: record.user_email
				})]
			})
		},
		{
			accessor: "role_name",
			title: t("roleUser.table.role"),
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: "indigo",
				size: "sm",
				children: record.role_name || "—"
			})
		},
		{
			accessor: "is_active",
			title: t("roleUser.table.isActive"),
			sortable: true,
			width: 140,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: record.is_active ? "green" : "orange",
				size: "sm",
				children: record.is_active ? t("roleUser.statuses.active") : t("roleUser.statuses.revoked")
			})
		}
	];
	const additionalColumns = [
		{
			accessor: "assigned_at",
			title: t("roleUser.table.assignedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (record) => record.assigned_at || "—"
		},
		{
			accessor: "assigned_by_name",
			title: t("roleUser.table.assignedBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.assigned_by_name || "—"
		},
		{
			accessor: "revoked_at",
			title: t("roleUser.table.revokedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (record) => record.revoked_at || "—"
		},
		{
			accessor: "revoked_by_name",
			title: t("roleUser.table.revokedBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.revoked_by_name || "—"
		},
		{
			accessor: "created_at",
			title: t("roleUser.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "created_by_name",
			title: t("roleUser.table.createdBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.created_by_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("roleUser.table.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: true,
			width: 170,
			render: (record) => record.updated_at || "—"
		},
		{
			accessor: "updated_by_name",
			title: t("roleUser.table.updatedBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.updated_by_name || "—"
		},
		{
			accessor: "actions",
			title: t("roleUser.table.actions"),
			width: 110,
			textAlign: "center",
			toggleable: false,
			render: (record) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "center",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.edit"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "blue",
						"aria-label": t("actions.edit"),
						onClick: () => router.visit(record.urls.show),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "eye",
							size: 16
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "subtle",
						color: "red",
						"aria-label": t("actions.delete"),
						onClick: () => router.visit(record.urls.deleteConfirmation),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				})]
			})
		}
	];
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

//# sourceMappingURL=RoleUserTable-3B8EXtVP.js.map