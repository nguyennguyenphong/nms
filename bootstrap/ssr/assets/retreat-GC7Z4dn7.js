import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Group, SimpleGrid, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { useCallback, useMemo, useState } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
// resources/js/features/admin/retreat/components/RetreatStats.tsx
function RetreatStats({ locale, totalRetreats, totalActive, totalOngoing, totalHidden, totalDeleted }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			xs: 2,
			lg: 5
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreat.totalRetreats"),
				value: totalRetreats,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreat.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreat.ongoingCount"),
				value: totalOngoing,
				color: "cyan",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "clock",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreat.hiddenCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreat.deletedCount"),
				value: totalDeleted,
				color: "red",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "trash",
					size: 20
				}),
				locale
			})
		]
	});
}
// resources/js/features/admin/retreat/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	retreat_name: "retreatName",
	slug: "slug",
	start_time: "startTime",
	end_time: "endTime",
	max_participants: "maxParticipants",
	fee_amount: "feeAmount",
	status: "status",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	retreatName: "retreat_name",
	retreat_name: "retreat_name",
	slug: "slug",
	startTime: "start_time",
	start_time: "start_time",
	endTime: "end_time",
	end_time: "end_time",
	maxParticipants: "max_participants",
	max_participants: "max_participants",
	feeAmount: "fee_amount",
	fee_amount: "fee_amount",
	status: "status",
	createdAt: "created_at",
	created_at: "created_at",
	updatedAt: "updated_at",
	updated_at: "updated_at"
};
function buildRetreatActionUrls(indexUrl, id) {
	const base = indexUrl.replace(/\/+$/, "");
	return {
		detailUrl: `${base}/${id}`,
		deleteConfirmationUrl: `${base}/${id}/delete`
	};
}
// resources/js/features/admin/retreat/hooks/useRetreat.ts
function useRetreat({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.perPage
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.perPage));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.perPage) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.perPage
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.perPage));
	}
	const visitIndex = useCallback((overrides = {}, replace = false) => {
		router.get(indexUrl, {
			search: overrides.search ?? search,
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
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
	const searchRetreats = useCallback(() => {
		visitIndex({
			search,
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
	const changePage = useCallback((page) => {
		visitIndex({ page });
	}, [visitIndex]);
	const changeRecordsPerPage = useCallback((value) => {
		setPerPage(String(value));
		visitIndex({
			perPage: value,
			page: 1
		});
	}, [visitIndex]);
	const navigateToDetail = useCallback((retreat) => {
		const { detailUrl } = buildRetreatActionUrls(indexUrl, retreat.id);
		router.visit(detailUrl);
	}, [indexUrl]);
	const navigateToDelete = useCallback((retreat) => {
		const { deleteConfirmationUrl } = buildRetreatActionUrls(indexUrl, retreat.id);
		router.visit(deleteConfirmationUrl);
	}, [indexUrl]);
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(filters.search || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || filters.perPage !== 10),
		searchRetreats,
		resetFilters,
		changeSort,
		changePage,
		changeRecordsPerPage,
		navigateToDetail,
		navigateToDelete
	};
}
// resources/js/features/admin/retreat/hooks/useRetreatAdditionalColumns.tsx
function useRetreatAdditionalColumns({ locale: _locale, onEdit, onDelete }) {
	const { t } = useTranslation();
	const { formatCurrency, numberFormat } = useSystemFormat();
	return useMemo(() => [
		{
			accessor: "category_name",
			title: t("retreat.retreatCategory"),
			sortable: false,
			toggleable: true,
			render: (retreat) => retreat.category_name && retreat.category_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: retreat.category_url,
				size: "sm",
				fw: 500,
				onClick: (e) => e.stopPropagation(),
				children: retreat.category_name
			}) : retreat.category_name || "—"
		},
		{
			accessor: "slug",
			title: t("retreat.slug"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (retreat) => retreat.slug || "—"
		},
		{
			accessor: "start_time",
			title: t("retreat.startTime"),
			sortable: true,
			toggleable: true,
			render: (retreat) => retreat.start_time_formatted || retreat.start_time || "—"
		},
		{
			accessor: "end_time",
			title: t("retreat.endTime"),
			sortable: true,
			toggleable: true,
			render: (retreat) => retreat.end_time_formatted || retreat.end_time || "—"
		},
		{
			accessor: "max_participants",
			title: t("retreat.maxParticipants"),
			textAlign: "center",
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (retreat) => retreat.max_participants !== null ? numberFormat.format(retreat.max_participants) : t("retreat.unlimited")
		},
		{
			accessor: "fee_amount",
			title: t("retreat.feeAmount"),
			textAlign: "right",
			sortable: true,
			toggleable: true,
			render: (retreat) => Number(retreat.fee_amount) > 0 ? formatCurrency(retreat.fee_amount) : t("retreat.free")
		},
		{
			accessor: "status",
			title: t("retreat.status"),
			sortable: true,
			toggleable: true,
			render: (retreat) => /* @__PURE__ */ jsx(StatusBadge, {
				status: retreat.status,
				labels: { [retreat.status]: retreat.status_label }
			})
		},
		{
			accessor: "created_at",
			title: t("retreat.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (retreat) => retreat.created_at_formatted || "—"
		},
		{
			accessor: "created_name",
			title: t("retreat.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (retreat) => retreat.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("retreat.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (retreat) => retreat.updated_at_formatted || "—"
		},
		{
			accessor: "updated_name",
			title: t("retreat.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (retreat) => retreat.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("retreat.actions"),
			textAlign: "right",
			toggleable: false,
			render: (retreat) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.edit"),
						onClick: () => onEdit(retreat),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 16
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						title: t("actions.delete"),
						onClick: () => onDelete(retreat),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				})]
			})
		}
	], [
		formatCurrency,
		numberFormat,
		onDelete,
		onEdit,
		t
	]);
}
// resources/js/features/admin/retreat/hooks/useRetreatColumns.ts
function useRetreatColumns({ rowOffset }) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("retreat.index"),
		width: 68,
		textAlign: "center",
		sortable: false,
		toggleable: false,
		render: (_retreat, index) => rowOffset + index + 1
	}, {
		accessor: "retreat_name",
		title: t("retreat.retreatName"),
		sortable: true,
		toggleable: false
	}], [rowOffset, t]);
}
// resources/js/features/admin/retreat/components/RetreatTable.tsx
function RetreatTable({ retreats, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const columns = useRetreatColumns({ rowOffset: (retreats.current_page - 1) * retreats.per_page });
	const additionalColumns = useRetreatAdditionalColumns({
		locale,
		onEdit,
		onDelete
	});
	const { numberFormat } = useSystemFormat();
	const sortStatus = {
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: retreats.data,
		idAccessor: "id",
		storeColumnsKey: "admin-retreat-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("retreat.emptyTitle"),
		emptyDescription: t("retreat.emptyDescription"),
		search: {
			value: search,
			label: t("retreat.search"),
			placeholder: t("retreat.placeholderSearch"),
			buttonLabel: t("actions.search"),
			onChange: onSearchChange,
			onSearch
		},
		hasActiveFilters,
		clearFiltersLabel: t("actions.resetFilters"),
		onClearFilters,
		columnVisibility: {
			label: t("actions.columnVisibility"),
			resetLabel: t("actions.resetColumns"),
			columns: additionalColumns
		},
		sortStatus,
		onSortStatusChange: (status) => {
			const sortBy = status.sortKey ?? status.columnAccessor;
			if (typeof sortBy === "string") onSortChange(sortBy, status.direction);
		},
		pagination: {
			page: retreats.current_page,
			onPageChange,
			totalRecords: retreats.total,
			recordsPerPage: retreats.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			recordsPerPageLabel: t("retreat.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("retreat.countLabel")}`
		}
	});
}
// resources/js/pages/admin/retreat/index.tsx
function RetreatIndex({ retreats, totalRetreats, totalActive, totalOngoing, totalHidden, totalDeleted, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useRetreat({
		filters,
		indexUrl: urls.index,
		currentPage: retreats.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.retreatsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.retreatTitle"),
					description: t("pageHeader.retreatDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.retreat") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						"aria-label": t("actions.create"),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(RetreatStats, {
					locale,
					totalRetreats,
					totalActive,
					totalOngoing,
					totalHidden,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(RetreatTable, {
						retreats,
						filters,
						locale,
						search: index.search,
						fetching: index.fetching,
						hasActiveFilters: index.hasActiveFilters,
						onSearchChange: index.setSearch,
						onSearch: index.searchRetreats,
						onClearFilters: index.resetFilters,
						onSortChange: index.changeSort,
						onPageChange: index.changePage,
						onRecordsPerPageChange: index.changeRecordsPerPage,
						onEdit: index.navigateToDetail,
						onDelete: index.navigateToDelete
					})
				})
			]
		})
	});
}
export { RetreatIndex as default };

//# sourceMappingURL=retreat-GC7Z4dn7.js.map