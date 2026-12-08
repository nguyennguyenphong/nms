import { router, usePage } from "@inertiajs/react";
import { SimpleGrid, Stack } from "@mantine/core";
import { useMemo } from "react";
import { a as useEventCategoryAdditionalColumns, i as useEventCategoryColumns, n as PER_PAGE_OPTIONS, r as QUERY_TO_SORT_ACCESSOR, t as useTempleEventCategory } from "./hooks-Dglb1y4k.js";
import { n as useTranslation } from "../ssr.js";
import { t as DataTable } from "./DataTable-DFdJqJnJ.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-CXnGGUly.js";
import { t as StatCard } from "./StatCard-BYo3gcfL.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-TL90jl2X.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
// resources/js/features/admin/temple-event-category/components/EventCategoryTable.tsx
function EventCategoryTable({ categories, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const rowOffset = (categories.current_page - 1) * categories.per_page;
	const columns = useEventCategoryColumns({ rowOffset });
	const additionalColumns = useEventCategoryAdditionalColumns({
		onEdit,
		onDelete
	});
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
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
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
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
						onRecordsPerPageChange: index.changeRecordsPerPage,
						onEdit: index.navigateToDetail,
						onDelete: index.navigateToDelete
					})
				})
			]
		})
	});
}
export { EventCategoryIndex as default };

//# sourceMappingURL=temple-event-category-isEf5N7z.js.map