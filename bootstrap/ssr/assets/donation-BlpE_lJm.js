import { router, usePage } from "@inertiajs/react";
import { Group, SimpleGrid, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { a as PER_PAGE_OPTIONS, i as useDonation, n as useDonationColumns, o as QUERY_TO_SORT_ACCESSOR, r as useDonationAdditionalColumns } from "./hooks-1Q9RKqSu.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/donation/components/DonationStats.tsx
function DonationStats({ stats }) {
	const { t } = useTranslation();
	const { formatCurrency } = useSystemFormat();
	const formattedAmount = formatCurrency(stats.totalConfirmedAmount);
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 2,
			lg: 4
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donation.totalDonations"),
				value: stats.total,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "heart",
					size: 20
				}),
				color: "blue"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donation.confirmedCount"),
				value: stats.confirmed,
				description: `${t("donation.totalConfirmedAmount")}: ${formattedAmount}`,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "check",
					size: 20
				}),
				color: "teal"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donation.pendingCount"),
				value: stats.pending,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "clock",
					size: 20
				}),
				color: "yellow"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("donation.deletedCount"),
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
// resources/js/features/admin/donation/components/DonationTable.tsx
function DonationTable({ donations, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const { t } = useTranslation();
	const rowOffset = (donations.current_page - 1) * donations.per_page;
	const columns = useDonationColumns(rowOffset);
	const additionalColumns = useDonationAdditionalColumns(locale);
	const { numberFormat } = useSystemFormat();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: donations.data,
		idAccessor: "id",
		storeColumnsKey: "admin-donation-columns-v4",
		minWidth: 720,
		fetching,
		emptyTitle: t("donation.noRecordsFound"),
		emptyDescription: t("donation.emptyDescription"),
		search: {
			value: search,
			label: t("donation.search"),
			placeholder: t("donation.placeholderSearch"),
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
			page: donations.current_page,
			onPageChange,
			totalRecords: donations.total,
			recordsPerPage: donations.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			recordsPerPageLabel: t("donation.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("donation.countLabel")}`
		}
	});
}
// resources/js/pages/admin/donation/index.tsx
function DonationIndex({ donations, stats, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchDonations, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useDonation({
		filters,
		indexUrl: urls.index,
		currentPage: donations.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.donationsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.donationTitle"),
					description: t("pageHeader.donationDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.donations") }],
					actions: /* @__PURE__ */ jsx(Group, {
						gap: "xs",
						children: /* @__PURE__ */ jsx(AppButton, {
							onClick: () => router.visit(urls.create),
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "plus",
								size: 17
							}),
							children: t("actions.create")
						})
					})
				}),
				/* @__PURE__ */ jsx(DonationStats, {
					stats,
					locale
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(DonationTable, {
						donations,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: searchDonations,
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
export { DonationIndex as default };

//# sourceMappingURL=donation-BlpE_lJm.js.map