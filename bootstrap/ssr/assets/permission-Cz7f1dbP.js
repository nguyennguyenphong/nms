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
// resources/js/features/admin/permission/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	15,
	25,
	50
];
var SORT_ACCESSOR_TO_QUERY = {
	permission_name: "permissionName",
	resource: "resource",
	action: "action",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	permissionName: "permission_name",
	resource: "resource",
	action: "action",
	isActive: "is_active",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/permission/hooks/usePermission.ts
function usePermission({ indexUrl, filters }) {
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
// resources/js/features/admin/permission/hooks/usePermissionAdditionalColumns.tsx
function usePermissionAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "description",
			title: t("permission.table.description"),
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (record) => record.description || "—"
		},
		{
			accessor: "created_at",
			title: t("permission.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "created_by_name",
			title: t("permission.table.createdBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.created_by_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("permission.table.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: true,
			width: 170,
			render: (record) => record.updated_at || "—"
		},
		{
			accessor: "updated_by_name",
			title: t("permission.table.updatedBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.updated_by_name || "—"
		},
		{
			accessor: "actions",
			title: t("permission.table.actions"),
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
// resources/js/features/admin/permission/hooks/usePermissionColumns.tsx
function usePermissionColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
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
			accessor: "roles",
			title: t("permission.table.rolesCount"),
			width: 200,
			render: (record) => {
				if (!Array.isArray(record.roles) || record.roles.length === 0) return "—";
				return /* @__PURE__ */ jsx(Group, {
					gap: 6,
					wrap: "wrap",
					children: record.roles.map((role, index) => /* @__PURE__ */ jsxs("span", { children: [/* @__PURE__ */ jsx(Anchor, {
						component: Link,
						href: role.show_url,
						size: "sm",
						fw: 500,
						onClick: (e) => e.stopPropagation(),
						children: role.role_name
					}), index < record.roles.length - 1 ? "," : ""] }, role.id))
				});
			}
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
			width: 140,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: record.is_active ? "green" : "gray",
				size: "sm",
				children: record.is_active ? t("permission.stats.active") : t("permission.stats.inactive")
			})
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/permission/components/PermissionStats.tsx
function PermissionStats({ locale: _locale, totalPermissions, activePermissions, inactivePermissions }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 3
		},
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("permission.stats.total"),
				value: numberFormat.format(totalPermissions)
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("permission.stats.active"),
				value: numberFormat.format(activePermissions),
				color: "green"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("permission.stats.inactive"),
				value: numberFormat.format(inactivePermissions),
				color: "gray"
			})
		]
	});
}
// resources/js/pages/admin/permission/index.tsx
var permission_exports = /* @__PURE__ */ __exportAll({ default: () => PermissionIndex });
var PermissionTable = lazy(() => import("./PermissionTable-B199H4yk.js"));
function PermissionIndex({ permissions, filters, totalPermissions, activePermissions, inactivePermissions, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = usePermission({
		indexUrl: urls.list,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.permissionTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.permissionTitle"),
					description: t("pageHeader.permissionDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.permissions") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						onClick: () => router.visit(urls.create),
						children: t("actions.create")
					}) : void 0
				}),
				/* @__PURE__ */ jsx(PermissionStats, {
					locale,
					totalPermissions,
					activePermissions,
					inactivePermissions
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							height: 320,
							animate: true
						}),
						children: /* @__PURE__ */ jsx(PermissionTable, {
							permissions,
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
export { DEFAULT_SORT_DIR as a, SORT_ACCESSOR_TO_QUERY as c, PermissionIndex as default, DEFAULT_SORT_BY as i, usePermissionColumns as n, PER_PAGE_OPTIONS as o, usePermissionAdditionalColumns as r, QUERY_TO_COLUMN_ACCESSOR as s, permission_exports as t };

//# sourceMappingURL=permission-Cz7f1dbP.js.map