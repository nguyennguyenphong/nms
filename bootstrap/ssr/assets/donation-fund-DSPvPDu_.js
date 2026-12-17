import { router, usePage } from "@inertiajs/react";
import { SimpleGrid, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { a as PER_PAGE_OPTIONS, i as useDonationFund, n as useFundColumns, o as QUERY_TO_SORT_ACCESSOR, r as useFundAdditionalColumns } from "./hooks-DWiucCpD.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/donation-fund/components/DonationFundStats.tsx
function DonationFundStats({ stats }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 2,
			lg: 4
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donationFund.totalFunds"),
				value: stats.total,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				}),
				color: "blue"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donationFund.activeCount"),
				value: stats.active,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				color: "teal"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donationFund.hiddenCount"),
				value: stats.hidden,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				color: "gray"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donationFund.deletedCount"),
				value: stats.deleted,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "trash",
					size: 20
				}),
				color: "red"
			})
		]
	});
}
// resources/js/features/admin/donation-fund/components/FundTable.tsx
function FundTable({ funds, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useFundColumns();
	const additionalColumns = useFundAdditionalColumns(locale);
	const { numberFormat } = useSystemFormat();
	const { t } = useTranslation();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: funds.data,
		idAccessor: "id",
		storeColumnsKey: "admin-donation-fund-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("donationFund.noRecordsFound"),
		emptyDescription: t("donationFund.emptyDescription"),
		search: {
			value: search,
			label: t("donationFund.search"),
			placeholder: t("donationFund.placeholderSearch"),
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
			page: funds.current_page,
			onPageChange,
			totalRecords: funds.total,
			recordsPerPage: funds.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			recordsPerPageLabel: t("donationFund.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("donationFund.countLabel")}`
		}
	});
}
// resources/js/pages/admin/donation-fund/index.tsx
function DonationFundIndex({ funds, stats, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchFunds, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useDonationFund({
		filters,
		indexUrl: urls.index,
		currentPage: funds.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.donationFundsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.donationFundTitle"),
					description: t("pageHeader.donationFundDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.donationFunds") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(DonationFundStats, { stats }),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(FundTable, {
						funds,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: searchFunds,
						onClearFilters: resetFilters,
						onSortChange: changeSort,
						onPageChange: (page) => visitIndex({ page }),
						onRecordsPerPageChange: changeRecordsPerPage
					})
				})
			]
		})
	});
}
export { DonationFundIndex as default };

//# sourceMappingURL=donation-fund-DSPvPDu_.js.map