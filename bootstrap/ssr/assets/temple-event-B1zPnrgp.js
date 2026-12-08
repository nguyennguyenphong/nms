import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Badge, Group, SimpleGrid, Stack } from "@mantine/core";
import { useMemo, useState } from "react";
import { t as DataTable } from "./DataTable-DFdJqJnJ.js";
import { n as useTranslation } from "../ssr.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-CXnGGUly.js";
import { t as AppActionIcon } from "./AppActionIcon-BsPu5myP.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-TL90jl2X.js";
import { t as StatusBadge } from "./StatusBadge-Ch6hUJr1.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as StatCard } from "./StatCard-BYo3gcfL.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
// resources/js/features/admin/temple-event/hooks/useEventAdditionalColumns.tsx
function useEventAdditionalColumns() {
	const { t } = useTranslation();
	return [
		{
			accessor: "category_name",
			title: t("templeEvent.eventCategory"),
			sortable: false,
			toggleable: true,
			render: (event) => event.category_name && event.category_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: event.category_url,
				size: "sm",
				fw: 500,
				onClick: (e) => e.stopPropagation(),
				children: event.category_name
			}) : event.category_name || "—"
		},
		{
			accessor: "tags",
			title: t("templeEvent.tags"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => {
				const tags = event.tags ?? [];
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
			title: t("templeEvent.slug"),
			sortable: true,
			toggleable: true,
			render: (event) => event.slug || "—"
		},
		{
			accessor: "description",
			title: t("templeEvent.description"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.description || "—"
		},
		{
			accessor: "event_type",
			title: t("templeEvent.eventType"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (event) => {
				if (!event.event_type) return "—";
				const key = `templeEvent.eventTypes.${event.event_type}`;
				const translated = t(key);
				return translated !== key ? translated : event.event_type;
			}
		},
		{
			accessor: "location",
			title: t("templeEvent.location"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.location || "—"
		},
		{
			accessor: "map_latitude",
			title: t("templeEvent.mapLatitude"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.map_latitude || "—"
		},
		{
			accessor: "map_longitude",
			title: t("templeEvent.mapLongitude"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.map_longitude || "—"
		},
		{
			accessor: "start_date",
			title: t("templeEvent.startDate"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.start_date || "—"
		},
		{
			accessor: "end_date",
			title: t("templeEvent.endDate"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.end_date || "—"
		},
		{
			accessor: "requires_approval",
			title: t("templeEvent.requiresApproval"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.requires_approval || "—"
		},
		{
			accessor: "requires_registration",
			title: t("templeEvent.requiresRegistration"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.requires_registration || "—"
		},
		{
			accessor: "current_participants",
			title: t("templeEvent.currentParticipants"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.current_participants || "—"
		},
		{
			accessor: "max_participants",
			title: t("templeEvent.maxParticipants"),
			sortable: false,
			toggleable: true,
			render: (event) => event.max_participants || "—"
		},
		{
			accessor: "is_public",
			title: t("templeEvent.isPublic"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.is_public || "—"
		},
		{
			accessor: "is_featured",
			title: t("templeEvent.isFeatured"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.is_featured || "—"
		},
		{
			accessor: "is_breaking",
			title: t("templeEvent.isBreaking"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.is_breaking || "—"
		},
		{
			accessor: "is_repeated",
			title: t("templeEvent.isRepeated"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.is_repeated || "—"
		},
		{
			accessor: "allow_comment",
			title: t("templeEvent.allowComment"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.allow_comment || "—"
		},
		{
			accessor: "allow_share",
			title: t("templeEvent.allowShare"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.allow_share || "—"
		},
		{
			accessor: "allow_download",
			title: t("templeEvent.allowDownload"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.allow_download || "—"
		},
		{
			accessor: "allow_print",
			title: t("templeEvent.allowPrint"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.allow_print || "—"
		},
		{
			accessor: "status",
			title: t("templeEvent.status"),
			sortable: true,
			toggleable: true,
			render: (event) => /* @__PURE__ */ jsx(StatusBadge, {
				status: event.status,
				labels: {
					draft: t("templeEvent.eventStatuses.draft"),
					pending: t("templeEvent.eventStatuses.pending"),
					scheduled: t("templeEvent.eventStatuses.scheduled"),
					published: t("templeEvent.eventStatuses.published"),
					rejected: t("templeEvent.eventStatuses.rejected"),
					archived: t("templeEvent.eventStatuses.archived")
				}
			})
		},
		{
			accessor: "created_at",
			title: t("templeEvent.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.created_at_formatted
		},
		{
			accessor: "created_name",
			title: t("templeEvent.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeEvent.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (event) => event.updated_at_formatted
		},
		{
			accessor: "updated_name",
			title: t("templeEvent.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeEvent.actions"),
			textAlign: "right",
			toggleable: false,
			render: (event) => /* @__PURE__ */ jsxs(Group, {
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
						onClick: () => router.visit(event.detail_url),
						"aria-label": ` ${t("actions.edit")}: ${event.title}`,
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
						onClick: () => router.visit(event.delete_confirmation_url),
						"aria-label": ` ${t("actions.delete")}: ${event.title}`,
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
// resources/js/features/admin/temple-event/hooks/useEventColumns.ts
function useEventColumns() {
	const { t } = useTranslation();
	return [{
		accessor: "index",
		title: t("templeEvent.index"),
		sortable: false,
		toggleable: false,
		render: (_event, index) => index + 1
	}, {
		accessor: "title",
		title: t("templeEvent.eventName"),
		sortable: true,
		toggleable: false,
		render: (event) => event.title
	}];
}
// resources/js/features/admin/temple-event/hooks/useTempleEvent.ts
var sortableColumns = /* @__PURE__ */ new Set([
	"title",
	"slug",
	"status",
	"start_date",
	"end_date",
	"created_at",
	"updated_at"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useTempleEvent({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.per_page
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.per_page));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.per_page) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.per_page
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.per_page));
	}
	function visitIndex(overrides = {}, replace = false) {
		router.get(indexUrl, {
			search,
			sort_by: filters.sort_by,
			sort_dir: filters.sort_dir,
			per_page: Number(perPage),
			page: currentPage,
			...overrides
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}
	function searchEvents() {
		visitIndex({
			search,
			page: 1
		}, true);
	}
	function resetFilters() {
		setSearch("");
		setPerPage("10");
		visitIndex({
			search: "",
			sort_by: "updated_at",
			sort_dir: "desc",
			per_page: 10,
			page: 1
		}, true);
	}
	function changeSort(sortBy, direction) {
		if (!isSortableColumn(sortBy)) return;
		visitIndex({
			sort_by: sortBy,
			sort_dir: direction,
			page: 1
		});
	}
	function changeRecordsPerPage(value) {
		setPerPage(String(value));
		visitIndex({
			per_page: value,
			page: 1
		});
	}
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sort_by !== "updated_at" || filters.sort_dir !== "desc" || Number(perPage) !== 10,
		searchEvents,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/temple-event/components/EventTable.tsx
function EventTable({ events, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useEventColumns();
	const additionalColumns = useEventAdditionalColumns();
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const { t } = useTranslation();
	const sortStatus = {
		columnAccessor: filters.sort_by,
		direction: filters.sort_dir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: events.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-event-columns-v9",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeEvent.emptyTempleEventTitle"),
		emptyDescription: t("templeEvent.emptyTempleEventDescription"),
		search: {
			value: search,
			label: t("templeEvent.search"),
			placeholder: t("templeEvent.placeholderSearch"),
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
			page: events.current_page,
			onPageChange,
			totalRecords: events.total,
			recordsPerPage: events.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			recordsPerPageLabel: t("templeEvent.perPage"),
			paginationText: ({ from, to, totalRecords }) => `Hiển thị ${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeEvent.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-event/components/TempleEventStats.tsx
function TempleEventStats({ totalEvents, totalActive, totalHidden, totalDeleted }) {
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
				label: t("templeEvent.totalEvents"),
				value: totalEvents,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeEvent.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeEvent.hiddenCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeEvent.deletedCount"),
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
// resources/js/pages/admin/temple-event/index.tsx
function TempleEventIndex({ events, totalEvents, totalActive, totalHidden, totalDeleted, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchEvents, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useTempleEvent({
		filters,
		indexUrl: urls.index,
		currentPage: events.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.eventsList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeEventTitle"),
					description: t("pageHeader.templeEventDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeEvent") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(TempleEventStats, {
					totalEvents,
					totalActive,
					totalHidden,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(EventTable, {
						events,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearch: searchEvents,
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
export { TempleEventIndex as default };

//# sourceMappingURL=temple-event-B1zPnrgp.js.map