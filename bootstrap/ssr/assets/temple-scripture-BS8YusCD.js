import { router, usePage } from "@inertiajs/react";
import { SimpleGrid, Stack } from "@mantine/core";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { i as useScriptureAdditionalColumns, r as useScriptureColumns, t as useTempleScripture } from "./hooks-zct2jlIr.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/temple-scripture/components/ScriptureTable.tsx
function ScriptureTable({ scriptures, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useScriptureColumns();
	const additionalColumns = useScriptureAdditionalColumns();
	const { numberFormat } = useSystemFormat();
	const { t } = useTranslation();
	const sortStatus = {
		columnAccessor: filters.sort_by,
		direction: filters.sort_dir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: scriptures.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-scripture-columns-v2",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeScripture.noRecordsFound"),
		emptyDescription: t("templeScripture.emptyDescription"),
		search: {
			value: search,
			label: t("templeScripture.search"),
			placeholder: t("templeScripture.placeholderSearch"),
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
			page: scriptures.current_page,
			onPageChange,
			totalRecords: scriptures.total,
			recordsPerPage: scriptures.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			recordsPerPageLabel: t("templeScripture.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeScripture.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-scripture/components/TempleScriptureStats.tsx
function TempleScriptureStats({ stats }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 2,
			lg: 5
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScripture.totalScriptures"),
				value: stats.total,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "book",
					size: 20
				}),
				color: "blue"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScripture.publicCount"),
				value: stats.active,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				color: "teal"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScripture.hiddenCount"),
				value: stats.hidden,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				color: "gray"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScripture.deletedCount"),
				value: stats.deleted,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "trash",
					size: 20
				}),
				color: "red"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScripture.totalDownloads"),
				value: stats.totalDownloads,
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "download",
					size: 20
				}),
				color: "indigo"
			})
		]
	});
}
// resources/js/pages/admin/temple-scripture/index.tsx
function TempleScriptureIndex({ scriptures, stats, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchScriptures, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useTempleScripture({
		filters,
		indexUrl: urls.index,
		currentPage: scriptures.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.scripturesList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("templeScripture.pageTitle"),
					description: t("templeScripture.pageDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("templeScripture.breadcrumb") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(TempleScriptureStats, { stats }),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(ScriptureTable, {
						scriptures,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: () => searchScriptures(),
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
export { TempleScriptureIndex as default };

//# sourceMappingURL=temple-scripture-BS8YusCD.js.map