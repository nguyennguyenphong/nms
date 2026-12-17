import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Badge, Group, Stack } from "@mantine/core";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { useCallback, useMemo, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
// resources/js/features/admin/temple-news/hooks/useNewsAdditionalColumns.tsx
var PRIORITY_COLORS = {
	2: "red",
	1: "blue",
	0: "gray"
};
function useNewsAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "category_name",
			title: t("templeNews.newsCategory"),
			sortable: false,
			toggleable: true,
			render: (item) => item.category_name && item.category_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: item.category_url,
				size: "sm",
				fw: 500,
				onClick: (e) => e.stopPropagation(),
				children: item.category_name
			}) : item.category_name || "—"
		},
		{
			accessor: "slug",
			title: t("templeNews.slug"),
			sortable: true,
			toggleable: true,
			render: (item) => item.slug || "—"
		},
		{
			accessor: "summary",
			title: t("templeNews.summary"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (item) => item.summary || "—"
		},
		{
			accessor: "priority_level",
			title: t("templeNews.priorityLevel"),
			sortable: true,
			toggleable: true,
			render: (item) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: PRIORITY_COLORS[item.priority_level] ?? "blue",
				children: item.priority_label
			})
		},
		{
			accessor: "status",
			title: t("templeNews.status"),
			sortable: true,
			toggleable: true,
			render: (item) => /* @__PURE__ */ jsx(StatusBadge, {
				status: item.status === "published" ? "active" : "inactive",
				labels: {
					active: t("templeNews.newsStatuses.published"),
					inactive: item.status === "archived" ? t("templeNews.newsStatuses.archived") : t("templeNews.newsStatuses.draft")
				}
			})
		},
		{
			accessor: "published_at",
			title: t("templeNews.publishedAt"),
			sortable: true,
			toggleable: true,
			render: (item) => item.published_at || "—"
		},
		{
			accessor: "view_count",
			title: t("templeNews.viewCount"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		...[
			{
				key: "is_public",
				titleKey: "templeNews.isPublic"
			},
			{
				key: "is_featured",
				titleKey: "templeNews.isFeatured"
			},
			{
				key: "is_breaking",
				titleKey: "templeNews.isBreaking"
			},
			{
				key: "is_repeated",
				titleKey: "templeNews.isRepeated"
			},
			{
				key: "allow_comment",
				titleKey: "templeNews.allowComment"
			},
			{
				key: "allow_share",
				titleKey: "templeNews.allowShare"
			},
			{
				key: "allow_download",
				titleKey: "templeNews.allowDownload"
			},
			{
				key: "allow_print",
				titleKey: "templeNews.allowPrint"
			}
		].map(({ key, titleKey }) => ({
			accessor: key,
			title: t(titleKey),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (item) => item.content_setting?.[key] ? /* @__PURE__ */ jsx(StatusBadge, {
				status: "active",
				labels: { active: "✓" }
			}) : "—"
		})),
		{
			accessor: "author_name",
			title: t("templeNews.author"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (item) => item.author_name || "—"
		},
		{
			accessor: "created_at",
			title: t("templeNews.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (item) => item.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("templeNews.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (item) => item.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeNews.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (item) => item.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("templeNews.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (item) => item.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeNews.actions"),
			textAlign: "right",
			toggleable: false,
			render: (item) => /* @__PURE__ */ jsxs(Group, {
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
						onClick: () => onEdit(item),
						"aria-label": `${t("actions.edit")}: ${item.title}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 17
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
						onClick: () => onDelete(item),
						"aria-label": `${t("actions.delete")}: ${item.title}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
						})
					})
				})]
			})
		}
	], [
		t,
		onEdit,
		onDelete
	]);
}
// resources/js/features/admin/temple-news/hooks/useNewsColumns.ts
function useNewsColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeNews.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_item, index) => rowOffset + index + 1
	}, {
		accessor: "title",
		title: t("templeNews.newsTitle"),
		sortable: true,
		toggleable: false,
		render: (item) => item.title
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-news/hooks/useTempleNews.ts
var SORTABLE_COLUMNS = /* @__PURE__ */ new Set([
	"title",
	"slug",
	"status",
	"priority_level",
	"view_count",
	"published_at",
	"created_at",
	"updated_at"
]);
function isSortableColumn(value) {
	return SORTABLE_COLUMNS.has(value);
}
function useTempleNews({ filters, indexUrl, currentPage }) {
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
	const searchNews = useCallback(() => {
		visitIndex({
			search,
			page: 1
		}, true);
	}, [visitIndex, search]);
	const resetFilters = useCallback(() => {
		setSearch("");
		setPerPage("10");
		visitIndex({
			search: "",
			sortBy: "updated_at",
			sortDir: "desc",
			perPage: 10,
			page: 1
		}, true);
	}, [visitIndex]);
	const changeSort = useCallback((sortBy, direction) => {
		if (!isSortableColumn(sortBy)) return;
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
	const navigateToDetail = useCallback((news) => {
		router.visit(`${indexUrl.replace(/\/+$/, "")}/${news.id}`);
	}, [indexUrl]);
	const navigateToDelete = useCallback((news) => {
		router.visit(`${indexUrl.replace(/\/+$/, "")}/${news.id}/delete`);
	}, [indexUrl]);
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sortBy !== "updated_at" || filters.sortDir !== "desc" || Number(perPage) !== 10,
		searchNews,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex,
		navigateToDetail,
		navigateToDelete
	};
}
// resources/js/features/admin/temple-news/components/NewsTable.tsx
function NewsTable({ news, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const columns = useNewsColumns({ rowOffset: (news.current_page - 1) * news.per_page });
	const additionalColumns = useNewsAdditionalColumns({
		onEdit,
		onDelete
	});
	const { numberFormat } = useSystemFormat();
	const sortStatus = {
		columnAccessor: {
			updatedAt: "updated_at",
			createdAt: "created_at",
			publishedAt: "published_at",
			priorityLevel: "priority_level",
			viewCount: "view_count",
			categoryId: "category_id"
		}[filters.sortBy] ?? filters.sortBy,
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: news.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-news-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeNews.emptyTempleNewsTitle"),
		emptyDescription: t("templeNews.emptyTempleNewsDescription"),
		search: {
			value: search,
			label: t("templeNews.search"),
			placeholder: t("templeNews.placeholderSearch"),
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
			page: news.current_page,
			onPageChange,
			totalRecords: news.total,
			recordsPerPage: news.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			recordsPerPageLabel: t("templeNews.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeNews.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-news/components/TempleNewsStats.tsx
function TempleNewsStats({ locale, totalNews, totalActive, totalHidden, totalDeleted }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalNews,
		totalActive,
		totalHidden,
		totalDeleted,
		labels: {
			total: t("templeNews.totalNews"),
			active: t("templeNews.activeCount"),
			hidden: t("templeNews.hiddenCount"),
			deleted: t("templeNews.deletedCount")
		}
	});
}
// resources/js/pages/admin/temple-news/index.tsx
function TempleNewsIndex({ news, totalNews, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const index = useTempleNews({
		filters,
		indexUrl: urls.index,
		currentPage: news.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.newsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNewsTitle"),
					description: t("pageHeader.templeNewsDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeNews") }],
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
				/* @__PURE__ */ jsx(TempleNewsStats, {
					locale,
					totalNews,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(NewsTable, {
						news,
						filters,
						locale,
						search: index.search,
						fetching: index.fetching,
						hasActiveFilters: index.hasActiveFilters,
						onSearchChange: index.setSearch,
						onSearch: index.searchNews,
						onClearFilters: index.resetFilters,
						onSortChange: index.changeSort,
						onPageChange: (page) => index.visitIndex({ page }),
						onRecordsPerPageChange: index.changeRecordsPerPage,
						onEdit: index.navigateToDetail,
						onDelete: index.navigateToDelete
					})
				})
			]
		})
	});
}
export { TempleNewsIndex as default };

//# sourceMappingURL=temple-news-Deev4NQh.js.map