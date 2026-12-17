import { router, usePage } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { useCallback, useMemo, useState } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
// resources/js/features/admin/buddhist/components/BuddhistStats.tsx
function BuddhistStats({ locale, totalRecords, totalActive, totalHidden, totalDeleted }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalRecords,
		totalActive,
		totalHidden,
		totalDeleted,
		labels: {
			total: t("buddhist.stats.total"),
			active: t("buddhist.stats.active"),
			hidden: t("buddhist.stats.hidden"),
			deleted: t("buddhist.stats.deleted")
		}
	});
}
// resources/js/features/admin/buddhist/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	full_name: "fullName",
	fullName: "fullName",
	dharma_name: "dharmaName",
	dharmaName: "dharmaName",
	date_of_birth: "dateOfBirth",
	dateOfBirth: "dateOfBirth",
	refuge_date: "refugeDate",
	refugeDate: "refugeDate",
	member_status: "memberStatus",
	memberStatus: "memberStatus",
	created_at: "createdAt",
	createdAt: "createdAt",
	updated_at: "updatedAt",
	updatedAt: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	fullName: "full_name",
	dharmaName: "dharma_name",
	dateOfBirth: "date_of_birth",
	refugeDate: "refuge_date",
	memberStatus: "member_status",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/buddhist/hooks/useBuddhist.ts
function useBuddhist({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.perPage
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.perPage ?? 10));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.perPage) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.perPage
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.perPage ?? 10));
	}
	const visitIndex = useCallback((overrides = {}, replace = false) => {
		const nextSortBy = (overrides.sortBy ?? (filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : void 0)) || "updatedAt";
		router.get(indexUrl, {
			search: overrides.search ?? search,
			sortBy: nextSortBy,
			sortDir: overrides.sortDir ?? filters.sortDir ?? "desc",
			perPage: overrides.perPage ?? Number(perPage),
			page: overrides.page ?? currentPage
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [
		indexUrl,
		search,
		filters.sortBy,
		filters.sortDir,
		perPage,
		currentPage
	]);
	const searchBuddhists = useCallback(() => {
		visitIndex({
			search: search.trim(),
			page: 1
		}, true);
	}, [visitIndex, search]);
	const resetFilters = useCallback(() => {
		setSearch("");
		setPerPage(String(10));
		visitIndex({
			search: "",
			sortBy: DEFAULT_SORT_BY,
			sortDir: DEFAULT_SORT_DIR,
			perPage: 10,
			page: 1
		}, true);
	}, [visitIndex]);
	const changeSort = useCallback((accessor, direction) => {
		const sortBy = SORT_ACCESSOR_TO_QUERY[accessor];
		if (!sortBy) return;
		visitIndex({
			sortBy,
			sortDir: direction,
			page: 1
		});
	}, [visitIndex]);
	const changeRecordsPerPage = useCallback((value) => {
		setPerPage(String(value));
		visitIndex({
			perPage: value,
			page: 1
		});
	}, [visitIndex]);
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || (filters.sortBy ?? "updatedAt") !== "updatedAt" || (filters.sortDir ?? "desc") !== "desc" || Number(perPage) !== 10,
		searchBuddhists,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/buddhist/hooks/useBuddhistAdditionalColumns.tsx
function useBuddhistAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "dharma_name",
			title: t("buddhist.table.dharmaName"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.dharma_name || "—"
		},
		{
			accessor: "gender",
			title: t("buddhist.table.gender"),
			toggleable: true,
			defaultToggle: false,
			width: 100,
			render: (row) => {
				if (row.gender === "male") return t("buddhist.genders.male");
				if (row.gender === "female") return t("buddhist.genders.female");
				if (row.gender === "other") return t("buddhist.genders.other");
				return "—";
			}
		},
		{
			accessor: "date_of_birth",
			title: t("buddhist.table.dateOfBirth"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => row.date_of_birth || "—"
		},
		{
			accessor: "has_taken_refuge",
			title: t("buddhist.table.hasTakenRefuge"),
			toggleable: true,
			defaultToggle: false,
			width: 130,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.has_taken_refuge ? "active" : "inactive",
				labels: {
					active: t("buddhist.refugeStatuses.taken"),
					inactive: t("buddhist.refugeStatuses.notTaken")
				}
			})
		},
		{
			accessor: "refuge_date",
			title: t("buddhist.table.refugeDate"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => row.refuge_date || "—"
		},
		{
			accessor: "refuge_master",
			title: t("buddhist.table.refugeMaster"),
			toggleable: true,
			defaultToggle: false,
			width: 160,
			render: (row) => row.refuge_master || "—"
		},
		{
			accessor: "refuge_certificate_number",
			title: t("buddhist.table.refugeCertificateNumber"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.refuge_certificate_number || "—"
		},
		{
			accessor: "address",
			title: t("buddhist.table.address"),
			toggleable: true,
			defaultToggle: false,
			width: 200,
			render: (row) => row.address || "—"
		},
		{
			accessor: "city",
			title: t("buddhist.table.city"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.city || "—"
		},
		{
			accessor: "ward",
			title: t("buddhist.table.ward"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.ward || "—"
		},
		{
			accessor: "occupation",
			title: t("buddhist.table.occupation"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.occupation || "—"
		},
		{
			accessor: "education_level",
			title: t("buddhist.table.educationLevel"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.education_level || "—"
		},
		{
			accessor: "member_status",
			title: t("buddhist.table.memberStatus"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 130,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.member_status ? "active" : "inactive",
				labels: {
					active: t("buddhist.statuses.active"),
					inactive: t("buddhist.statuses.inactive")
				}
			})
		},
		{
			accessor: "created_at",
			title: t("buddhist.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.created_at || "—"
		},
		{
			accessor: "created_name",
			title: t("buddhist.table.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("buddhist.table.updatedAt"),
			sortable: true,
			toggleable: true,
			width: 165,
			render: (row) => row.updated_at || "—"
		},
		{
			accessor: "updated_name",
			title: t("buddhist.table.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("buddhist.table.actions"),
			width: 100,
			textAlign: "right",
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "flex-end",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "blue",
						onClick: () => router.visit(row.detail_url),
						"aria-label": t("actions.edit"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "eye",
							size: 16
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						onClick: () => router.visit(row.delete_confirmation_url),
						"aria-label": t("actions.delete"),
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
// resources/js/features/admin/buddhist/hooks/useBuddhistColumns.tsx
function useBuddhistColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("buddhist.table.index"),
		width: 68,
		textAlign: "center",
		toggleable: false,
		render: (_row, index) => (page - 1) * perPage + index + 1
	}, {
		accessor: "full_name",
		title: t("buddhist.table.fullName"),
		sortable: true,
		toggleable: false,
		render: (row) => /* @__PURE__ */ jsxs(Stack, {
			gap: 2,
			miw: 0,
			children: [/* @__PURE__ */ jsx(AppText, {
				fw: 600,
				size: "sm",
				truncate: true,
				children: row.full_name
			}), row.dharma_name && /* @__PURE__ */ jsx(AppText, {
				size: "xs",
				c: "dimmed",
				truncate: true,
				children: row.dharma_name
			})]
		})
	}], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/buddhist/components/BuddhistTable.tsx
function BuddhistTable({ buddhists, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? buddhists.per_page ?? 10;
	const page = filters.page ?? buddhists.current_page ?? 1;
	const columnAccessor = QUERY_TO_COLUMN_ACCESSOR[(filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : void 0) ?? "updatedAt"] ?? "updated_at";
	const sortDir = filters.sortDir === "asc" || filters.sortDir === "desc" ? filters.sortDir : DEFAULT_SORT_DIR;
	const columns = useBuddhistColumns({
		page,
		perPage
	});
	const additionalColumns = useBuddhistAdditionalColumns();
	const sortStatus = {
		columnAccessor,
		direction: sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-buddhists-columns-v1",
		records: buddhists.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("buddhist.table.emptyTitle"),
		emptyDescription: t("buddhist.table.emptyDescription"),
		search: {
			value: search,
			label: t("buddhist.table.search"),
			placeholder: t("buddhist.table.placeholderSearch"),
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
			page: buddhists.current_page,
			onPageChange,
			totalRecords: buddhists.total,
			recordsPerPage: buddhists.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
// resources/js/pages/admin/buddhist/index.tsx
function BuddhistIndex({ buddhists, totalRecords, totalActive, totalHidden, totalDeleted, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchBuddhists, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useBuddhist({
		filters,
		indexUrl: urls.index,
		currentPage: buddhists.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.buddhists"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.buddhistTitle"),
					description: t("pageHeader.buddhistDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.buddhists") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						children: t("actions.create")
					}) : null
				}),
				/* @__PURE__ */ jsx(BuddhistStats, {
					locale,
					totalRecords,
					totalActive,
					totalHidden,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(BuddhistTable, {
						buddhists,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearchSubmit: searchBuddhists,
						onResetFilters: resetFilters,
						onSortChange: changeSort,
						onRecordsPerPageChange: changeRecordsPerPage,
						onPageChange: (nextPage) => visitIndex({ page: nextPage })
					})
				})
			]
		})
	});
}
export { BuddhistIndex as default };

//# sourceMappingURL=buddhist-D-ttnnC0.js.map