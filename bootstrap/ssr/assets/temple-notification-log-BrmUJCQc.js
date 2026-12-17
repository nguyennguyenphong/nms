import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Badge, Group, SimpleGrid, Stack } from "@mantine/core";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { useMemo, useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
// resources/js/features/admin/temple-notification-log/hooks/useTempleNotificationLog.ts
var sortableColumns = /* @__PURE__ */ new Set([
	"id",
	"channel",
	"status",
	"sentAt",
	"deliveredAt",
	"openedAt",
	"clickedAt",
	"createdAt",
	"updatedAt"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useTempleNotificationLog({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({ search: filters.search });
	const [search, setSearch] = useState(filters.search ?? "");
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search) {
		setPrevFilters({ search: filters.search });
		setSearch(filters.search ?? "");
	}
	function visitIndex(overrides = {}) {
		const nextSearch = overrides.search !== void 0 ? overrides.search : search.trim() || null;
		const query = {
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
			perPage: overrides.perPage ?? filters.perPage,
			page: overrides.page ?? currentPage
		};
		if (nextSearch) query.search = nextSearch;
		setFetching(true);
		router.get(indexUrl, query, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onFinish: () => setFetching(false)
		});
	}
	function searchLogs() {
		visitIndex({ page: 1 });
	}
	function resetFilters() {
		setSearch("");
		visitIndex({
			search: null,
			sortBy: "updatedAt",
			sortDir: "desc",
			page: 1
		});
	}
	function changeSort(sortBy, sortDir) {
		if (!isSortableColumn(sortBy)) return;
		visitIndex({
			sortBy,
			sortDir,
			page: 1
		});
	}
	function changeRecordsPerPage(perPage) {
		visitIndex({
			perPage,
			page: 1
		});
	}
	function changePage(page) {
		visitIndex({ page });
	}
	function navigateToDetail(log) {
		router.visit(log.detail_url);
	}
	function navigateToDelete(log) {
		router.visit(log.delete_confirmation_url);
	}
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters: Boolean(filters.search),
		searchLogs,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		changePage,
		navigateToDetail,
		navigateToDelete
	};
}
// resources/js/features/admin/temple-notification-log/hooks/useLogColumns.ts
function useLogColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeNotificationLog.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_log, index) => rowOffset + index + 1
	}, {
		accessor: "recipient_email",
		title: t("templeNotificationLog.recipientEmail"),
		sortable: false,
		toggleable: false,
		render: (log) => log.recipient_email || log.recipient_phone || "—"
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-notification-log/hooks/useLogAdditionalColumns.tsx
function useLogAdditionalColumns({ onView, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "campaign_title",
			title: t("templeNotificationLog.campaign"),
			sortable: false,
			toggleable: true,
			render: (log) => log.campaign_title && log.campaign_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: log.campaign_url,
				size: "sm",
				fw: 500,
				onClick: (e) => e.stopPropagation(),
				children: log.campaign_title
			}) : log.campaign_title || "—"
		},
		{
			accessor: "channel",
			title: t("templeNotificationLog.channel"),
			sortable: true,
			toggleable: true,
			render: (log) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: "indigo",
				children: log.channel_label || log.channel
			})
		},
		{
			accessor: "subject",
			title: t("templeNotificationLog.subject"),
			sortable: false,
			toggleable: true,
			render: (log) => log.subject || "—"
		},
		{
			accessor: "status",
			title: t("templeNotificationLog.status"),
			sortable: true,
			toggleable: true,
			render: (log) => /* @__PURE__ */ jsx(StatusBadge, {
				status: log.status,
				labels: { [log.status]: log.status_label }
			})
		},
		{
			accessor: "provider",
			title: t("templeNotificationLog.provider"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (log) => log.provider || "—"
		},
		{
			accessor: "sent_at",
			title: t("templeNotificationLog.sentAt"),
			sortable: true,
			toggleable: true,
			render: (log) => log.sent_at || "—"
		},
		{
			accessor: "delivered_at",
			title: t("templeNotificationLog.deliveredAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (log) => log.delivered_at || "—"
		},
		{
			accessor: "created_at",
			title: t("templeNotificationLog.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (log) => log.created_at || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeNotificationLog.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (log) => log.updated_at || "—"
		},
		{
			accessor: "actions",
			title: t("templeNotificationLog.actions"),
			textAlign: "right",
			toggleable: false,
			render: (log) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.edit"),
						onClick: () => onView(log),
						"aria-label": `${t("actions.edit")}: ${log.recipient_email ?? log.id}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "eye",
							size: 17
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.delete"),
						onClick: () => onDelete(log),
						color: "red",
						"aria-label": `${t("actions.delete")}: ${log.recipient_email ?? log.id}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
						})
					})
				})]
			})
		}
	], [
		t,
		onView,
		onDelete
	]);
}
// resources/js/features/admin/temple-notification-log/components/LogTable.tsx
var QUERY_TO_SORT_ACCESSOR = {
	id: "id",
	channel: "channel",
	status: "status",
	sentAt: "sent_at",
	deliveredAt: "delivered_at",
	openedAt: "opened_at",
	clickedAt: "clicked_at",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
var SORT_ACCESSOR_TO_QUERY = {
	id: "id",
	channel: "channel",
	status: "status",
	sent_at: "sentAt",
	delivered_at: "deliveredAt",
	opened_at: "openedAt",
	clicked_at: "clickedAt",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
function LogTable({ logs, filters, locale: _locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onView, onDelete }) {
	const columns = useLogColumns({ rowOffset: (logs.current_page - 1) * logs.per_page });
	const additionalColumns = useLogAdditionalColumns({
		onView,
		onDelete
	});
	const { numberFormat } = useSystemFormat();
	const { t } = useTranslation();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: logs.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-notification-log-columns-v1",
		minWidth: 780,
		fetching,
		emptyTitle: t("templeNotificationLog.noRecordsFound"),
		emptyDescription: t("templeNotificationLog.emptyDescription"),
		search: {
			value: search,
			label: t("templeNotificationLog.search"),
			placeholder: t("templeNotificationLog.placeholderSearch"),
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
		onSortStatusChange: (nextSort) => {
			const rawSortBy = nextSort.sortKey ?? nextSort.columnAccessor;
			if (typeof rawSortBy === "string") onSortChange(SORT_ACCESSOR_TO_QUERY[rawSortBy] ?? rawSortBy, nextSort.direction);
		},
		pagination: {
			page: logs.current_page,
			onPageChange,
			totalRecords: logs.total,
			recordsPerPage: logs.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			recordsPerPageLabel: t("templeNotificationLog.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeNotificationLog.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-notification-log/components/TempleNotificationLogStats.tsx
function TempleNotificationLogStats({ totalLogs, totalSent, totalDelivered, totalFailed }) {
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
				label: t("templeNotificationLog.totalLogs"),
				value: totalLogs,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationLog.sentCount"),
				value: totalSent,
				color: "cyan",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "send",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationLog.deliveredCount"),
				value: totalDelivered,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationLog.failedCount"),
				value: totalFailed,
				color: "red",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "alertTriangle",
					size: 20
				})
			})
		]
	});
}
// resources/js/pages/admin/temple-notification-log/index.tsx
function TempleNotificationLogIndex({ logs, totalLogs, totalSent, totalDelivered, totalFailed, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchLogs, resetFilters, changeSort, changeRecordsPerPage, changePage, navigateToDetail, navigateToDelete } = useTempleNotificationLog({
		filters,
		indexUrl: urls.index,
		currentPage: logs.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.notificationsLogs"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationLogTitle"),
					description: t("pageHeader.templeNotificationLogDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeNotificationLog") }]
				}),
				/* @__PURE__ */ jsx(TempleNotificationLogStats, {
					totalLogs,
					totalSent,
					totalDelivered,
					totalFailed
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(LogTable, {
						logs,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: searchLogs,
						onClearFilters: resetFilters,
						onSortChange: changeSort,
						onPageChange: changePage,
						onRecordsPerPageChange: changeRecordsPerPage,
						onView: navigateToDetail,
						onDelete: navigateToDelete
					})
				})
			]
		})
	});
}
export { TempleNotificationLogIndex as default };

//# sourceMappingURL=temple-notification-log-BrmUJCQc.js.map