import { router, usePage } from "@inertiajs/react";
import { Badge, Group, Stack } from "@mantine/core";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-BJxtaG-w.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { useCallback, useMemo, useState } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { t as DataTable } from "./DataTable-DR-Rcnrt.js";
// resources/js/features/admin/user/components/UserStats.tsx
function UserStats({ locale, totalUsers, totalActive, totalInactive, totalLocked }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalUsers,
		totalActive,
		totalHidden: totalInactive,
		totalDeleted: totalLocked,
		labels: {
			total: t("user.stats.total"),
			active: t("user.stats.active"),
			hidden: t("user.stats.inactive"),
			deleted: t("user.stats.locked")
		}
	});
}
// resources/js/features/admin/user/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	username: "username",
	email: "email",
	phone: "phone",
	is_active: "isActive",
	isActive: "isActive",
	two_factor_enabled: "twoFactorEnabled",
	twoFactorEnabled: "twoFactorEnabled",
	last_login_at: "lastLoginAt",
	lastLoginAt: "lastLoginAt",
	locked_until: "lockedUntil",
	lockedUntil: "lockedUntil",
	created_at: "createdAt",
	createdAt: "createdAt",
	updated_at: "updatedAt",
	updatedAt: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	username: "username",
	email: "email",
	phone: "phone",
	isActive: "is_active",
	twoFactorEnabled: "two_factor_enabled",
	lastLoginAt: "last_login_at",
	lockedUntil: "locked_until",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/user/hooks/useUser.ts
function useUser({ indexUrl, filters }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [fetching, setFetching] = useState(false);
	const visitWithFilters = useCallback((nextFilters) => {
		const query = {};
		if (nextFilters.search && nextFilters.search.trim() !== "") query.search = nextFilters.search.trim();
		if (nextFilters.sortBy && nextFilters.sortBy !== "updatedAt") query.sortBy = nextFilters.sortBy;
		if (nextFilters.sortDir && nextFilters.sortDir !== "desc") query.sortDir = nextFilters.sortDir;
		if (nextFilters.perPage && nextFilters.perPage !== 10) query.perPage = nextFilters.perPage;
		if (nextFilters.page && nextFilters.page > 1) query.page = nextFilters.page;
		router.get(indexUrl, query, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [indexUrl]);
	const handleSearchSubmit = useCallback(() => {
		visitWithFilters({
			...filters,
			search,
			page: 1
		});
	}, [
		filters,
		search,
		visitWithFilters
	]);
	const handleResetFilters = useCallback(() => {
		setSearch("");
		visitWithFilters({
			sortBy: DEFAULT_SORT_BY,
			sortDir: DEFAULT_SORT_DIR,
			perPage: 10,
			page: 1
		});
	}, [visitWithFilters]);
	const handleSortChange = useCallback((accessor, direction) => {
		const sortBy = SORT_ACCESSOR_TO_QUERY[accessor] ?? "updatedAt";
		visitWithFilters({
			...filters,
			sortBy,
			sortDir: direction,
			page: 1
		});
	}, [filters, visitWithFilters]);
	const handleRecordsPerPageChange = useCallback((perPage) => {
		visitWithFilters({
			...filters,
			perPage,
			page: 1
		});
	}, [filters, visitWithFilters]);
	const handlePageChange = useCallback((page) => {
		visitWithFilters({
			...filters,
			page
		});
	}, [filters, visitWithFilters]);
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters: Boolean(filters.search && filters.search.trim() !== ""),
		handleSearchSubmit,
		handleResetFilters,
		handleSortChange,
		handleRecordsPerPageChange,
		handlePageChange
	};
}
// resources/js/features/admin/user/hooks/useUserAdditionalColumns.tsx
function useUserAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "phone",
			title: t("user.table.phone"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.phone || "—"
		},
		{
			accessor: "roles",
			title: t("user.table.roles"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 200,
			render: (row) => {
				if (!Array.isArray(row.roles) || row.roles.length === 0) return "—";
				return /* @__PURE__ */ jsx(Group, {
					gap: 4,
					wrap: "wrap",
					children: row.roles.map((role) => /* @__PURE__ */ jsx(Badge, {
						variant: "dot",
						color: "blue",
						size: "xs",
						children: role
					}, role))
				});
			}
		},
		{
			accessor: "two_factor_enabled",
			title: t("user.table.twoFactorEnabled"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 155,
			render: (row) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: row.two_factor_enabled ? "teal" : "gray",
				size: "sm",
				children: row.two_factor_enabled ? t("user.twoFactorStatuses.enabled") : t("user.twoFactorStatuses.disabled")
			})
		},
		{
			accessor: "last_login_at",
			title: t("user.table.lastLoginAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (row) => row.last_login_at || "—"
		},
		{
			accessor: "locked_until",
			title: t("user.table.lockedUntil"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (row) => row.locked_until || "—"
		},
		{
			accessor: "created_at",
			title: t("user.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (row) => row.created_at || "—"
		},
		{
			accessor: "created_name",
			title: t("user.table.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("user.table.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: true,
			width: 170,
			render: (row) => row.updated_at || "—"
		},
		{
			accessor: "updated_name",
			title: t("user.table.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("user.table.actions"),
			width: 110,
			textAlign: "center",
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "center",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.edit"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "blue",
						"aria-label": t("actions.edit"),
						onClick: () => router.visit(row.detail_url),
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
						onClick: () => router.visit(row.delete_confirmation_url),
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
// resources/js/features/admin/user/hooks/useUserColumns.tsx
function useUserColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "index",
			title: t("user.table.index"),
			width: 68,
			textAlign: "center",
			toggleable: false,
			render: (_row, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "username",
			title: t("user.table.username"),
			sortable: true,
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsx(AppText, {
				fw: 600,
				size: "sm",
				truncate: true,
				children: row.username
			})
		},
		{
			accessor: "email",
			title: t("user.table.email"),
			sortable: true,
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsx(AppText, {
				size: "sm",
				truncate: true,
				children: row.email
			})
		},
		{
			accessor: "is_active",
			title: t("user.table.isActive"),
			sortable: true,
			toggleable: false,
			width: 150,
			render: (row) => {
				if (Boolean(row.locked_until && new Date(row.locked_until) > /* @__PURE__ */ new Date())) return /* @__PURE__ */ jsx(Badge, {
					variant: "light",
					color: "orange",
					size: "sm",
					children: t("user.statuses.locked")
				});
				return /* @__PURE__ */ jsx(Badge, {
					variant: "light",
					color: row.is_active ? "green" : "gray",
					size: "sm",
					children: row.is_active ? t("user.statuses.active") : t("user.statuses.inactive")
				});
			}
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/user/components/UserTable.tsx
function UserTable({ users, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? users.per_page ?? 10;
	const page = filters.page ?? users.current_page ?? 1;
	const columnAccessor = QUERY_TO_COLUMN_ACCESSOR[(filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : void 0) ?? "updatedAt"] ?? "updated_at";
	const sortDir = filters.sortDir === "asc" || filters.sortDir === "desc" ? filters.sortDir : DEFAULT_SORT_DIR;
	const columns = useUserColumns({
		page,
		perPage
	});
	const additionalColumns = useUserAdditionalColumns();
	const sortStatus = {
		columnAccessor,
		direction: sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-users-columns-v1",
		records: users.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("user.table.emptyTitle"),
		emptyDescription: t("user.table.emptyDescription"),
		search: {
			value: search,
			label: t("user.table.search"),
			placeholder: t("user.table.placeholderSearch"),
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
		onSortStatusChange: (status) => {
			const accessor = status.sortKey ?? status.columnAccessor;
			if (typeof accessor === "string") onSortChange(accessor, status.direction);
		},
		pagination: {
			page: users.current_page,
			onPageChange,
			totalRecords: users.total,
			recordsPerPage: users.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
// resources/js/pages/admin/user/index.tsx
function UserIndex({ users, totalUsers, totalActive, totalInactive, totalLocked, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = useUser({
		indexUrl: urls.index,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.userTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.userTitle"),
					description: t("pageHeader.userDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.users") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						onClick: () => router.visit(urls.create),
						children: t("actions.create")
					}) : void 0
				}),
				/* @__PURE__ */ jsx(UserStats, {
					locale,
					totalUsers,
					totalActive,
					totalInactive,
					totalLocked
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(UserTable, {
						users,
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
			]
		})
	});
}
export { UserIndex as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/user-C8m2VR3W.js
//# sourceMappingURL=user-C8m2VR3W.js.map
========
//# sourceMappingURL=user-Ba5YDhx_.js.map
>>>>>>>> 73-improve-table-horizontal-scrolling-to-display-full:bootstrap/ssr/assets/user-Ba5YDhx_.js
