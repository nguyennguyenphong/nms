import { router, usePage } from "@inertiajs/react";
import { Avatar, Group, Stack } from "@mantine/core";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-CQxhsHvo.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { useMemo, useState } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-wRLP_ofT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { t as DataTable } from "./DataTable-oQ2IE4rI.js";
// resources/js/features/admin/temple-abbot/components/AbbotStats.tsx
function AbbotStats({ locale, totalRecords, totalCurrent, totalHidden, totalDeletedData }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalRecords,
		totalActive: totalCurrent,
		totalHidden,
		totalDeleted: totalDeletedData,
		labels: {
			total: t("templeAbbot.stats.total"),
			active: t("templeAbbot.stats.current"),
			hidden: t("templeAbbot.stats.hidden"),
			deleted: t("templeAbbot.stats.deleted")
		}
	});
}
// resources/js/features/admin/temple-abbot/hooks/useAbbotAdditionalColumns.tsx
function useAbbotAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "han_nom_name",
			title: t("templeAbbot.hanNomName"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.han_nom_name || "—"
		},
		{
			accessor: "date_of_birth",
			title: t("templeAbbot.dateOfBirth"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 110,
			render: (row) => row.date_of_birth ?? "—"
		},
		{
			accessor: "ordination_year",
			title: t("templeAbbot.ordinationYear"),
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => row.ordination_year ?? "—"
		},
		{
			accessor: "date_of_death",
			title: t("templeAbbot.dateOfDeath"),
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => row.date_of_death ?? "—"
		},
		{
			accessor: "lineage_sect",
			title: t("templeAbbot.lineageSect"),
			toggleable: true,
			defaultToggle: false,
			width: 160,
			render: (row) => row.lineage_sect || "—"
		},
		{
			accessor: "teacher_name",
			title: t("templeAbbot.teacherName"),
			toggleable: true,
			defaultToggle: false,
			width: 180,
			render: (row) => row.teacher_name || "—"
		},
		{
			accessor: "home_town",
			title: t("templeAbbot.homeTown"),
			toggleable: true,
			defaultToggle: false,
			width: 160,
			render: (row) => row.home_town || "—"
		},
		{
			accessor: "education",
			title: t("templeAbbot.education"),
			toggleable: true,
			defaultToggle: false,
			width: 180,
			render: (row) => row.education || "—"
		},
		{
			accessor: "display_order",
			title: t("templeAbbot.table.displayOrder"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 100,
			textAlign: "center"
		},
		{
			accessor: "created_at",
			title: t("templeAbbot.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.created_at || "—"
		},
		{
			accessor: "created_name",
			title: t("templeAbbot.table.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeAbbot.table.updatedAt"),
			sortable: true,
			toggleable: true,
			width: 165,
			render: (row) => row.updated_at || "—"
		},
		{
			accessor: "updated_name",
			title: t("templeAbbot.table.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeAbbot.table.actions"),
			width: 100,
			textAlign: "right",
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "flex-end",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.view"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "blue",
						onClick: () => router.visit(row.edit_url),
						"aria-label": t("actions.view"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "eye",
							size: 16
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						onClick: () => router.visit(row.delete_confirmation_url),
						"aria-label": t("actions.delete"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				})]
			})
		}
	], [t]);
}
// resources/js/features/admin/temple-abbot/hooks/useAbbotColumns.tsx
function resolveAvatarUrl(path) {
	if (!path) return;
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function useAbbotColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "index",
			title: t("templeAbbot.table.index"),
			width: 68,
			textAlign: "center",
			toggleable: false,
			render: (_row, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "dharma_name",
			title: t("templeAbbot.table.dharmaName"),
			sortable: true,
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsxs(Group, {
				gap: "sm",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(Avatar, {
					src: resolveAvatarUrl(row.avatar_abbot ?? row.avatar),
					alt: row.dharma_name,
					radius: "xl",
					size: "md",
					children: row.dharma_name.slice(0, 2).toUpperCase()
				}), /* @__PURE__ */ jsxs(Stack, {
					gap: 2,
					miw: 0,
					children: [/* @__PURE__ */ jsx(AppText, {
						fw: 600,
						size: "sm",
						truncate: true,
						children: row.dharma_name
					}), row.full_name && /* @__PURE__ */ jsx(AppText, {
						size: "xs",
						c: "dimmed",
						truncate: true,
						children: row.full_name
					})]
				})]
			})
		},
		{
			accessor: "tenure",
			title: t("templeAbbot.table.tenure"),
			sortable: true,
			width: 150,
			render: (row) => row.tenure || "—"
		},
		{
			accessor: "is_current",
			title: t("templeAbbot.table.isCurrent"),
			sortable: true,
			width: 120,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.is_current ? "active" : "inactive",
				labels: {
					active: t("templeAbbot.statuses.current"),
					inactive: t("templeAbbot.statuses.former")
				}
			})
		},
		{
			accessor: "is_published",
			title: t("templeAbbot.table.isPublished"),
			sortable: true,
			width: 120,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.is_published ? "published" : "inactive",
				labels: {
					published: t("templeAbbot.statuses.published"),
					inactive: t("templeAbbot.statuses.hidden")
				}
			})
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/temple-abbot/components/AbbotTable.tsx
var QUERY_TO_SORT_ACCESSOR = {
	dharmaName: "dharma_name",
	dharma_name: "dharma_name",
	fullName: "full_name",
	full_name: "full_name",
	dateOfBirth: "date_of_birth",
	date_of_birth: "date_of_birth",
	tenure: "tenure",
	tenureStartYear: "tenure_start_year",
	tenure_start_year: "tenure_start_year",
	isCurrent: "is_current",
	is_current: "is_current",
	isPublished: "is_published",
	is_published: "is_published",
	displayOrder: "display_order",
	display_order: "display_order",
	createdAt: "created_at",
	created_at: "created_at",
	updatedAt: "updated_at",
	updated_at: "updated_at"
};
var SORT_ACCESSOR_TO_QUERY = {
	dharma_name: "dharmaName",
	full_name: "fullName",
	date_of_birth: "dateOfBirth",
	tenure: "tenure",
	tenure_start_year: "tenureStartYear",
	is_current: "isCurrent",
	is_published: "isPublished",
	display_order: "displayOrder",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
function AbbotTable({ abbots, filters, locale, indexUrl }) {
	const { t } = useTranslation();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const perPage = filters.perPage ?? abbots.per_page ?? 10;
	const page = filters.page ?? abbots.current_page ?? 1;
	const [searchInput, setSearchInput] = useState(filters.search ?? "");
	const sortBy = QUERY_TO_SORT_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at";
	const sortDir = filters.sortDir === "asc" ? "asc" : "desc";
	const columns = useAbbotColumns({
		page,
		perPage
	});
	const additionalColumns = useAbbotAdditionalColumns();
	const visitWithFilters = (next) => {
		const mergedSearch = next.search !== void 0 ? next.search : filters.search ?? "";
		const mergedSortBy = next.sortBy ?? SORT_ACCESSOR_TO_QUERY[sortBy] ?? "updatedAt";
		const mergedSortDir = next.sortDir ?? sortDir;
		const mergedPerPage = next.perPage ?? perPage;
		const mergedPage = next.page ?? 1;
		router.get(indexUrl, {
			...mergedSearch ? { search: mergedSearch } : {},
			sortBy: mergedSortBy,
			sortDir: mergedSortDir,
			perPage: mergedPerPage,
			page: mergedPage
		}, {
			preserveState: true,
			preserveScroll: true,
			replace: true
		});
	};
	const sortStatus = {
		columnAccessor: sortBy,
		direction: sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-temple-abbots-columns-v1",
		records: abbots.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		emptyTitle: t("templeAbbot.table.emptyTitle"),
		emptyDescription: t("templeAbbot.table.emptyDescription"),
		search: {
			value: searchInput,
			label: t("templeAbbot.table.search"),
			placeholder: t("templeAbbot.table.placeholderSearch"),
			buttonLabel: t("actions.search"),
			onChange: setSearchInput,
			onSearch: () => visitWithFilters({
				search: searchInput.trim(),
				page: 1
			})
		},
		hasActiveFilters: Boolean(filters.search),
		clearFiltersLabel: t("actions.resetFilters"),
		onClearFilters: () => {
			setSearchInput("");
			visitWithFilters({
				search: "",
				page: 1
			});
		},
		columnVisibility: {
			label: t("actions.columnVisibility"),
			resetLabel: t("actions.resetColumns"),
			columns: additionalColumns
		},
		sortStatus,
		onSortStatusChange: (status) => {
			const accessor = status.sortKey ?? status.columnAccessor;
			if (typeof accessor === "string") visitWithFilters({
				sortBy: SORT_ACCESSOR_TO_QUERY[accessor] ?? "updatedAt",
				sortDir: status.direction,
				page: 1
			});
		},
		pagination: {
			page: abbots.current_page,
			onPageChange: (nextPage) => visitWithFilters({ page: nextPage }),
			totalRecords: abbots.total,
			recordsPerPage: abbots.per_page,
			onRecordsPerPageChange: (nextPerPage) => visitWithFilters({
				perPage: nextPerPage,
				page: 1
			}),
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
// resources/js/pages/admin/temple-abbot/index.tsx
function TempleAbbotIndex({ abbots, totalRecords, totalCurrent, totalHidden, totalDeletedData, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.abbotsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeAbbotTitle"),
					description: t("pageHeader.templeAbbotDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeAbbots") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						children: t("actions.create")
					}) : null
				}),
				/* @__PURE__ */ jsx(AbbotStats, {
					locale,
					totalRecords,
					totalCurrent,
					totalHidden,
					totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(AbbotTable, {
						abbots,
						filters,
						locale,
						indexUrl: urls.index
					})
				})
			]
		})
	});
}
export { TempleAbbotIndex as default };

//# sourceMappingURL=temple-abbot-DSZzTwvU.js.map