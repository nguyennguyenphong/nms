import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Badge, Group, SimpleGrid, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { useCallback, useState } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
// resources/js/features/admin/charity-activity/components/CharityActivityStats.tsx
function CharityActivityStats({ totalActivities, totalActive, totalHidden, totalDeleted }) {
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
				label: t("charityActivity.totalActivities"),
				value: totalActivities,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "heart",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("charityActivity.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("charityActivity.hiddenCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("charityActivity.deletedCount"),
				value: totalDeleted,
				color: "red",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "trash",
					size: 20
				})
			})
		]
	});
}
// resources/js/features/admin/charity-activity/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var SORT_ACCESSOR_TO_QUERY = {
	title: "title",
	slug: "slug",
	type: "type",
	status: "status",
	target_amount: "targetAmount",
	raised_amount: "raisedAmount",
	start_date: "startDate",
	end_date: "endDate",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	title: "title",
	slug: "slug",
	type: "type",
	status: "status",
	targetAmount: "target_amount",
	raisedAmount: "raised_amount",
	startDate: "start_date",
	endDate: "end_date",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
function isColumnAccessor(value) {
	return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
// resources/js/features/admin/charity-activity/hooks/useCharityActivity.ts
function useCharityActivity({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.perPage
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.perPage));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.perPage) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.perPage
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.perPage));
	}
	const visitIndex = useCallback((overrides = {}, replace = false) => {
		router.get(indexUrl, {
			search: overrides.search ?? search,
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
			perPage: overrides.perPage ?? Number(perPage),
			page: overrides.page ?? currentPage
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [
		indexUrl,
		search,
		filters.sortBy,
		filters.sortDir,
		perPage,
		currentPage
	]);
	const searchActivities = useCallback(() => {
		visitIndex({
			search: search.trim(),
			page: 1
		}, true);
	}, [visitIndex, search]);
	const resetFilters = useCallback(() => {
		setSearch("");
		setPerPage(String(10));
		visitIndex({
			search: "",
			sortBy: DEFAULT_SORT_BY,
			sortDir: DEFAULT_SORT_DIR,
			perPage: 10,
			page: 1
		}, true);
	}, [visitIndex]);
	const changeSort = useCallback((accessor, direction) => {
		if (!isColumnAccessor(accessor)) return;
		const sortBy = SORT_ACCESSOR_TO_QUERY[accessor];
		if (!sortBy) return;
		visitIndex({
			sortBy,
			sortDir: direction,
			page: 1
		});
	}, [visitIndex]);
	const changeRecordsPerPage = useCallback((value) => {
		setPerPage(String(value));
		visitIndex({
			perPage: value,
			page: 1
		});
	}, [visitIndex]);
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || filters.perPage !== 10,
		searchActivities,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/charity-activity/hooks/useCharityActivityColumns.ts
function useCharityActivityColumns(rowOffset = 0) {
	const { t } = useTranslation();
	return [{
		accessor: "index",
		title: t("charityActivity.index"),
		sortable: false,
		toggleable: false,
		render: (_activity, index) => rowOffset + index + 1
	}, {
		accessor: "title",
		title: t("charityActivity.title"),
		sortable: true,
		toggleable: false,
		render: (activity) => activity.title
	}];
}
// resources/js/features/admin/charity-activity/hooks/useCharityActivityAdditionalColumns.tsx
function useCharityActivityAdditionalColumns() {
	const { t } = useTranslation();
	const renderBooleanBadge = (value) => /* @__PURE__ */ jsx(StatusBadge, {
		status: value ? "active" : "inactive",
		labels: {
			active: t("actions.yes"),
			inactive: t("actions.no")
		}
	});
	return [
		{
			accessor: "fund_name",
			title: t("charityActivity.fund"),
			sortable: false,
			toggleable: true,
			render: (activity) => activity.fund_name && activity.fund_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: activity.fund_url,
				size: "sm",
				fw: 500,
				onClick: (e) => e.stopPropagation(),
				children: activity.fund_name
			}) : activity.fund_name || "—"
		},
		{
			accessor: "tags",
			title: t("charityActivity.tags"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => {
				const tags = activity.tags ?? [];
				if (tags.length === 0) return "—";
				return /* @__PURE__ */ jsx(Group, {
					gap: 4,
					wrap: "wrap",
					children: tags.map((tag) => /* @__PURE__ */ jsx(Badge, {
						size: "xs",
						variant: "light",
						color: "gray",
						children: tag.name
					}, tag.id))
				});
			}
		},
		{
			accessor: "slug",
			title: t("charityActivity.slug"),
			sortable: true,
			toggleable: true,
			render: (activity) => activity.slug || "—"
		},
		{
			accessor: "description",
			title: t("charityActivity.description"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => activity.description || "—"
		},
		{
			accessor: "type",
			title: t("charityActivity.type"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => {
				if (!activity.type) return "—";
				const key = `charityActivity.types.${activity.type}`;
				const translated = t(key);
				return translated !== key ? translated : activity.type_label || activity.type;
			}
		},
		{
			accessor: "address",
			title: t("charityActivity.address"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => activity.address || "—"
		},
		{
			accessor: "start_date",
			title: t("charityActivity.startDate"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => activity.start_date_formatted || "—"
		},
		{
			accessor: "end_date",
			title: t("charityActivity.endDate"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => activity.end_date_formatted || "—"
		},
		{
			accessor: "target_amount",
			title: t("charityActivity.targetAmount"),
			sortable: true,
			toggleable: true,
			render: (activity) => activity.target_amount_formatted
		},
		{
			accessor: "raised_amount",
			title: t("charityActivity.raisedAmount"),
			sortable: true,
			toggleable: true,
			render: (activity) => activity.raised_amount_formatted
		},
		{
			accessor: "is_public",
			title: t("templeEvent.isPublic"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.is_public)
		},
		{
			accessor: "is_featured",
			title: t("templeEvent.isFeatured"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.is_featured)
		},
		{
			accessor: "is_breaking",
			title: t("templeEvent.isBreaking"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.is_breaking)
		},
		{
			accessor: "is_repeated",
			title: t("templeEvent.isRepeated"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.is_repeated)
		},
		{
			accessor: "allow_comment",
			title: t("templeEvent.allowComment"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.allow_comment)
		},
		{
			accessor: "allow_share",
			title: t("templeEvent.allowShare"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.allow_share)
		},
		{
			accessor: "allow_download",
			title: t("templeEvent.allowDownload"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.allow_download)
		},
		{
			accessor: "allow_print",
			title: t("templeEvent.allowPrint"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => renderBooleanBadge(activity.allow_print)
		},
		{
			accessor: "status",
			title: t("charityActivity.status"),
			sortable: true,
			toggleable: true,
			render: (activity) => /* @__PURE__ */ jsx(StatusBadge, {
				status: activity.status,
				labels: {
					planned: t("charityActivity.statuses.planned"),
					ongoing: t("charityActivity.statuses.ongoing"),
					completed: t("charityActivity.statuses.completed"),
					cancelled: t("charityActivity.statuses.cancelled")
				}
			})
		},
		{
			accessor: "created_at",
			title: t("charityActivity.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => activity.created_at_formatted
		},
		{
			accessor: "created_name",
			title: t("charityActivity.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => activity.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("charityActivity.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (activity) => activity.updated_at_formatted
		},
		{
			accessor: "updated_name",
			title: t("charityActivity.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (activity) => activity.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("charityActivity.actions"),
			textAlign: "right",
			toggleable: false,
			render: (activity) => /* @__PURE__ */ jsxs(Group, {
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
						onClick: () => router.visit(activity.detail_url),
						"aria-label": `${t("actions.edit")}: ${activity.title}`,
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
						color: "red",
						title: t("actions.delete"),
						onClick: () => router.visit(activity.delete_confirmation_url),
						"aria-label": `${t("actions.delete")}: ${activity.title}`,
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
// resources/js/features/admin/charity-activity/components/CharityActivityTable.tsx
function CharityActivityTable({ activities, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useCharityActivityColumns((activities.current_page - 1) * activities.per_page);
	const additionalColumns = useCharityActivityAdditionalColumns();
	const { numberFormat } = useSystemFormat();
	const { t } = useTranslation();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: activities.data,
		idAccessor: "id",
		storeColumnsKey: "admin-charity-activity-columns-v2",
		minWidth: 720,
		fetching,
		emptyTitle: t("charityActivity.emptyTitle"),
		emptyDescription: t("charityActivity.emptyDescription"),
		search: {
			value: search,
			label: t("charityActivity.search"),
			placeholder: t("charityActivity.placeholderSearch"),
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
			page: activities.current_page,
			onPageChange,
			totalRecords: activities.total,
			recordsPerPage: activities.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			recordsPerPageLabel: t("charityActivity.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("charityActivity.countLabel")}`
		}
	});
}
// resources/js/pages/admin/charity-activity/index.tsx
function CharityActivityIndex({ activities, totalActivities, totalActive, totalHidden, totalDeleted, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchActivities, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useCharityActivity({
		filters,
		indexUrl: urls.index,
		currentPage: activities.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.charityActivitiesList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.charityActivityTitle"),
					description: t("pageHeader.charityActivityDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.charityActivity") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(CharityActivityStats, {
					totalActivities,
					totalActive,
					totalHidden,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(CharityActivityTable, {
						activities,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: searchActivities,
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
export { CharityActivityIndex as default };

//# sourceMappingURL=charity-activity-CMtlOLgX.js.map