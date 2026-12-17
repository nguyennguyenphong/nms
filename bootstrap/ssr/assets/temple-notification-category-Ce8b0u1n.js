import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { a as useNotificationCategoryAdditionalColumns, i as useNotificationCategoryColumns, n as PER_PAGE_OPTIONS, r as QUERY_TO_SORT_ACCESSOR, t as useTempleNotificationCategory } from "./hooks-BHG2qvgP.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
// resources/js/features/admin/temple-notification-category/components/NotificationCategoryTable.tsx
function NotificationCategoryTable({ categories, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const rowOffset = (categories.current_page - 1) * categories.per_page;
	const columns = useNotificationCategoryColumns({ rowOffset });
	const additionalColumns = useNotificationCategoryAdditionalColumns({
		onEdit,
		onDelete
	});
	const { numberFormat } = useSystemFormat();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: categories.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-notification-category-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeNotificationCategory.noRecordsFound"),
		emptyDescription: t("templeNotificationCategory.emptyDescription"),
		search: {
			value: search,
			label: t("templeNotificationCategory.search"),
			placeholder: t("templeNotificationCategory.placeholderSearch"),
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
			recordsPerPageLabel: t("templeNotificationCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeNotificationCategory.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-notification-category/components/TempleNotificationCategoryStats.tsx
function TempleNotificationCategoryStats(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		...props,
		labels: {
			total: t("templeNotificationCategory.totalCategories"),
			active: t("templeNotificationCategory.activeCount"),
			hidden: t("templeNotificationCategory.hiddenCount"),
			deleted: t("templeNotificationCategory.deletedCount")
		}
	});
}
// resources/js/pages/admin/temple-notification-category/index.tsx
function NotificationCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useTempleNotificationCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.notificationsCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationCategoryTitle"),
					description: t("pageHeader.templeNotificationCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.notificationCategories") }],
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
				/* @__PURE__ */ jsx(TempleNotificationCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(NotificationCategoryTable, {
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
export { NotificationCategoryIndex as default };

//# sourceMappingURL=temple-notification-category-Ce8b0u1n.js.map