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
// resources/js/features/admin/role-user/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	15,
	25,
	50
];
var SORT_ACCESSOR_TO_QUERY = {
	user_name: "userName",
	role_name: "roleName",
	assigned_at: "assignedAt",
	revoked_at: "revokedAt",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	userName: "user_name",
	roleName: "role_name",
	assignedAt: "assigned_at",
	revokedAt: "revoked_at",
	isActive: "is_active",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/role-user/hooks/useRoleUser.ts
function useRoleUser({ indexUrl, filters }) {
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
// resources/js/features/admin/role-user/hooks/useRoleUserAdditionalColumns.tsx
function useRoleUserAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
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
// resources/js/features/admin/role-user/hooks/useRoleUserColumns.tsx
function useRoleUserColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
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
			sortable: true,
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [record.user_show_url ? /* @__PURE__ */ jsx(Anchor, {
					component: Link,
					href: record.user_show_url,
					size: "sm",
					fw: 500,
					onClick: (e) => e.stopPropagation(),
					children: record.user_name
				}) : /* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.user_name
				}), record.user_email ? /* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: record.user_email
				}) : null]
			})
		},
		{
			accessor: "role_name",
			title: t("roleUser.table.role"),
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
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/role-user/components/RoleUserStats.tsx
function RoleUserStats({ locale: _locale, totalAssignments, activeAssignments, revokedAssignments }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 3
		},
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("roleUser.stats.total"),
				value: numberFormat.format(totalAssignments)
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("roleUser.stats.active"),
				value: numberFormat.format(activeAssignments),
				color: "green"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("roleUser.stats.revoked"),
				value: numberFormat.format(revokedAssignments),
				color: "orange"
			})
		]
	});
}
// resources/js/pages/admin/role-user/index.tsx
var role_user_exports = /* @__PURE__ */ __exportAll({ default: () => RoleUserIndex });
var RoleUserTable = lazy(() => import("./RoleUserTable-CyBJNnuW.js"));
function RoleUserIndex({ roleUsers, filters, totalAssignments, activeAssignments, revokedAssignments, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = useRoleUser({
		indexUrl: urls.list,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.roleUserTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.roleUserTitle"),
					description: t("pageHeader.roleUserDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.roleUsers") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						onClick: () => router.visit(urls.create),
						children: t("actions.create")
					}) : void 0
				}),
				/* @__PURE__ */ jsx(RoleUserStats, {
					locale,
					totalAssignments,
					activeAssignments,
					revokedAssignments
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							height: 320,
							animate: true
						}),
						children: /* @__PURE__ */ jsx(RoleUserTable, {
							roleUsers,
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
export { DEFAULT_SORT_DIR as a, SORT_ACCESSOR_TO_QUERY as c, RoleUserIndex as default, DEFAULT_SORT_BY as i, useRoleUserColumns as n, PER_PAGE_OPTIONS as o, useRoleUserAdditionalColumns as r, QUERY_TO_COLUMN_ACCESSOR as s, role_user_exports as t };

//# sourceMappingURL=role-user-BYsmuGXp.js.map