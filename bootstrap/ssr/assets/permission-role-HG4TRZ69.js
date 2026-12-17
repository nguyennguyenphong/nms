import { t as __exportAll } from "./rolldown-runtime-D3KUYPsf.js";
import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Badge, Group, SimpleGrid, Skeleton, Stack, Text } from "@mantine/core";
import { Suspense, lazy, useCallback, useMemo, useState } from "react";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/permission-role/constants.ts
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
	permission_name: "permissionName",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	roleName: "role_name",
	permissionName: "permission_name",
	isActive: "is_active",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/permission-role/hooks/usePermissionRole.ts
function usePermissionRole({ indexUrl, filters }) {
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
// resources/js/features/admin/permission-role/hooks/usePermissionRoleAdditionalColumns.tsx
function usePermissionRoleAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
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
						variant: "light",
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
	], [t]);
}
// resources/js/features/admin/permission-role/hooks/usePermissionRoleColumns.tsx
function usePermissionRoleColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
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
			sortable: true,
			render: (record) => record.role_show_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: record.role_show_url,
				size: "sm",
				fw: 500,
				onClick: (e) => e.stopPropagation(),
				children: record.role_name
			}) : /* @__PURE__ */ jsx(Text, {
				fw: 500,
				size: "sm",
				children: record.role_name
			})
		},
		{
			accessor: "permission_name",
			title: t("permissionRole.table.permission"),
			sortable: true,
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [record.permission_show_url ? /* @__PURE__ */ jsx(Anchor, {
					component: Link,
					href: record.permission_show_url,
					size: "sm",
					fw: 500,
					onClick: (e) => e.stopPropagation(),
					children: record.permission_name
				}) : /* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.permission_name
				}), record.permission_resource && record.permission_action ? /* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: `${record.permission_resource}.${record.permission_action}`
				}) : null]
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
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/permission-role/components/PermissionRoleStats.tsx
function PermissionRoleStats({ locale: _locale, totalAssignments, activeAssignments, inactiveAssignments }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 3
		},
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("permissionRole.stats.total"),
				value: numberFormat.format(totalAssignments)
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("permissionRole.stats.active"),
				value: numberFormat.format(activeAssignments),
				color: "green"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("permissionRole.stats.inactive"),
				value: numberFormat.format(inactiveAssignments),
				color: "gray"
			})
		]
	});
}
// resources/js/pages/admin/permission-role/index.tsx
var permission_role_exports = /* @__PURE__ */ __exportAll({ default: () => PermissionRoleIndex });
var PermissionRoleTable = lazy(() => import("./PermissionRoleTable-D4Z0hI-u.js"));
function PermissionRoleIndex({ permissionRoles, filters, totalAssignments, activeAssignments, inactiveAssignments, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = usePermissionRole({
		indexUrl: urls.list,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.permissionRoleTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.permissionRoleTitle"),
					description: t("pageHeader.permissionRoleDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.permissionRoles") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						onClick: () => router.visit(urls.create),
						children: t("actions.create")
					}) : void 0
				}),
				/* @__PURE__ */ jsx(PermissionRoleStats, {
					locale,
					totalAssignments,
					activeAssignments,
					inactiveAssignments
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							height: 320,
							animate: true
						}),
						children: /* @__PURE__ */ jsx(PermissionRoleTable, {
							permissionRoles,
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
export { DEFAULT_SORT_DIR as a, SORT_ACCESSOR_TO_QUERY as c, PermissionRoleIndex as default, DEFAULT_SORT_BY as i, usePermissionRoleColumns as n, PER_PAGE_OPTIONS as o, usePermissionRoleAdditionalColumns as r, QUERY_TO_COLUMN_ACCESSOR as s, permission_role_exports as t };

//# sourceMappingURL=permission-role-HG4TRZ69.js.map