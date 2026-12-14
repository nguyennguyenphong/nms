import { router, usePage } from "@inertiajs/react";
import { Badge, Group, SimpleGrid, Stack } from "@mantine/core";
import { useMemo, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-Bq0cIC_2.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppCombobox } from "./AppCombobox-BEn1M5sQ.js";
import { t as DataTable } from "./DataTable-D2cZP8Dj.js";
import { t as StatCard } from "./StatCard-DMjoogkm.js";
// resources/js/features/admin/temple-notification-campaign/hooks/useTempleNotificationCampaign.ts
var sortableColumns = /* @__PURE__ */ new Set([
	"id",
	"title",
	"channel",
	"targetType",
	"scheduleType",
	"scheduledAt",
	"sentAt",
	"status",
	"createdAt",
	"updatedAt"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useTempleNotificationCampaign({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		categoryId: filters.categoryId,
		status: filters.status
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [categoryId, setCategoryId] = useState(filters.categoryId ?? "");
	const [status, setStatus] = useState(filters.status ?? "");
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.categoryId !== filters.categoryId || prevFilters.status !== filters.status) {
		setPrevFilters({
			search: filters.search,
			categoryId: filters.categoryId,
			status: filters.status
		});
		setSearch(filters.search ?? "");
		setCategoryId(filters.categoryId ?? "");
		setStatus(filters.status ?? "");
	}
	function visitIndex(overrides = {}) {
		const nextSearch = overrides.search !== void 0 ? overrides.search : search.trim() || null;
		const nextCategoryId = overrides.categoryId !== void 0 ? overrides.categoryId : categoryId || null;
		const nextStatus = overrides.status !== void 0 ? overrides.status : status || null;
		const query = {
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
			perPage: overrides.perPage ?? filters.perPage,
			page: overrides.page ?? currentPage
		};
		if (nextSearch) query.search = nextSearch;
		if (nextCategoryId) query.categoryId = nextCategoryId;
		if (nextStatus) query.status = nextStatus;
		setFetching(true);
		router.get(indexUrl, query, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onFinish: () => setFetching(false)
		});
	}
	function searchCampaigns() {
		visitIndex({ page: 1 });
	}
	function changeCategory(nextValue) {
		const normalized = nextValue ?? "";
		setCategoryId(normalized);
		visitIndex({
			categoryId: normalized || null,
			page: 1
		});
	}
	function changeStatus(nextValue) {
		const normalized = nextValue ?? "";
		setStatus(normalized);
		visitIndex({
			status: normalized || null,
			page: 1
		});
	}
	function resetFilters() {
		setSearch("");
		setCategoryId("");
		setStatus("");
		visitIndex({
			search: null,
			categoryId: null,
			status: null,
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
	return {
		search,
		setSearch,
		categoryId,
		status,
		fetching,
		hasActiveFilters: Boolean(filters.search || filters.categoryId || filters.status),
		searchCampaigns,
		changeCategory,
		changeStatus,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/temple-notification-campaign/hooks/useCampaignColumns.ts
function useCampaignColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeNotificationCampaign.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_campaign, index) => rowOffset + index + 1
	}, {
		accessor: "title",
		title: t("templeNotificationCampaign.title"),
		sortable: true,
		toggleable: false,
		render: (campaign) => campaign.title
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-notification-campaign/hooks/useCampaignAdditionalColumns.tsx
function useCampaignAdditionalColumns() {
	const { t } = useTranslation();
	return [
		{
			accessor: "category_name",
			title: t("templeNotificationCampaign.category"),
			sortable: false,
			toggleable: true,
			render: (campaign) => campaign.category_name || "—"
		},
		{
			accessor: "template_title",
			title: t("templeNotificationCampaign.template"),
			sortable: false,
			toggleable: true,
			render: (campaign) => campaign.template_title || "—"
		},
		{
			accessor: "channel",
			title: t("templeNotificationCampaign.channel"),
			sortable: true,
			toggleable: true,
			render: (campaign) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: "indigo",
				children: campaign.channel_label || campaign.channel
			})
		},
		{
			accessor: "target_type",
			title: t("templeNotificationCampaign.targetType"),
			sortable: true,
			toggleable: true,
			render: (campaign) => campaign.target_type_label || campaign.target_type
		},
		{
			accessor: "schedule_type",
			title: t("templeNotificationCampaign.scheduleType"),
			sortable: true,
			toggleable: true,
			render: (campaign) => campaign.schedule_type_label || campaign.schedule_type
		},
		{
			accessor: "scheduled_at",
			title: t("templeNotificationCampaign.scheduledAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (campaign) => campaign.scheduled_at_formatted || "—"
		},
		{
			accessor: "recipient_count",
			title: t("templeNotificationCampaign.recipientCount"),
			sortable: false,
			toggleable: true,
			render: (campaign) => `${campaign.sent_count}/${campaign.recipient_count}`
		},
		{
			accessor: "status",
			title: t("templeNotificationCampaign.status"),
			sortable: true,
			toggleable: true,
			render: (campaign) => /* @__PURE__ */ jsx(StatusBadge, {
				status: campaign.status,
				labels: { [campaign.status]: campaign.status_label }
			})
		},
		{
			accessor: "created_at",
			title: t("templeNotificationCampaign.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (campaign) => campaign.created_at_formatted || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeNotificationCampaign.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (campaign) => campaign.updated_at_formatted || "—"
		},
		{
			accessor: "actions",
			title: t("templeNotificationCampaign.actions"),
			sortable: false,
			toggleable: false,
			textAlign: "right",
			render: (campaign) => /* @__PURE__ */ jsxs(Group, {
				gap: 4,
				justify: "flex-end",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.view"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "subtle",
						color: "blue",
						onClick: (event) => {
							event.stopPropagation();
							router.visit(campaign.detail_url);
						},
						children: /* @__PURE__ */ jsx(Icon, {
							name: "eye",
							size: 16
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "subtle",
						color: "red",
						onClick: (event) => {
							event.stopPropagation();
							router.visit(campaign.delete_confirmation_url);
						},
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				})]
			})
		}
	];
}
// resources/js/features/admin/temple-notification-campaign/components/CampaignTable.tsx
var QUERY_TO_SORT_ACCESSOR = {
	id: "id",
	title: "title",
	channel: "channel",
	targetType: "target_type",
	scheduleType: "schedule_type",
	scheduledAt: "scheduled_at",
	sentAt: "sent_at",
	status: "status",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
var SORT_ACCESSOR_TO_QUERY = {
	id: "id",
	title: "title",
	channel: "channel",
	target_type: "targetType",
	schedule_type: "scheduleType",
	scheduled_at: "scheduledAt",
	sent_at: "sentAt",
	status: "status",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
function CampaignTable({ campaigns, categories, statuses, filters, locale, search, categoryId, status, fetching, hasActiveFilters, onSearchChange, onSearch, onCategoryChange, onStatusChange, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useCampaignColumns({ rowOffset: (campaigns.current_page - 1) * campaigns.per_page });
	const additionalColumns = useCampaignAdditionalColumns();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const { t } = useTranslation();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		children: [/* @__PURE__ */ jsxs(Group, {
			gap: "sm",
			wrap: "wrap",
			children: [/* @__PURE__ */ jsx(AppCombobox, {
				placeholder: t("templeNotificationCampaign.allCategories"),
				data: categories.map((cat) => ({
					value: String(cat.id),
					label: cat.notification_category_name
				})),
				value: categoryId || null,
				onChange: onCategoryChange,
				clearable: true,
				searchable: true,
				w: 220
			}), /* @__PURE__ */ jsx(AppCombobox, {
				placeholder: t("templeNotificationCampaign.allStatuses"),
				data: statuses,
				value: status || null,
				onChange: onStatusChange,
				clearable: true,
				w: 180
			})]
		}), /* @__PURE__ */ jsx(DataTable, {
			columns,
			records: campaigns.data,
			idAccessor: "id",
			storeColumnsKey: "admin-temple-notification-campaign-columns-v1",
			minWidth: 840,
			fetching,
			emptyTitle: t("templeNotificationCampaign.noRecordsFound"),
			emptyDescription: t("templeNotificationCampaign.emptyDescription"),
			search: {
				value: search,
				label: t("templeNotificationCampaign.search"),
				placeholder: t("templeNotificationCampaign.placeholderSearch"),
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
				page: campaigns.current_page,
				onPageChange,
				totalRecords: campaigns.total,
				recordsPerPage: campaigns.per_page,
				onRecordsPerPageChange,
				recordsPerPageOptions: [
					10,
					25,
					50,
					100
				],
				recordsPerPageLabel: t("templeNotificationCampaign.perPage"),
				paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeNotificationCampaign.countLabel")}`
			}
		})]
	});
}
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignStats.tsx
function TempleNotificationCampaignStats({ totalCampaigns, totalDraft, totalScheduled, totalCompleted, totalDeleted }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			xs: 2,
			lg: 5
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationCampaign.totalCampaigns"),
				value: totalCampaigns,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationCampaign.draftCount"),
				value: totalDraft,
				color: "yellow",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationCampaign.scheduledCount"),
				value: totalScheduled,
				color: "cyan",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "send",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationCampaign.completedCount"),
				value: totalCompleted,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationCampaign.deletedCount"),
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
// resources/js/pages/admin/temple-notification-campaign/index.tsx
function TempleNotificationCampaignIndex({ campaigns, totalCampaigns, totalDraft, totalScheduled, totalCompleted, totalDeleted, categories, statuses, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, categoryId, status, fetching, hasActiveFilters, searchCampaigns, changeCategory, changeStatus, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useTempleNotificationCampaign({
		filters,
		indexUrl: urls.index,
		currentPage: campaigns.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.notificationsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationCampaignTitle"),
					description: t("pageHeader.templeNotificationCampaignDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeNotificationCampaign") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(TempleNotificationCampaignStats, {
					totalCampaigns,
					totalDraft,
					totalScheduled,
					totalCompleted,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(CampaignTable, {
						campaigns,
						categories,
						statuses,
						filters,
						locale,
						search,
						categoryId,
						status,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: searchCampaigns,
						onCategoryChange: changeCategory,
						onStatusChange: changeStatus,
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
export { TempleNotificationCampaignIndex as default };

//# sourceMappingURL=temple-notification-campaign-DAPEU5-7.js.map