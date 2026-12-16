import { t as __exportAll } from "./rolldown-runtime-D3KUYPsf.js";
import { router, usePage } from "@inertiajs/react";
import { SimpleGrid, Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy, useCallback, useMemo, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { t as StatCard } from "./StatCard-C1GTeB_c.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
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
	assigned_at: "assignedAt",
	revoked_at: "revokedAt",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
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
// resources/js/pages/admin/role-user/index.tsx
var role_user_exports = /* @__PURE__ */ __exportAll({ default: () => RoleUserIndex });
var RoleUserTable = lazy(() => import("./RoleUserTable-BkQ73TZG.js"));
function RoleUserIndex({ roleUsers, filters, totalAssignments, activeAssignments, revokedAssignments, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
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
				/* @__PURE__ */ jsxs(SimpleGrid, {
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
export { QUERY_TO_COLUMN_ACCESSOR as a, RoleUserIndex as default, PER_PAGE_OPTIONS as i, DEFAULT_SORT_BY as n, SORT_ACCESSOR_TO_QUERY as o, DEFAULT_SORT_DIR as r, role_user_exports as t };

//# sourceMappingURL=role-user-B2QbJdR4.js.map