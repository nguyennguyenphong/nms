import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Badge, Group, SimpleGrid, Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/temple-event-C4i3tbuo.js
import { useCallback, useMemo, useState } from "react";
import { t as DataTable } from "./DataTable-yQ97VrJU.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
========
import { useMemo, useState } from "react";
import { t as DataTable } from "./DataTable-CG6MzSWd.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/temple-event-BMUvFZAU 3.js
import { t as StatusBadge } from "./StatusBadge-Ch6hUJr1.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
<<<<<<<< HEAD:bootstrap/ssr/assets/temple-event-C4i3tbuo.js
import { t as StatCard } from "./StatCard-SNvM2-Mj.js";
// resources/js/features/admin/temple-event/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var SORT_ACCESSOR_TO_QUERY = {
	title: "title",
	slug: "slug",
	event_type: "eventType",
	eventType: "eventType",
	start_date: "startDate",
	startDate: "startDate",
	end_date: "endDate",
	endDate: "endDate",
	status: "status",
	created_at: "createdAt",
	createdAt: "createdAt",
	updated_at: "updatedAt",
	updatedAt: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	title: "title",
	slug: "slug",
	eventType: "event_type",
	startDate: "start_date",
	endDate: "end_date",
	status: "status",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
========
import { t as StatCard } from "./StatCard-BpfwZm0D.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/temple-event-BMUvFZAU 3.js
// resources/js/features/admin/temple-event/hooks/useEventAdditionalColumns.tsx
function useEventAdditionalColumns() {
	const { t } = useTranslation();
	const renderBooleanBadge = (flag) => /* @__PURE__ */ jsx(Badge, {
		variant: "light",
		size: "sm",
		color: flag ? "teal" : "gray",
		children: flag ? t("stats.yes") : t("stats.no")
	});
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
			render: (event) => event.map_latitude ?? "—"
		},
		{
			accessor: "map_longitude",
			title: t("templeEvent.mapLongitude"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.map_longitude ?? "—"
		},
		{
			accessor: "start_date",
			title: t("templeEvent.startDate"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.start_date_formatted || event.start_date || "—"
		},
		{
			accessor: "end_date",
			title: t("templeEvent.endDate"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.end_date_formatted || event.end_date || "—"
		},
		{
			accessor: "requires_approval",
			title: t("templeEvent.requiresApproval"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.requires_approval)
		},
		{
			accessor: "requires_registration",
			title: t("templeEvent.requiresRegistration"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.requires_registration)
		},
		{
			accessor: "current_participants",
			title: t("templeEvent.currentParticipants"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.current_participants ?? "—"
		},
		{
			accessor: "max_participants",
			title: t("templeEvent.maxParticipants"),
			sortable: false,
			toggleable: true,
			render: (event) => event.max_participants ?? "—"
		},
		{
			accessor: "is_public",
			title: t("templeEvent.isPublic"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.is_public)
		},
		{
			accessor: "is_featured",
			title: t("templeEvent.isFeatured"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.is_featured)
		},
		{
			accessor: "is_breaking",
			title: t("templeEvent.isBreaking"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.is_breaking)
		},
		{
			accessor: "is_repeated",
			title: t("templeEvent.isRepeated"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.is_repeated)
		},
		{
			accessor: "allow_comment",
			title: t("templeEvent.allowComment"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.allow_comment)
		},
		{
			accessor: "allow_share",
			title: t("templeEvent.allowShare"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.allow_share)
		},
		{
			accessor: "allow_download",
			title: t("templeEvent.allowDownload"),
			sortable: false,
			toggleable: true,
			render: (event) => renderBooleanBadge(event.allow_download)
		},
		{
			accessor: "allow_print",
			title: t("templeEvent.allowPrint"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => renderBooleanBadge(event.allow_print)
		},
		{
			accessor: "status",
			title: t("templeEvent.status"),
			sortable: true,
			toggleable: true,
			render: (event) => /* @__PURE__ */ jsx(StatusBadge, {
				status: event.status,
				labels: {
					draft: t("stats.draft"),
					pending: t("stats.pending"),
					scheduled: t("stats.scheduled"),
					published: t("stats.published"),
					rejected: t("stats.rejected"),
					archived: t("stats.archived")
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
function useTempleEvent({ filters, indexUrl, currentPage }) {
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
	const searchEvents = useCallback(() => {
		visitIndex({
			search,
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
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || Number(perPage) !== 10,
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
		columnAccessor: QUERY_TO_COLUMN_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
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

<<<<<<<< HEAD:bootstrap/ssr/assets/temple-event-C4i3tbuo.js
//# sourceMappingURL=temple-event-C4i3tbuo.js.map
========
//# sourceMappingURL=temple-event-BMUvFZAU.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/temple-event-BMUvFZAU 3.js
