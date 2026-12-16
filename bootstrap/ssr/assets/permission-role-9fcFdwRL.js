import { t as __exportAll } from "./rolldown-runtime-D3KUYPsf.js";
import { router, usePage } from "@inertiajs/react";
import { SimpleGrid, Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy, useCallback, useMemo, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { t as StatCard } from "./StatCard-C1GTeB_c.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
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
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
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
// resources/js/pages/admin/permission-role/index.tsx
var permission_role_exports = /* @__PURE__ */ __exportAll({ default: () => PermissionRoleIndex });
var PermissionRoleTable = lazy(() => import("./PermissionRoleTable-Bhb3GcHE.js"));
function PermissionRoleIndex({ permissionRoles, filters, totalAssignments, activeAssignments, inactiveAssignments, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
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
				/* @__PURE__ */ jsxs(SimpleGrid, {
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
export { QUERY_TO_COLUMN_ACCESSOR as a, PermissionRoleIndex as default, PER_PAGE_OPTIONS as i, DEFAULT_SORT_BY as n, SORT_ACCESSOR_TO_QUERY as o, DEFAULT_SORT_DIR as r, permission_role_exports as t };

//# sourceMappingURL=permission-role-9fcFdwRL.js.map