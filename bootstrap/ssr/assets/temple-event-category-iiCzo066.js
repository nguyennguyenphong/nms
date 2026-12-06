import { router, usePage } from "@inertiajs/react";
import { Group, SimpleGrid, Stack } from "@mantine/core";
import { useEffect, useMemo, useState } from "react";
import { c as useTranslation, i as Icon, s as SectionCard } from "./LanguageSwitcher-CIyrQJ6w.js";
import { t as AppActionIcon } from "./AppActionIcon-BsPu5myP.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-CgifPTvV.js";
import { n as StatusBadge, t as StatCard } from "./StatCard-KcjJpSRp.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as DataTable } from "./DataTable-3toXWNTi.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
// resources/js/features/admin/temple-event-category/components/createEventCategoryColumns.tsx
function createEventCategoryColumns() {
	const { t } = useTranslation();
	return [{
		accessor: "index",
		title: t("templeEventCategory.index"),
		sortable: true,
		toggleable: false,
		render: (_category, index) => index + 1
	}, {
		accessor: "event_category_name",
		title: t("templeEventCategory.templeEventCategoryName"),
		sortable: true,
		toggleable: false,
		render: (category) => category.event_category_name
	}];
}
function createEventCategoryAdditionalColumns() {
	const { t } = useTranslation();
	return [
		{
			accessor: "slug",
			title: t("templeEventCategory.slug"),
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "display_order",
			title: t("templeEventCategory.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: t("templeEventCategory.active"),
			sortable: true,
			toggleable: true,
			render: (category) => /* @__PURE__ */ jsx(StatusBadge, {
				status: category.is_active ? "active" : "inactive",
				labels: {
					active: t("stats.active"),
					inactive: t("stats.hidden")
				}
			})
		},
		{
			accessor: "created_at",
			title: t("templeEventCategory.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at_formatted
		},
		{
			accessor: "created_name",
			title: t("templeEventCategory.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeEventCategory.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at_formatted
		},
		{
			accessor: "updated_name",
			title: t("templeEventCategory.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeEventCategory.actions"),
			textAlign: "right",
			toggleable: false,
			render: (category) => /* @__PURE__ */ jsxs(Group, {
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
						onClick: () => router.visit(category.detail_url),
						"aria-label": `${t("actions.edit")}: ${category.event_category_name}`,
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
						title: t("actions.delete"),
						onClick: () => router.visit(category.delete_confirmation_url),
						color: "red",
						"aria-label": `${t("actions.delete")}: ${category.event_category_name}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
						})
					})
				})]
			})
		}
	];
}
// resources/js/features/admin/temple-event-category/components/EventCategoryTable.tsx
function EventCategoryTable({ categories, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const { t } = useTranslation();
	const columns = useMemo(() => createEventCategoryColumns(), []);
	const additionalColumns = useMemo(() => createEventCategoryAdditionalColumns(), []);
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const sortStatus = {
		columnAccessor: filters.sort_by,
		direction: filters.sort_dir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: categories.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-event-category-columns-v4",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeEventCategory.noRecordsFound"),
		emptyDescription: t("templeEventCategory.emptyDescription"),
		search: {
			value: search,
			label: t("templeEventCategory.search"),
			placeholder: t("templeEventCategory.placeholderSearch"),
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
			page: categories.current_page,
			onPageChange,
			totalRecords: categories.total,
			recordsPerPage: categories.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			recordsPerPageLabel: t("templeEventCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeEventCategory.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-event-category/components/TempleEventCategoryStats.tsx
function TempleEventCategoryStats({ locale, totalCategories, totalActive, totalHidden, totalDeleted }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			xs: 2,
			xl: 4
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeEventCategory.totalCategories"),
				value: totalCategories,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeEventCategory.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeEventCategory.hiddenCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeEventCategory.deletedCount"),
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
// resources/js/features/admin/temple-event-category/hooks/useTempleEventCategory.ts
var sortableColumns = /* @__PURE__ */ new Set([
	"event_category_name",
	"slug",
	"display_order",
	"is_active",
	"updated_at",
	"created_at"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useTempleEventCategory({ filters, indexUrl, currentPage }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.per_page));
	const [fetching, setFetching] = useState(false);
	useEffect(() => {
		setSearch(filters.search ?? "");
		setPerPage(String(filters.per_page));
	}, [filters.search, filters.per_page]);
	function visitIndex(overrides = {}, replace = false) {
		router.get(indexUrl, {
			search,
			sort_by: filters.sort_by,
			sort_dir: filters.sort_dir,
			per_page: Number(perPage),
			page: currentPage,
			...overrides
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}
	function searchCategories() {
		visitIndex({
			search,
			page: 1
		}, true);
	}
	function resetFilters() {
		setSearch("");
		setPerPage("10");
		visitIndex({
			search: "",
			sort_by: "updated_at",
			sort_dir: "desc",
			per_page: 10,
			page: 1
		}, true);
	}
	function changeSort(sortBy, direction) {
		if (!isSortableColumn(sortBy)) return;
		visitIndex({
			sort_by: sortBy,
			sort_dir: direction,
			page: 1
		});
	}
	function changeRecordsPerPage(value) {
		setPerPage(String(value));
		visitIndex({
			per_page: value,
			page: 1
		});
	}
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sort_by !== "updated_at" || filters.sort_dir !== "desc" || Number(perPage) !== 10,
		searchCategories,
		resetFilters,
		changeSort,
		changePage: (page) => visitIndex({ page }),
		changeRecordsPerPage
	};
}
// resources/js/pages/admin/temple-event-category/index.tsx
function EventCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useTempleEventCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.eventCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeEventCategoryTitle"),
					description: t("pageHeader.templeEventCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.eventCategories") }],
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
				/* @__PURE__ */ jsx(TempleEventCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(EventCategoryTable, {
						categories,
						filters,
						locale,
						search: index.search,
						fetching: index.fetching,
						hasActiveFilters: index.hasActiveFilters,
						onSearchChange: index.setSearch,
						onSearch: index.searchCategories,
						onClearFilters: index.resetFilters,
						onSortChange: index.changeSort,
						onPageChange: index.changePage,
						onRecordsPerPageChange: index.changeRecordsPerPage
					})
				})
			]
		})
	});
}
export { EventCategoryIndex as default };

//# sourceMappingURL=temple-event-category-iiCzo066.js.map