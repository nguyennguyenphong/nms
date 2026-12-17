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
// resources/js/features/admin/security-log/constants.ts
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
	event_type: "eventType",
	severity: "severity",
	status: "status",
	duration_ms: "durationMs"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	id: "id",
	createdAt: "created_at",
	eventType: "event_type",
	severity: "severity",
	status: "status",
	durationMs: "duration_ms"
};
// resources/js/features/admin/security-log/hooks/useSecurityLog.ts
function useSecurityLog({ indexUrl, filters }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [fetching, setFetching] = useState(false);
	const navigate = useCallback((nextFilters) => {
		const params = {};
		const searchValue = (nextFilters.search ?? "").trim();
		if (searchValue !== "") params.search = searchValue;
		if (nextFilters.eventType) params.eventType = nextFilters.eventType;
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
		hasActiveFilters: Boolean((filters.search ?? "").trim() !== "" || filters.eventType || filters.severity || filters.status),
		handleSearchSubmit: () => navigate({
			...filters,
			search,
			page: 1
		}),
		handleEventTypeFilterChange: (eventType) => navigate({
			...filters,
			search,
			eventType,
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
// resources/js/features/admin/security-log/hooks/useSecurityLogAdditionalColumns.tsx
function useSecurityLogAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "ip_address",
			title: t("securityLog.table.ipAddress"),
			toggleable: true,
			defaultToggle: false,
			width: 140,
			render: (record) => record.ip_address || "—"
		},
		{
			accessor: "location",
			title: t("securityLog.table.location"),
			toggleable: true,
			defaultToggle: false,
			width: 160,
			render: (record) => record.location || "—"
		},
		{
			accessor: "description",
			title: t("securityLog.table.description"),
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (record) => record.description || "—"
		},
		{
			accessor: "method",
			title: t("securityLog.table.method"),
			toggleable: true,
			defaultToggle: false,
			width: 90,
			render: (record) => record.method || "—"
		},
		{
			accessor: "status_code",
			title: t("securityLog.table.statusCode"),
			toggleable: true,
			defaultToggle: false,
			width: 90,
			textAlign: "center",
			render: (record) => record.status_code ?? "—"
		},
		{
			accessor: "duration_ms",
			title: t("securityLog.table.durationMs"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 130,
			textAlign: "right",
			render: (record) => record.duration_ms !== null ? `${record.duration_ms} ms` : "—"
		},
		{
			accessor: "request_id",
			title: t("securityLog.table.requestId"),
			toggleable: true,
			defaultToggle: false,
			width: 220,
			render: (record) => record.request_id || "—"
		},
		{
			accessor: "actions",
			title: t("securityLog.table.actions"),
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
// resources/js/features/admin/security-log/hooks/useSecurityLogColumns.tsx
var SEVERITY_COLORS = {
	INFO: "blue",
	WARNING: "yellow",
	ERROR: "orange",
	CRITICAL: "red"
};
var STATUS_COLORS = {
	success: "green",
	failed: "red",
	suspicious: "orange"
};
function useSecurityLogColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "index",
			title: t("securityLog.table.index"),
			width: 68,
			textAlign: "center",
			render: (_record, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "created_at",
			title: t("securityLog.table.createdAt"),
			sortable: true,
			width: 170,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "target_account",
			title: t("securityLog.table.actor"),
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [/* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.target_account || record.username_snapshot || t("securityLog.fields.systemActor")
				}), record.role_code_snapshot ? /* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: record.role_code_snapshot
				}) : null]
			})
		},
		{
			accessor: "event_type",
			title: t("securityLog.table.eventType"),
			sortable: true,
			width: 165,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: "indigo",
				size: "sm",
				children: record.event_type
			})
		},
		{
			accessor: "module",
			title: t("securityLog.table.target"),
			render: (record) => /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				children: [/* @__PURE__ */ jsx(Text, {
					fw: 500,
					size: "sm",
					children: record.module
				}), /* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: record.action || "—"
				})]
			})
		},
		{
			accessor: "severity",
			title: t("securityLog.table.severity"),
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
			title: t("securityLog.table.status"),
			sortable: true,
			width: 130,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: STATUS_COLORS[record.status] ?? "gray",
				size: "sm",
				children: t(`securityLog.statuses.${record.status}`)
			})
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/features/admin/security-log/components/SecurityLogStats.tsx
function SecurityLogStats({ locale: _locale, totalLogs, successLogs, failedLogs, suspiciousLogs }) {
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
				label: t("securityLog.stats.total"),
				value: numberFormat.format(totalLogs)
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("securityLog.stats.success"),
				value: numberFormat.format(successLogs),
				color: "green"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("securityLog.stats.failed"),
				value: numberFormat.format(failedLogs),
				color: "red"
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("securityLog.stats.suspicious"),
				value: numberFormat.format(suspiciousLogs),
				color: "orange"
			})
		]
	});
}
// resources/js/pages/admin/security-log/index.tsx
var security_log_exports = /* @__PURE__ */ __exportAll({ default: () => SecurityLogIndex });
var SecurityLogTable = lazy(() => import("./SecurityLogTable-C_zjzULN.js"));
function SecurityLogIndex({ logs, filters, totalLogs, successLogs, failedLogs, suspiciousLogs, eventTypeOptions, severityOptions, statusOptions, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleEventTypeFilterChange, handleSeverityFilterChange, handleStatusFilterChange, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = useSecurityLog({
		indexUrl: urls.list,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.securityLogTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.securityLogTitle"),
					description: t("pageHeader.securityLogDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.securityLogs") }]
				}),
				/* @__PURE__ */ jsx(FeedbackAlert, {
					color: "blue",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "infoCircle",
						size: 18
					}),
					title: t("securityLog.readOnlyNoticeTitle"),
					children: t("securityLog.readOnlyNotice")
				}),
				/* @__PURE__ */ jsx(SecurityLogStats, {
					locale,
					totalLogs,
					successLogs,
					failedLogs,
					suspiciousLogs
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							height: 320,
							animate: true
						}),
						children: /* @__PURE__ */ jsx(SecurityLogTable, {
							logs,
							filters,
							locale,
							search,
							fetching,
							hasActiveFilters,
							eventTypeOptions,
							severityOptions,
							statusOptions,
							onSearchChange: setSearch,
							onSearchSubmit: handleSearchSubmit,
							onEventTypeFilterChange: handleEventTypeFilterChange,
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
export { PER_PAGE_OPTIONS as a, SecurityLogIndex as default, DEFAULT_SORT_DIR as i, useSecurityLogColumns as n, QUERY_TO_COLUMN_ACCESSOR as o, useSecurityLogAdditionalColumns as r, SORT_ACCESSOR_TO_QUERY as s, security_log_exports as t };

//# sourceMappingURL=security-log-CVRs3nMf.js.map