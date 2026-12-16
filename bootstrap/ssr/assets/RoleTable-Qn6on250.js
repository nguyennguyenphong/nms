import { router } from "@inertiajs/react";
import { Badge, Group, Text } from "@mantine/core";
import { useMemo } from "react";
import { a as QUERY_TO_COLUMN_ACCESSOR, i as PER_PAGE_OPTIONS, o as SORT_ACCESSOR_TO_QUERY } from "./role-BHIPUqrB.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as DataTable } from "./DataTable-EbZ09a0p.js";
import { s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { i as AppTooltip } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/role/components/RoleTable.tsx
function RoleTable({ roles, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? roles.per_page ?? 10;
	const page = filters.page ?? roles.current_page ?? 1;
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at",
		direction: filters.sortDir ?? "desc"
	};
	const columns = [
		{
			accessor: "index",
			title: t("role.table.index"),
			width: 68,
			textAlign: "center",
			render: (_record, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "role_name",
			title: t("role.table.roleName"),
			sortable: true,
			render: (record) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					style: { whiteSpace: "nowrap" },
					children: record.role_name
				}), record.is_system && /* @__PURE__ */ jsx(Badge, {
					size: "xs",
					variant: "light",
					color: "indigo",
					style: { flexShrink: 0 },
					children: t("role.systemBadge")
				})]
			})
		},
		{
			accessor: "users_count",
			title: t("role.table.usersCount"),
			textAlign: "center",
			width: 110,
			render: (record) => numberFormat.format(record.users_count)
		},
		{
			accessor: "permissions_count",
			title: t("role.table.permissionsCount"),
			textAlign: "center",
			width: 120,
			render: (record) => numberFormat.format(record.permissions_count)
		},
		{
			accessor: "is_active",
			title: t("role.table.isActive"),
			sortable: true,
			width: 140,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: record.is_active ? "green" : "gray",
				size: "sm",
				children: record.is_active ? t("role.stats.active") : t("role.stats.inactive")
			})
		}
	];
	const additionalColumns = [
		{
			accessor: "description",
			title: t("role.table.description"),
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (record) => /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				lineClamp: 1,
				children: record.description || "—"
			})
		},
		{
			accessor: "created_at",
			title: t("role.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "created_by_name",
			title: t("role.table.createdBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.created_by_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("role.table.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: true,
			width: 170,
			render: (record) => record.updated_at || "—"
		},
		{
			accessor: "updated_by_name",
			title: t("role.table.updatedBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.updated_by_name || "—"
		},
		{
			accessor: "actions",
			title: t("role.table.actions"),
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
				}), record.urls.deleteConfirmation && /* @__PURE__ */ jsx(AppTooltip, {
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

//# sourceMappingURL=RoleTable-Qn6on250.js.map