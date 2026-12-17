import { router, usePage } from "@inertiajs/react";
import { Avatar, Group, Stack } from "@mantine/core";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { useMemo, useState } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
// resources/js/features/admin/monastic/components/MonasticStats.tsx
function MonasticStats({ locale, totalRecords, totalCurrent, totalHidden, totalDeletedData }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalRecords,
		totalActive: totalCurrent,
		totalHidden,
		totalDeleted: totalDeletedData,
		labels: {
			total: t("monastic.stats.total"),
			active: t("monastic.stats.current"),
			hidden: t("monastic.stats.hidden"),
			deleted: t("monastic.stats.deleted")
		}
	});
}
// resources/js/features/admin/monastic/hooks/useMonasticAdditionalColumns.tsx
function useMonasticAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "rank_title",
			title: t("monastic.table.rankTitle"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.rank_title || "—"
		},
		{
			accessor: "role_at_temple",
			title: t("monastic.table.roleAtTemple"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (row) => row.role_at_temple || "—"
		},
		{
			accessor: "display_order",
			title: t("monastic.table.displayOrder"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 100,
			textAlign: "center"
		},
		{
			accessor: "han_nom_name",
			title: t("monastic.hanNomName"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.han_nom_name || "—"
		},
		{
			accessor: "lineage_sect",
			title: t("monastic.lineageSect"),
			toggleable: true,
			defaultToggle: false,
			width: 160,
			render: (row) => row.lineage_sect || "—"
		},
		{
			accessor: "teacher_name",
			title: t("monastic.teacherName"),
			toggleable: true,
			defaultToggle: false,
			width: 180,
			render: (row) => row.teacher_name || "—"
		},
		{
			accessor: "education_level",
			title: t("monastic.educationLevel"),
			toggleable: true,
			defaultToggle: false,
			width: 180,
			render: (row) => row.education_level || "—"
		},
		{
			accessor: "ordination_date",
			title: t("monastic.ordinationDate"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.ordination_date || "—"
		},
		{
			accessor: "precept_date",
			title: t("monastic.preceptDate"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.precept_date || "—"
		},
		{
			accessor: "is_deceased",
			title: t("monastic.isDeceased"),
			toggleable: true,
			defaultToggle: false,
			width: 130,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.is_deceased ? "inactive" : "active",
				labels: {
					active: t("monastic.statuses.active"),
					inactive: t("monastic.statuses.deceased")
				}
			})
		},
		{
			accessor: "date_of_death",
			title: t("monastic.dateOfDeath"),
			toggleable: true,
			defaultToggle: false,
			width: 120,
			render: (row) => row.date_of_death ?? "—"
		},
		{
			accessor: "created_at",
			title: t("monastic.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.created_at || "—"
		},
		{
			accessor: "created_name",
			title: t("monastic.table.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("monastic.table.updatedAt"),
			sortable: true,
			toggleable: true,
			width: 165,
			render: (row) => row.updated_at || "—"
		},
		{
			accessor: "updated_name",
			title: t("monastic.table.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("monastic.table.actions"),
			width: 100,
			textAlign: "right",
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "flex-end",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "blue",
						onClick: () => router.visit(row.detail_url),
						"aria-label": t("actions.edit"),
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
// resources/js/features/admin/monastic/hooks/useMonasticColumns.tsx
function resolveAvatarUrl(path) {
	if (!path) return;
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function useMonasticColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "index",
			title: t("monastic.table.index"),
			width: 68,
			textAlign: "center",
			toggleable: false,
			render: (_row, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "dharma_name",
			title: t("monastic.table.dharmaName"),
			sortable: true,
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsxs(Group, {
				gap: "sm",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(Avatar, {
					src: resolveAvatarUrl(row.avatar),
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
			accessor: "gender",
			title: t("monastic.table.gender"),
			sortable: true,
			width: 100,
			render: (row) => row.gender_label
		},
		{
			accessor: "is_current",
			title: t("monastic.table.residenceStatus"),
			sortable: true,
			width: 120,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.is_current ? "active" : "inactive",
				labels: {
					active: t("monastic.statuses.current"),
					inactive: t("monastic.statuses.transferred")
				}
			})
		},
		{
			accessor: "is_published",
			title: t("monastic.table.publicationStatus"),
			sortable: true,
			width: 120,
			render: (row) => /* @__PURE__ */ jsx(StatusBadge, {
				status: row.is_published ? "published" : "inactive",
				labels: {
					published: t("monastic.statuses.published"),
					inactive: t("monastic.statuses.hidden")
				}
			})
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/monastic/components/MonasticTable.tsx
var QUERY_TO_SORT_ACCESSOR = {
	dharmaName: "dharma_name",
	dharma_name: "dharma_name",
	fullName: "full_name",
	full_name: "full_name",
	gender: "gender",
	rankTitle: "rank_title",
	rank_title: "rank_title",
	roleAtTemple: "role_at_temple",
	role_at_temple: "role_at_temple",
	displayOrder: "display_order",
	display_order: "display_order",
	isCurrent: "is_current",
	is_current: "is_current",
	isPublished: "is_published",
	is_published: "is_published",
	createdAt: "created_at",
	created_at: "created_at",
	updatedAt: "updated_at",
	updated_at: "updated_at"
};
var SORT_ACCESSOR_TO_QUERY = {
	dharma_name: "dharmaName",
	full_name: "fullName",
	gender: "gender",
	rank_title: "rankTitle",
	role_at_temple: "roleAtTemple",
	display_order: "displayOrder",
	is_current: "isCurrent",
	is_published: "isPublished",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
function MonasticTable({ monastics, filters, locale: _locale, indexUrl }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? monastics.per_page ?? 10;
	const page = filters.page ?? monastics.current_page ?? 1;
	const [searchInput, setSearchInput] = useState(filters.search ?? "");
	const sortBy = QUERY_TO_SORT_ACCESSOR[filters.sortBy ?? "updatedAt"] ?? "updated_at";
	const sortDir = filters.sortDir === "asc" ? "asc" : "desc";
	const columns = useMonasticColumns({
		page,
		perPage
	});
	const additionalColumns = useMonasticAdditionalColumns();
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
		storeColumnsKey: "admin-monastics-columns-v7",
		records: monastics.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		emptyTitle: t("monastic.table.emptyTitle"),
		emptyDescription: t("monastic.table.emptyDescription"),
		search: {
			value: searchInput,
			label: t("monastic.table.search"),
			placeholder: t("monastic.table.placeholderSearch"),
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
			page: monastics.current_page,
			onPageChange: (nextPage) => visitWithFilters({ page: nextPage }),
			totalRecords: monastics.total,
			recordsPerPage: monastics.per_page,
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
// resources/js/pages/admin/monastic/index.tsx
function MonasticIndex({ monastics, totalRecords, totalCurrent, totalHidden, totalDeletedData, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.monastics"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.monasticTitle"),
					description: t("pageHeader.monasticDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.monastics") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						children: t("actions.create")
					}) : null
				}),
				/* @__PURE__ */ jsx(MonasticStats, {
					locale,
					totalRecords,
					totalCurrent,
					totalHidden,
					totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(MonasticTable, {
						monastics,
						filters,
						locale,
						indexUrl: urls.index
					})
				})
			]
		})
	});
}
export { MonasticIndex as default };

//# sourceMappingURL=monastic-c5rP2_-G.js.map