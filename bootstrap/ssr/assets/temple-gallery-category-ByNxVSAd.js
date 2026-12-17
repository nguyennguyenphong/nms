import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { i as useGalleryCategoryAdditionalColumns, n as QUERY_TO_SORT_ACCESSOR, r as useGalleryCategoryColumns, t as useTempleGalleryCategory } from "./hooks-hDCGo4Qh.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { n as PER_PAGE_OPTIONS } from "./useCategoryIndex-DyydAyMa.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
// resources/js/features/admin/temple-gallery-category/components/GalleryCategoryTable.tsx
function GalleryCategoryTable({ categories, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const rowOffset = (categories.current_page - 1) * categories.per_page;
	const columns = useGalleryCategoryColumns({ rowOffset });
	const additionalColumns = useGalleryCategoryAdditionalColumns({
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
		storeColumnsKey: "admin-temple-gallery-category-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeGalleryCategory.noRecordsFound"),
		emptyDescription: t("templeGalleryCategory.emptyDescription"),
		search: {
			value: search,
			label: t("templeGalleryCategory.search"),
			placeholder: t("templeGalleryCategory.placeholderSearch"),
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
			recordsPerPageLabel: t("templeGalleryCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeGalleryCategory.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-gallery-category/components/TempleGalleryCategoryStats.tsx
function TempleGalleryCategoryStats(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		...props,
		labels: {
			total: t("templeGalleryCategory.totalCategories"),
			active: t("templeGalleryCategory.activeCount"),
			hidden: t("templeGalleryCategory.hiddenCount"),
			deleted: t("templeGalleryCategory.deletedCount")
		}
	});
}
// resources/js/pages/admin/temple-gallery-category/index.tsx
function GalleryCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useTempleGalleryCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.galleryCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeGalleryCategoryTitle"),
					description: t("pageHeader.templeGalleryCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.galleryCategories") }],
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
				/* @__PURE__ */ jsx(TempleGalleryCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(GalleryCategoryTable, {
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
export { GalleryCategoryIndex as default };

//# sourceMappingURL=temple-gallery-category-ByNxVSAd.js.map