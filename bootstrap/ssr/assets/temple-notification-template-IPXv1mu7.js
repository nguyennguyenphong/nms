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
// resources/js/features/admin/temple-notification-template/hooks/useTempleNotificationTemplate.ts
var sortableColumns = /* @__PURE__ */ new Set([
	"id",
	"name",
	"slug",
	"channel",
	"isActive",
	"createdAt",
	"updatedAt"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useTempleNotificationTemplate({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		channel: filters.channel,
		isActive: filters.isActive
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [channel, setChannel] = useState(filters.channel ?? "");
	const [isActive, setIsActive] = useState(filters.isActive ?? "");
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.channel !== filters.channel || prevFilters.isActive !== filters.isActive) {
		setPrevFilters({
			search: filters.search,
			channel: filters.channel,
			isActive: filters.isActive
		});
		setSearch(filters.search ?? "");
		setChannel(filters.channel ?? "");
		setIsActive(filters.isActive ?? "");
	}
	function visitIndex(overrides = {}) {
		const nextSearch = overrides.search !== void 0 ? overrides.search : search.trim() || null;
		const nextChannel = overrides.channel !== void 0 ? overrides.channel : channel || null;
		const nextIsActive = overrides.isActive !== void 0 ? overrides.isActive : isActive || null;
		const query = {
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
			perPage: overrides.perPage ?? filters.perPage,
			page: overrides.page ?? currentPage
		};
		if (nextSearch) query.search = nextSearch;
		if (nextChannel) query.channel = nextChannel;
		if (nextIsActive !== null && nextIsActive !== "") query.isActive = nextIsActive;
		setFetching(true);
		router.get(indexUrl, query, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onFinish: () => setFetching(false)
		});
	}
	function searchTemplates() {
		visitIndex({ page: 1 });
	}
	function changeChannel(nextValue) {
		const normalized = nextValue ?? "";
		setChannel(normalized);
		visitIndex({
			channel: normalized || null,
			page: 1
		});
	}
	function changeIsActive(nextValue) {
		const normalized = nextValue ?? "";
		setIsActive(normalized);
		visitIndex({
			isActive: normalized || null,
			page: 1
		});
	}
	function resetFilters() {
		setSearch("");
		setChannel("");
		setIsActive("");
		visitIndex({
			search: null,
			channel: null,
			isActive: null,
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
		channel,
		isActive,
		fetching,
		hasActiveFilters: Boolean(filters.search || filters.channel || filters.isActive !== null && filters.isActive !== ""),
		searchTemplates,
		changeChannel,
		changeIsActive,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/temple-notification-template/hooks/useTemplateColumns.ts
function useTemplateColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeNotificationTemplate.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_template, index) => rowOffset + index + 1
	}, {
		accessor: "name",
		title: t("templeNotificationTemplate.name"),
		sortable: true,
		toggleable: false,
		render: (template) => template.name
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-notification-template/hooks/useTemplateAdditionalColumns.tsx
function useTemplateAdditionalColumns() {
	const { t } = useTranslation();
	return [
		{
			accessor: "slug",
			title: t("templeNotificationTemplate.slug"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (template) => template.slug || "—"
		},
		{
			accessor: "channel",
			title: t("templeNotificationTemplate.channel"),
			sortable: true,
			toggleable: true,
			render: (template) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: "indigo",
				children: template.channel_label || template.channel
			})
		},
		{
			accessor: "subject",
			title: t("templeNotificationTemplate.subject"),
			sortable: false,
			toggleable: true,
			render: (template) => template.subject || "—"
		},
		{
			accessor: "variables",
			title: t("templeNotificationTemplate.variables"),
			sortable: false,
			toggleable: true,
			render: (template) => {
				const vars = template.variables ?? [];
				if (vars.length === 0) return "—";
				return /* @__PURE__ */ jsx(Group, {
					gap: 4,
					wrap: "wrap",
					children: vars.map((variable) => /* @__PURE__ */ jsx(Badge, {
						size: "xs",
						variant: "outline",
						color: "gray",
						children: `{{${variable}}}`
					}, variable))
				});
			}
		},
		{
			accessor: "is_active",
			title: t("templeNotificationTemplate.active"),
			sortable: true,
			toggleable: true,
			render: (template) => {
				const statusKey = template.is_active ? "active" : "inactive";
				return /* @__PURE__ */ jsx(StatusBadge, {
					status: statusKey,
					labels: { [statusKey]: template.status_label }
				});
			}
		},
		{
			accessor: "created_name",
			title: t("templeNotificationTemplate.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (template) => template.created_name || "—"
		},
		{
			accessor: "created_at",
			title: t("templeNotificationTemplate.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (template) => template.created_at_formatted || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeNotificationTemplate.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (template) => template.updated_at_formatted || "—"
		},
		{
			accessor: "actions",
			title: t("templeNotificationTemplate.actions"),
			sortable: false,
			toggleable: false,
			textAlign: "right",
			render: (template) => /* @__PURE__ */ jsxs(Group, {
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
							router.visit(template.detail_url);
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
							router.visit(template.delete_confirmation_url);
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
// resources/js/features/admin/temple-notification-template/components/TemplateTable.tsx
var QUERY_TO_SORT_ACCESSOR = {
	id: "id",
	name: "name",
	slug: "slug",
	channel: "channel",
	isActive: "is_active",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
var SORT_ACCESSOR_TO_QUERY = {
	id: "id",
	name: "name",
	slug: "slug",
	channel: "channel",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
function TemplateTable({ templates, channels, filters, locale, search, channel, isActive, fetching, hasActiveFilters, onSearchChange, onSearch, onChannelChange, onIsActiveChange, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useTemplateColumns({ rowOffset: (templates.current_page - 1) * templates.per_page });
	const additionalColumns = useTemplateAdditionalColumns();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const { t } = useTranslation();
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	const statusOptions = [{
		value: "1",
		label: t("templeNotificationTemplate.statusActive")
	}, {
		value: "0",
		label: t("templeNotificationTemplate.statusInactive")
	}];
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		children: [/* @__PURE__ */ jsxs(Group, {
			gap: "sm",
			wrap: "wrap",
			children: [/* @__PURE__ */ jsx(AppCombobox, {
				placeholder: t("templeNotificationTemplate.allChannels"),
				data: channels,
				value: channel || null,
				onChange: onChannelChange,
				clearable: true,
				w: 200
			}), /* @__PURE__ */ jsx(AppCombobox, {
				placeholder: t("templeNotificationTemplate.allStatuses"),
				data: statusOptions,
				value: isActive !== "" ? isActive : null,
				onChange: onIsActiveChange,
				clearable: true,
				w: 180
			})]
		}), /* @__PURE__ */ jsx(DataTable, {
			columns,
			records: templates.data,
			idAccessor: "id",
			storeColumnsKey: "admin-temple-notification-template-columns-v1",
			minWidth: 780,
			fetching,
			emptyTitle: t("templeNotificationTemplate.noRecordsFound"),
			emptyDescription: t("templeNotificationTemplate.emptyDescription"),
			search: {
				value: search,
				label: t("templeNotificationTemplate.search"),
				placeholder: t("templeNotificationTemplate.placeholderSearch"),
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
				page: templates.current_page,
				onPageChange,
				totalRecords: templates.total,
				recordsPerPage: templates.per_page,
				onRecordsPerPageChange,
				recordsPerPageOptions: [
					10,
					25,
					50,
					100
				],
				recordsPerPageLabel: t("templeNotificationTemplate.perPage"),
				paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeNotificationTemplate.countLabel")}`
			}
		})]
	});
}
// resources/js/features/admin/temple-notification-template/components/TempleNotificationTemplateStats.tsx
function TempleNotificationTemplateStats({ totalTemplates, totalActive, totalInactive, totalDeleted }) {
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
				label: t("templeNotificationTemplate.totalTemplates"),
				value: totalTemplates,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationTemplate.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationTemplate.inactiveCount"),
				value: totalInactive,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeNotificationTemplate.deletedCount"),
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
// resources/js/pages/admin/temple-notification-template/index.tsx
function TempleNotificationTemplateIndex({ templates, totalTemplates, totalActive, totalInactive, totalDeleted, channels, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, channel, isActive, fetching, hasActiveFilters, searchTemplates, changeChannel, changeIsActive, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useTempleNotificationTemplate({
		filters,
		indexUrl: urls.index,
		currentPage: templates.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.notificationsTemplates"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationTemplateTitle"),
					description: t("pageHeader.templeNotificationTemplateDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeNotificationTemplate") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(TempleNotificationTemplateStats, {
					totalTemplates,
					totalActive,
					totalInactive,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(TemplateTable, {
						templates,
						channels,
						filters,
						locale,
						search,
						channel,
						isActive,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: searchTemplates,
						onChannelChange: changeChannel,
						onIsActiveChange: changeIsActive,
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
export { TempleNotificationTemplateIndex as default };

//# sourceMappingURL=temple-notification-template-IPXv1mu7.js.map