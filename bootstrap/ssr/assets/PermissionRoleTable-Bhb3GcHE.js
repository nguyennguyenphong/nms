import { router } from "@inertiajs/react";
import { Badge, Group, Stack, Text } from "@mantine/core";
import { useMemo } from "react";
import { a as QUERY_TO_COLUMN_ACCESSOR, i as PER_PAGE_OPTIONS, o as SORT_ACCESSOR_TO_QUERY } from "./permission-role-9fcFdwRL.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as DataTable } from "./DataTable-CYvHy-F1.js";
import { s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { i as AppTooltip } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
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
	const columns = [
		{
			accessor: "index",
			title: t("permissionRole.table.index"),
			width: 68,
			textAlign: "center",
			render: (_record, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "role_name",
			title: t("permissionRole.table.role"),
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: "indigo",
				size: "sm",
				children: record.role_name || "—"
			})
		},
		{
			accessor: "permission_name",
			title: t("permissionRole.table.permission"),
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [/* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.permission_name || "—"
				}), record.permission_resource && record.permission_action && /* @__PURE__ */ jsxs(Text, {
					size: "xs",
					c: "dimmed",
					children: [
						record.permission_resource,
						".",
						record.permission_action
					]
				})]
			})
		},
		{
			accessor: "is_active",
			title: t("permissionRole.table.isActive"),
			sortable: true,
			width: 140,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: record.is_active ? "green" : "gray",
				size: "sm",
				children: record.is_active ? t("permissionRole.stats.active") : t("permissionRole.stats.inactive")
			})
		}
	];
	const additionalColumns = [
		{
			accessor: "created_at",
			title: t("permissionRole.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "created_by_name",
			title: t("permissionRole.table.createdBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.created_by_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("permissionRole.table.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: true,
			width: 170,
			render: (record) => record.updated_at || "—"
		},
		{
			accessor: "updated_by_name",
			title: t("permissionRole.table.updatedBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.updated_by_name || "—"
		},
		{
			accessor: "actions",
			title: t("permissionRole.table.actions"),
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

//# sourceMappingURL=PermissionRoleTable-Bhb3GcHE.js.map