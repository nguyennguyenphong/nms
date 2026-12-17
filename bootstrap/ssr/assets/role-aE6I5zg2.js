import { t as __exportAll } from "./rolldown-runtime-D3KUYPsf.js";
import { router, usePage } from "@inertiajs/react";
import { Badge, Group, Skeleton, Stack, Text } from "@mantine/core";
import { Suspense, lazy, useCallback, useMemo, useState } from "react";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/role/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	15,
	25,
	50
];
var SORT_ACCESSOR_TO_QUERY = {
	role_name: "roleName",
	is_system: "isSystem",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	roleName: "role_name",
	isSystem: "is_system",
	isActive: "is_active",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/role/hooks/useRole.ts
function useRole({ indexUrl, filters }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [fetching, setFetching] = useState(false);
	const navigate = useCallback((nextFilters) => {
		const params = {};
		const searchValue = (nextFilters.search ?? "").trim();
		if (searchValue !== "") params.search = searchValue;
		if (nextFilters.sortBy) params.sortBy = nextFilters.sortBy;
		if (nextFilters.sortDir) params.sortDir = nextFilters.sortDir;
		if (nextFilters.perPage) params.perPage = nextFilters.perPage;
		if (nextFilters.page && nextFilters.page > 1) params.page = nextFilters.page;
		router.get(indexUrl, params, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [indexUrl]);
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters: Boolean((filters.search ?? "").trim() !== ""),
		handleSearchSubmit: () => navigate({
			...filters,
			search,
			page: 1
		}),
		handleResetFilters: () => {
			setSearch("");
			navigate({
				sortBy: DEFAULT_SORT_BY,
				sortDir: DEFAULT_SORT_DIR,
				perPage: filters.perPage ?? 10,
				page: 1
			});
		},
		handleSortChange: (sortBy, sortDir) => navigate({
			...filters,
			sortBy,
			sortDir,
			page: 1
		}),
		handleRecordsPerPageChange: (perPage) => navigate({
			...filters,
			perPage,
			page: 1
		}),
		handlePageChange: (page) => navigate({
			...filters,
			page
		})
	};
}
// resources/js/features/admin/role/hooks/useRoleAdditionalColumns.tsx
function useRoleAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "description",
			title: t("role.table.description"),
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (record) => record.description || "—"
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
				}), record.urls.deleteConfirmation ? /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						"aria-label": t("actions.delete"),
						onClick: () => router.visit(record.urls.deleteConfirmation),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				}) : null]
			})
		}
	], [t]);
}
// resources/js/features/admin/role/hooks/useRoleColumns.tsx
function useRoleColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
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
					children: record.role_name
				}), record.is_system ? /* @__PURE__ */ jsx(Badge, {
					variant: "light",
					color: "indigo",
					size: "xs",
					style: { flexShrink: 0 },
					children: t("role.systemBadge")
				}) : null]
			})
		},
		{
			accessor: "users_count",
			title: t("role.table.usersCount"),
			width: 110,
			textAlign: "center",
			render: (record) => record.users_count
		},
		{
			accessor: "permissions_count",
			title: t("role.table.permissionsCount"),
			width: 120,
			textAlign: "center",
			render: (record) => record.permissions_count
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
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/role/components/RoleStats.tsx
function RoleStats({ locale, totalRoles, activeRoles, inactiveRoles, systemRoles }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalRoles,
		totalActive: activeRoles,
		totalHidden: inactiveRoles,
		totalDeleted: systemRoles,
		labels: {
			total: t("role.stats.total"),
			active: t("role.stats.active"),
			hidden: t("role.stats.inactive"),
			deleted: t("role.stats.system")
		}
	});
}
// resources/js/pages/admin/role/index.tsx
var role_exports = /* @__PURE__ */ __exportAll({ default: () => RoleIndex });
var RoleTable = lazy(() => import("./RoleTable-By7nPHLn.js"));
function RoleIndex({ roles, filters, totalRoles, activeRoles, inactiveRoles, systemRoles, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = useRole({
		indexUrl: urls.list,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.roleTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.roleTitle"),
					description: t("pageHeader.roleDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.roles") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						onClick: () => router.visit(urls.create),
						children: t("actions.create")
					}) : void 0
				}),
				/* @__PURE__ */ jsx(RoleStats, {
					locale,
					totalRoles,
					activeRoles,
					inactiveRoles,
					systemRoles
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							height: 320,
							animate: true
						}),
						children: /* @__PURE__ */ jsx(RoleTable, {
							roles,
							filters,
							locale,
							search,
							fetching,
							hasActiveFilters,
							onSearchChange: setSearch,
							onSearchSubmit: handleSearchSubmit,
							onResetFilters: handleResetFilters,
							onSortChange: handleSortChange,
							onRecordsPerPageChange: handleRecordsPerPageChange,
							onPageChange: handlePageChange
						})
					})
				})
			]
		})
	});
}
export { DEFAULT_SORT_DIR as a, SORT_ACCESSOR_TO_QUERY as c, RoleIndex as default, DEFAULT_SORT_BY as i, useRoleColumns as n, PER_PAGE_OPTIONS as o, useRoleAdditionalColumns as r, QUERY_TO_COLUMN_ACCESSOR as s, role_exports as t };

//# sourceMappingURL=role-aE6I5zg2.js.map