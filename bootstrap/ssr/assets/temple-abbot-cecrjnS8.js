import { router, usePage } from "@inertiajs/react";
import { Avatar, Group, Stack } from "@mantine/core";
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
// resources/js/features/admin/temple-abbot/components/AbbotStats.tsx
function AbbotStats({ locale, totalRecords, totalCurrent, totalHidden, totalDeletedData }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalRecords,
		totalActive: totalCurrent,
		totalHidden,
		totalDeleted: totalDeletedData,
		labels: {
			total: t("templeAbbot.stats.total"),
			active: t("templeAbbot.stats.current"),
			hidden: t("templeAbbot.stats.hidden"),
			deleted: t("templeAbbot.stats.deleted")
		}
	});
}
// resources/js/features/admin/temple-abbot/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	dharma_name: "dharmaName",
	dharmaName: "dharmaName",
	full_name: "fullName",
	fullName: "fullName",
	date_of_birth: "dateOfBirth",
	dateOfBirth: "dateOfBirth",
	tenure: "tenure",
	tenure_start_year: "tenureStartYear",
	tenureStartYear: "tenureStartYear",
	is_current: "isCurrent",
	isCurrent: "isCurrent",
	is_published: "isPublished",
	isPublished: "isPublished",
	display_order: "displayOrder",
	displayOrder: "displayOrder",
	created_at: "createdAt",
	createdAt: "createdAt",
	updated_at: "updatedAt",
	updatedAt: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	dharmaName: "dharma_name",
	fullName: "full_name",
	dateOfBirth: "date_of_birth",
	tenure: "tenure",
	tenureStartYear: "tenure_start_year",
	isCurrent: "is_current",
	isPublished: "is_published",
	displayOrder: "display_order",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/temple-abbot/hooks/useAbbotAdditionalColumns.tsx
function useAbbotAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "tenure",
			title: t("templeAbbot.table.tenure"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.tenure || "—"
		},
		{
			accessor: "is_current",
			title: t("templeAbbot.table.isCurrent"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.is_current ? "active" : "inactive",
				labels: {
					active: t("templeAbbot.statuses.current"),
					inactive: t("templeAbbot.statuses.former")
				}
			})
		},
		{
			accessor: "is_published",
			title: t("templeAbbot.table.isPublished"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.is_published ? "published" : "inactive",
				labels: {
					published: t("templeAbbot.statuses.published"),
					inactive: t("templeAbbot.statuses.hidden")
				}
			})
		},
		{
			accessor: "han_nom_name",
			title: t("templeAbbot.hanNomName"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.han_nom_name || "—"
		},
		{
			accessor: "date_of_birth",
			title: t("templeAbbot.dateOfBirth"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 110,
			render: (row) => row.date_of_birth ?? "—"
		},
		{
			accessor: "ordination_year",
			title: t("templeAbbot.ordinationYear"),
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => row.ordination_year ?? "—"
		},
		{
			accessor: "date_of_death",
			title: t("templeAbbot.dateOfDeath"),
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => row.date_of_death ?? "—"
		},
		{
			accessor: "lineage_sect",
			title: t("templeAbbot.lineageSect"),
			toggleable: true,
			defaultToggle: false,
			width: 160,
			render: (row) => row.lineage_sect || "—"
		},
		{
			accessor: "teacher_name",
			title: t("templeAbbot.teacherName"),
			toggleable: true,
			defaultToggle: false,
			width: 180,
			render: (row) => row.teacher_name || "—"
		},
		{
			accessor: "home_town",
			title: t("templeAbbot.homeTown"),
			toggleable: true,
			defaultToggle: false,
			width: 160,
			render: (row) => row.home_town || "—"
		},
		{
			accessor: "education",
			title: t("templeAbbot.education"),
			toggleable: true,
			defaultToggle: false,
			width: 180,
			render: (row) => row.education || "—"
		},
		{
			accessor: "display_order",
			title: t("templeAbbot.table.displayOrder"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 100,
			textAlign: "center"
		},
		{
			accessor: "created_at",
			title: t("templeAbbot.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.created_at || "—"
		},
		{
			accessor: "created_name",
			title: t("templeAbbot.table.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeAbbot.table.updatedAt"),
			sortable: true,
			toggleable: true,
			width: 165,
			render: (row) => row.updated_at || "—"
		},
		{
			accessor: "updated_name",
			title: t("templeAbbot.table.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeAbbot.table.actions"),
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
// resources/js/features/admin/temple-abbot/hooks/useAbbotColumns.tsx
function resolveAvatarUrl(path) {
	if (!path) return;
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function useAbbotColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeAbbot.table.index"),
		width: 68,
		textAlign: "center",
		toggleable: false,
		render: (_row, index) => (page - 1) * perPage + index + 1
	}, {
		accessor: "dharma_name",
		title: t("templeAbbot.table.dharmaName"),
		sortable: true,
		toggleable: false,
		render: (row) => /* @__PURE__ */ jsxs(Group, {
			gap: "sm",
			wrap: "nowrap",
			children: [/* @__PURE__ */ jsx(Avatar, {
				src: resolveAvatarUrl(row.avatar_abbot ?? row.avatar),
				alt: row.dharma_name,
				radius: "xl",
				size: "md",
				children: row.dharma_name.slice(0, 2).toUpperCase()
			}), /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				miw: 0,
				children: [/* @__PURE__ */ jsx(AppText, {
					fw: 600,
					size: "sm",
					truncate: true,
					children: row.dharma_name
				}), row.full_name && /* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					truncate: true,
					children: row.full_name
				})]
			})]
		})
	}], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/temple-abbot/hooks/useTempleAbbot.ts
function useTempleAbbot({ filters, indexUrl, currentPage }) {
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
	const searchAbbots = useCallback(() => {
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
		searchAbbots,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/temple-abbot/components/AbbotTable.tsx
function AbbotTable({ abbots, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? abbots.per_page ?? 10;
	const page = filters.page ?? abbots.current_page ?? 1;
	const columnAccessor = QUERY_TO_COLUMN_ACCESSOR[(filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : void 0) ?? "updatedAt"] ?? "updated_at";
	const sortDir = filters.sortDir === "asc" || filters.sortDir === "desc" ? filters.sortDir : DEFAULT_SORT_DIR;
	const columns = useAbbotColumns({
		page,
		perPage
	});
	const additionalColumns = useAbbotAdditionalColumns();
	const sortStatus = {
		columnAccessor,
		direction: sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-temple-abbots-columns-v2",
		records: abbots.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeAbbot.table.emptyTitle"),
		emptyDescription: t("templeAbbot.table.emptyDescription"),
		search: {
			value: search,
			label: t("templeAbbot.table.search"),
			placeholder: t("templeAbbot.table.placeholderSearch"),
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
			page: abbots.current_page,
			onPageChange,
			totalRecords: abbots.total,
			recordsPerPage: abbots.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
// resources/js/pages/admin/temple-abbot/index.tsx
function TempleAbbotIndex({ abbots, totalRecords, totalCurrent, totalHidden, totalDeletedData, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchAbbots, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useTempleAbbot({
		filters,
		indexUrl: urls.index,
		currentPage: abbots.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.abbotsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeAbbotTitle"),
					description: t("pageHeader.templeAbbotDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeAbbots") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						children: t("actions.create")
					}) : null
				}),
				/* @__PURE__ */ jsx(AbbotStats, {
					locale,
					totalRecords,
					totalCurrent,
					totalHidden,
					totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(AbbotTable, {
						abbots,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearchSubmit: searchAbbots,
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
export { TempleAbbotIndex as default };

//# sourceMappingURL=temple-abbot-cecrjnS8.js.map