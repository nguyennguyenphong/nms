import { router, usePage } from "@inertiajs/react";
import { SimpleGrid, Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/retreat-category-Blzu-1ym.js
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as StatCard } from "./StatCard-SNvM2-Mj.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { useMemo } from "react";
import { a as QUERY_TO_SORT_ACCESSOR, i as PER_PAGE_OPTIONS, n as useRetreatCategoryAdditionalColumns, r as useRetreatCategory, t as useRetreatCategoryColumns } from "./hooks-ChsfIyhc.js";
import { t as DataTable } from "./DataTable-yQ97VrJU.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
// resources/js/features/admin/retreat-category/components/RetreatCategoryStats.tsx
function RetreatCategoryStats({ locale, totalCategories, totalActive, totalHidden, totalDeleted }) {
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
				label: t("retreatCategory.totalCategories"),
				value: totalCategories,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreatCategory.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreatCategory.hiddenCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("retreatCategory.deletedCount"),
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
// resources/js/features/admin/retreat-category/components/RetreatCategoryTable.tsx
function RetreatCategoryTable({ categories, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
========
import { useMemo } from "react";
import { a as useEventCategoryAdditionalColumns, i as useEventCategoryColumns, n as PER_PAGE_OPTIONS, r as QUERY_TO_SORT_ACCESSOR, t as useTempleEventCategory } from "./hooks-CUurRHrT.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CG6MzSWd.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
import { t as StatCard } from "./StatCard-BpfwZm0D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
// resources/js/features/admin/temple-event-category/components/EventCategoryTable.tsx
function EventCategoryTable({ categories, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/temple-event-category-xEnjUWfL 2.js
	const { t } = useTranslation();
	const rowOffset = (categories.current_page - 1) * categories.per_page;
	const columns = useRetreatCategoryColumns({ rowOffset });
	const additionalColumns = useRetreatCategoryAdditionalColumns({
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
		storeColumnsKey: "admin-retreat-category-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("retreatCategory.noRecordsFound"),
		emptyDescription: t("retreatCategory.emptyDescription"),
		search: {
			value: search,
			label: t("retreatCategory.search"),
			placeholder: t("retreatCategory.placeholderSearch"),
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
			recordsPerPageLabel: t("retreatCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("retreatCategory.countLabel")}`
		}
	});
}
// resources/js/pages/admin/retreat-category/index.tsx
function RetreatCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useRetreatCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.retreatsCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.retreatCategoryTitle"),
					description: t("pageHeader.retreatCategoryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.retreatCategories") }],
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
				/* @__PURE__ */ jsx(RetreatCategoryStats, {
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(RetreatCategoryTable, {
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
export { RetreatCategoryIndex as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/retreat-category-Blzu-1ym.js
//# sourceMappingURL=retreat-category-Blzu-1ym.js.map
========
//# sourceMappingURL=temple-event-category-xEnjUWfL.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/temple-event-category-xEnjUWfL 2.js
