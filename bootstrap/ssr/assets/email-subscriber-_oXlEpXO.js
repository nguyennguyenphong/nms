import { router, usePage } from "@inertiajs/react";
import { Badge, Group, Stack } from "@mantine/core";
import { t as CategoryStatsGrid } from "./CategoryStatsGrid-DBVG0852.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { useCallback, useMemo, useState } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
// resources/js/features/admin/email-subscriber/components/EmailSubscriberStats.tsx
function EmailSubscriberStats({ locale, totalRecords, totalActive, totalPending, totalUnsubscribed }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(CategoryStatsGrid, {
		locale,
		totalCategories: totalRecords,
		totalActive,
		totalHidden: totalPending,
		totalDeleted: totalUnsubscribed,
		labels: {
			total: t("emailSubscriber.stats.total"),
			active: t("emailSubscriber.stats.active"),
			hidden: t("emailSubscriber.stats.pending"),
			deleted: t("emailSubscriber.stats.unsubscribed")
		}
	});
}
// resources/js/features/admin/email-subscriber/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	email: "email",
	name: "name",
	phone: "phone",
	subscription_type: "subscriptionType",
	subscriptionType: "subscriptionType",
	frequency: "frequency",
	status: "status",
	subscribed_at: "subscribedAt",
	subscribedAt: "subscribedAt",
	verified_at: "verifiedAt",
	verifiedAt: "verifiedAt",
	last_sent_at: "lastSentAt",
	lastSentAt: "lastSentAt",
	unsubscribed_at: "unsubscribedAt",
	unsubscribedAt: "unsubscribedAt",
	created_at: "createdAt",
	createdAt: "createdAt",
	updated_at: "updatedAt",
	updatedAt: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	email: "email",
	name: "name",
	phone: "phone",
	subscriptionType: "subscription_type",
	frequency: "frequency",
	status: "status",
	subscribedAt: "subscribed_at",
	verifiedAt: "verified_at",
	lastSentAt: "last_sent_at",
	unsubscribedAt: "unsubscribed_at",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/email-subscriber/hooks/useEmailSubscriber.ts
function useEmailSubscriber({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.perPage
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.perPage ?? 10));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.perPage) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.perPage
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.perPage ?? 10));
	}
	const visitIndex = useCallback((overrides = {}, replace = false) => {
		const nextSortBy = (overrides.sortBy ?? (filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : void 0)) || "updatedAt";
		router.get(indexUrl, {
			search: overrides.search ?? search,
			sortBy: nextSortBy,
			sortDir: overrides.sortDir ?? filters.sortDir ?? "desc",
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
	const searchSubscribers = useCallback(() => {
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
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || (filters.sortBy ?? "updatedAt") !== "updatedAt" || (filters.sortDir ?? "desc") !== "desc" || Number(perPage) !== 10,
		searchSubscribers,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/email-subscriber/hooks/useEmailSubscriberAdditionalColumns.tsx
var STATUS_COLORS = {
	active: "green",
	verified: "teal",
	pending: "yellow",
	unsubscribed: "gray"
};
function useEmailSubscriberAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "phone",
			title: t("emailSubscriber.table.phone"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.phone || "—"
		},
		{
			accessor: "subscription_type",
			title: t("emailSubscriber.table.subscriptionType"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (row) => {
				const types = (row.subscription_type || "").split(",").map((value) => value.trim()).filter(Boolean);
				if (types.length === 0) return "—";
				const labelMap = {
					all: t("templeNotificationCampaign.subscriptionTypes.all"),
					notifications: t("templeNotificationCampaign.subscriptionTypes.notifications"),
					events: t("templeNotificationCampaign.subscriptionTypes.events"),
					news: t("templeNotificationCampaign.subscriptionTypes.news"),
					dharma: t("templeNotificationCampaign.subscriptionTypes.dharma"),
					charity: t("templeNotificationCampaign.subscriptionTypes.charity"),
					weekly: t("templeNotificationCampaign.subscriptionTypes.weekly")
				};
				return /* @__PURE__ */ jsx(Group, {
					gap: 4,
					wrap: "wrap",
					children: types.map((type) => /* @__PURE__ */ jsx(Badge, {
						variant: type === "all" ? "light" : "dot",
						color: type === "all" ? "blue" : "teal",
						size: "xs",
						children: labelMap[type] ?? type
					}, type))
				});
			}
		},
		{
			accessor: "frequency",
			title: t("emailSubscriber.table.frequency"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => {
				if (row.frequency === "daily") return t("templeNotificationCampaign.subscriptionFrequencies.daily");
				if (row.frequency === "weekly") return t("templeNotificationCampaign.subscriptionFrequencies.weekly");
				if (row.frequency === "monthly") return t("templeNotificationCampaign.subscriptionFrequencies.monthly");
				return row.frequency || "—";
			}
		},
		{
			accessor: "status",
			title: t("emailSubscriber.table.status"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => {
				const labelMap = {
					active: t("emailSubscriber.statuses.active"),
					verified: t("emailSubscriber.statuses.verified"),
					pending: t("emailSubscriber.statuses.pending"),
					unsubscribed: t("emailSubscriber.statuses.unsubscribed")
				};
				return /* @__PURE__ */ jsx(Badge, {
					variant: "light",
					color: STATUS_COLORS[row.status] ?? "gray",
					size: "sm",
					children: labelMap[row.status] ?? row.status
				});
			}
		},
		{
			accessor: "subscribed_at",
			title: t("emailSubscriber.table.subscribedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.subscribed_at || "—"
		},
		{
			accessor: "verified_at",
			title: t("emailSubscriber.table.verifiedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.verified_at || "—"
		},
		{
			accessor: "last_sent_at",
			title: t("emailSubscriber.table.lastSentAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.last_sent_at || "—"
		},
		{
			accessor: "unsubscribed_at",
			title: t("emailSubscriber.table.unsubscribedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.unsubscribed_at || "—"
		},
		{
			accessor: "created_at",
			title: t("emailSubscriber.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 165,
			render: (row) => row.created_at || "—"
		},
		{
			accessor: "created_name",
			title: t("emailSubscriber.table.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("emailSubscriber.table.updatedAt"),
			sortable: true,
			toggleable: true,
			width: 165,
			render: (row) => row.updated_at || "—"
		},
		{
			accessor: "updated_name",
			title: t("emailSubscriber.table.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (row) => row.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("emailSubscriber.table.actions"),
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
// resources/js/features/admin/email-subscriber/hooks/useEmailSubscriberColumns.tsx
function useEmailSubscriberColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "index",
			title: t("emailSubscriber.table.index"),
			width: 68,
			textAlign: "center",
			toggleable: false,
			render: (_row, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "email",
			title: t("emailSubscriber.table.email"),
			sortable: true,
			toggleable: false,
			render: (row) => /* @__PURE__ */ jsx(AppText, {
				fw: 600,
				size: "sm",
				truncate: true,
				children: row.email
			})
		},
		{
			accessor: "name",
			title: t("emailSubscriber.table.name"),
			sortable: true,
			toggleable: false,
			render: (row) => row.name || "—"
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/email-subscriber/components/EmailSubscriberTable.tsx
function EmailSubscriberTable({ subscribers, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearchSubmit, onResetFilters, onSortChange, onRecordsPerPageChange, onPageChange }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const perPage = filters.perPage ?? subscribers.per_page ?? 10;
	const page = filters.page ?? subscribers.current_page ?? 1;
	const columnAccessor = QUERY_TO_COLUMN_ACCESSOR[(filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : void 0) ?? "updatedAt"] ?? "updated_at";
	const sortDir = filters.sortDir === "asc" || filters.sortDir === "desc" ? filters.sortDir : DEFAULT_SORT_DIR;
	const columns = useEmailSubscriberColumns({
		page,
		perPage
	});
	const additionalColumns = useEmailSubscriberAdditionalColumns();
	const sortStatus = {
		columnAccessor,
		direction: sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		storeColumnsKey: "admin-email-subscribers-columns-v2",
		records: subscribers.data,
		columns,
		idAccessor: "id",
		minWidth: 720,
		fetching,
		emptyTitle: t("emailSubscriber.table.emptyTitle"),
		emptyDescription: t("emailSubscriber.table.emptyDescription"),
		search: {
			value: search,
			label: t("emailSubscriber.table.search"),
			placeholder: t("emailSubscriber.table.placeholderSearch"),
			buttonLabel: t("actions.search"),
			onChange: onSearchChange,
			onSearch: onSearchSubmit
		},
		hasActiveFilters,
		clearFiltersLabel: t("actions.resetFilters"),
		onClearFilters: onResetFilters,
		columnVisibility: {
			label: t("actions.columnVisibility"),
			resetLabel: t("actions.resetColumns"),
			columns: additionalColumns
		},
		sortStatus,
		onSortStatusChange: (status) => {
			const accessor = status.sortKey ?? status.columnAccessor;
			if (typeof accessor === "string") onSortChange(accessor, status.direction);
		},
		pagination: {
			page: subscribers.current_page,
			onPageChange,
			totalRecords: subscribers.total,
			recordsPerPage: subscribers.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
		}
	});
}
// resources/js/pages/admin/email-subscriber/index.tsx
function EmailSubscriberIndex({ subscribers, totalRecords, totalActive, totalPending, totalUnsubscribed, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchSubscribers, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useEmailSubscriber({
		filters,
		indexUrl: urls.index,
		currentPage: subscribers.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.emailSubscribers"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.emailSubscriberTitle"),
					description: t("pageHeader.emailSubscriberDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.emailSubscribers") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						children: t("actions.create")
					}) : null
				}),
				/* @__PURE__ */ jsx(EmailSubscriberStats, {
					locale,
					totalRecords,
					totalActive,
					totalPending,
					totalUnsubscribed
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(EmailSubscriberTable, {
						subscribers,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearchSubmit: searchSubscribers,
						onResetFilters: resetFilters,
						onSortChange: changeSort,
						onRecordsPerPageChange: changeRecordsPerPage,
						onPageChange: (nextPage) => visitIndex({ page: nextPage })
					})
				})
			]
		})
	});
}
export { EmailSubscriberIndex as default };

//# sourceMappingURL=email-subscriber-_oXlEpXO.js.map