import { t as __exportAll } from "./rolldown-runtime-D3KUYPsf.js";
import { router, usePage } from "@inertiajs/react";
import { Badge, Group, SimpleGrid, Skeleton, Stack, Text } from "@mantine/core";
import { Suspense, lazy, useCallback, useMemo, useState } from "react";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as StatCard } from "./StatCard-BPoOXYZl.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
// resources/js/features/admin/activity-log/constants.ts
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	id: "id",
	created_at: "createdAt",
	action: "action",
	module: "module",
	severity: "severity",
	status: "status",
	duration_ms: "durationMs"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	id: "id",
	createdAt: "created_at",
	action: "action",
	module: "module",
	severity: "severity",
	status: "status",
	durationMs: "duration_ms"
};
// resources/js/features/admin/activity-log/hooks/useActivityLog.ts
function useActivityLog({ indexUrl, filters }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [fetching, setFetching] = useState(false);
	const navigate = useCallback((nextFilters) => {
		const params = {};
		const searchValue = (nextFilters.search ?? "").trim();
		if (searchValue !== "") params.search = searchValue;
		if (nextFilters.action) params.action = nextFilters.action;
		if (nextFilters.severity) params.severity = nextFilters.severity;
		if (nextFilters.status) params.status = nextFilters.status;
		if (nextFilters.sortBy) params.sortBy = nextFilters.sortBy;
		if (nextFilters.sortDir) params.sortDir = nextFilters.sortDir;
		if (nextFilters.perPage) params.perPage = nextFilters.perPage;
		if (nextFilters.page && nextFilters.page > 1) params.page = nextFilters.page;
		router.get(indexUrl, params, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [indexUrl]);
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters: Boolean((filters.search ?? "").trim() !== "" || filters.action || filters.severity || filters.status),
		handleSearchSubmit: () => navigate({
			...filters,
			search,
			page: 1
		}),
		handleActionFilterChange: (action) => navigate({
			...filters,
			search,
			action,
			page: 1
		}),
		handleSeverityFilterChange: (severity) => navigate({
			...filters,
			search,
			severity,
			page: 1
		}),
		handleStatusFilterChange: (status) => navigate({
			...filters,
			search,
			status,
			page: 1
		}),
		handleResetFilters: () => {
			setSearch("");
			navigate({
				sortBy: "id",
				sortDir: DEFAULT_SORT_DIR,
				perPage: filters.perPage ?? 10,
				page: 1
			});
		},
		handleSortChange: (sortBy, sortDir) => navigate({
			...filters,
			sortBy,
			sortDir,
			page: 1
		}),
		handleRecordsPerPageChange: (perPage) => navigate({
			...filters,
			perPage,
			page: 1
		}),
		handlePageChange: (page) => navigate({
			...filters,
			page
		})
	};
}
// resources/js/features/admin/activity-log/hooks/useActivityLogAdditionalColumns.tsx
function useActivityLogAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "target_summary",
			title: t("activityLog.table.targetSummary"),
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (record) => record.target_summary || "—"
		},
		{
			accessor: "description",
			title: t("activityLog.table.description"),
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (record) => record.description || "—"
		},
		{
			accessor: "ip_address",
			title: t("activityLog.table.ipAddress"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (record) => record.ip_address || "—"
		},
		{
			accessor: "method",
			title: t("activityLog.table.method"),
			toggleable: true,
			defaultToggle: false,
			width: 90,
			render: (record) => record.method || "—"
		},
		{
			accessor: "status_code",
			title: t("activityLog.table.statusCode"),
			toggleable: true,
			defaultToggle: false,
			width: 90,
			textAlign: "center",
			render: (record) => record.status_code ?? "—"
		},
		{
			accessor: "duration_ms",
			title: t("activityLog.table.durationMs"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 130,
			textAlign: "right",
			render: (record) => record.duration_ms !== null ? `${record.duration_ms} ms` : "—"
		},
		{
			accessor: "client_type",
			title: t("activityLog.table.clientType"),
			toggleable: true,
			defaultToggle: false,
			width: 100,
			render: (record) => record.client_type || "—"
		},
		{
			accessor: "request_id",
			title: t("activityLog.table.requestId"),
			toggleable: true,
			defaultToggle: false,
			width: 220,
			render: (record) => record.request_id || "—"
		},
		{
			accessor: "actions",
			title: t("activityLog.table.actions"),
			width: 84,
			textAlign: "center",
			toggleable: false,
			render: (record) => /* @__PURE__ */ jsx(Group, {
				gap: "xs",
				justify: "center",
				wrap: "nowrap",
				children: /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.view"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "blue",
						"aria-label": t("actions.view"),
						onClick: () => router.visit(record.urls.show),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "eye",
							size: 16
						})
					})
				})
			})
		}
	], [t]);
}
// resources/js/features/admin/activity-log/hooks/useActivityLogColumns.tsx
var ACTION_COLORS = {
	create: "green",
	update: "blue",
	delete: "red",
	login: "teal",
	logout: "gray"
};
var SEVERITY_COLORS = {
	INFO: "blue",
	WARNING: "yellow",
	ERROR: "orange",
	CRITICAL: "red"
};
function useActivityLogColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "index",
			title: t("activityLog.table.index"),
			width: 68,
			textAlign: "center",
			render: (_record, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "created_at",
			title: t("activityLog.table.createdAt"),
			sortable: true,
			width: 170,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "username_snapshot",
			title: t("activityLog.table.actor"),
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [/* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.username_snapshot || t("activityLog.fields.systemActor")
				}), record.role_code_snapshot ? /* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: record.role_code_snapshot
				}) : null]
			})
		},
		{
			accessor: "action",
			title: t("activityLog.table.action"),
			sortable: true,
			width: 120,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: ACTION_COLORS[record.action.toLowerCase()] ?? "indigo",
				size: "sm",
				children: record.action
			})
		},
		{
			accessor: "module",
			title: t("activityLog.table.target"),
			sortable: true,
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [/* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.module
				}), /* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: record.table_name ? `${record.table_name}${record.record_id ? ` #${record.record_id}` : ""}` : "—"
				})]
			})
		},
		{
			accessor: "severity",
			title: t("activityLog.table.severity"),
			sortable: true,
			width: 115,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "outline",
				color: SEVERITY_COLORS[record.severity] ?? "gray",
				size: "sm",
				children: record.severity
			})
		},
		{
			accessor: "status",
			title: t("activityLog.table.status"),
			sortable: true,
			width: 130,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: record.status === "success" ? "green" : "red",
				size: "sm",
				children: record.status === "success" ? t("activityLog.statuses.success") : t("activityLog.statuses.failed")
			})
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/activity-log/components/ActivityLogStats.tsx
function ActivityLogStats({ locale: _locale, totalLogs, successLogs, failedLogs, securityLogs }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 2,
			lg: 4
		},
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("activityLog.stats.total"),
				value: numberFormat.format(totalLogs)
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("activityLog.stats.success"),
				value: numberFormat.format(successLogs),
				color: "green"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("activityLog.stats.failed"),
				value: numberFormat.format(failedLogs),
				color: "red"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("activityLog.stats.securityEvents"),
				value: numberFormat.format(securityLogs),
				color: "orange"
			})
		]
	});
}
// resources/js/pages/admin/activity-log/index.tsx
var activity_log_exports = /* @__PURE__ */ __exportAll({ default: () => ActivityLogIndex });
var ActivityLogTable = lazy(() => import("./ActivityLogTable-DvJ91mcr.js"));
function ActivityLogIndex({ logs, filters, totalLogs, successLogs, failedLogs, securityLogs, actionOptions, severityOptions, statusOptions, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleActionFilterChange, handleSeverityFilterChange, handleStatusFilterChange, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = useActivityLog({
		indexUrl: urls.index,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.activityLogTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.activityLogTitle"),
					description: t("pageHeader.activityLogDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.activityLogs") }]
				}),
				/* @__PURE__ */ jsx(FeedbackAlert, {
					color: "blue",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "infoCircle",
						size: 18
					}),
					title: t("activityLog.readOnlyNoticeTitle"),
					children: t("activityLog.readOnlyNotice")
				}),
				/* @__PURE__ */ jsx(ActivityLogStats, {
					locale,
					totalLogs,
					successLogs,
					failedLogs,
					securityLogs
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							height: 320,
							animate: true
						}),
						children: /* @__PURE__ */ jsx(ActivityLogTable, {
							logs,
							filters,
							locale,
							search,
							fetching,
							hasActiveFilters,
							actionOptions,
							severityOptions,
							statusOptions,
							onSearchChange: setSearch,
							onSearchSubmit: handleSearchSubmit,
							onActionFilterChange: handleActionFilterChange,
							onSeverityFilterChange: handleSeverityFilterChange,
							onStatusFilterChange: handleStatusFilterChange,
							onResetFilters: handleResetFilters,
							onSortChange: handleSortChange,
							onRecordsPerPageChange: handleRecordsPerPageChange,
							onPageChange: handlePageChange
						})
					})
				})
			]
		})
	});
}
export { PER_PAGE_OPTIONS as a, ActivityLogIndex as default, DEFAULT_SORT_DIR as i, useActivityLogColumns as n, QUERY_TO_COLUMN_ACCESSOR as o, useActivityLogAdditionalColumns as r, SORT_ACCESSOR_TO_QUERY as s, activity_log_exports as t };

//# sourceMappingURL=activity-log-DsW58t_k.js.map