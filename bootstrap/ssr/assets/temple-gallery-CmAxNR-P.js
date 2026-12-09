import { Link, router, usePage } from "@inertiajs/react";
import { Anchor, Badge, Group, SimpleGrid, Stack } from "@mantine/core";
import { useMemo, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as DataTable } from "./DataTable-DXOByoid.js";
import { t as StatCard } from "./StatCard-SNvM2-Mj.js";
// resources/js/features/admin/temple-gallery/constants.ts
var DEFAULT_SORT_BY = "updated_at";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	title: "title",
	slug: "slug",
	status: "status",
	event_date: "event_date",
	display_order: "display_order",
	view_count: "view_count",
	created_at: "created_at",
	updated_at: "updated_at"
};
function isColumnAccessor(value) {
	return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
// resources/js/features/admin/temple-gallery/hooks/useGalleryAdditionalColumns.tsx
var STATUS_BADGE_CONFIG = {
	published: {
		color: "green",
		labelKey: "templeGallery.statusPublished"
	},
	archived: {
		color: "gray",
		labelKey: "templeGallery.statusArchived"
	},
	draft: {
		color: "yellow",
		labelKey: "templeGallery.statusDraft"
	}
};
function useGalleryAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "category_name",
			title: t("templeGallery.category"),
			sortable: false,
			toggleable: true,
			render: (gallery) => gallery.category_name && gallery.category_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: gallery.category_url,
				size: "sm",
				fw: 500,
				onClick: (e) => e.stopPropagation(),
				children: gallery.category_name
			}) : gallery.category_name || "—"
		},
		{
			accessor: "slug",
			title: t("templeGallery.slug"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (gallery) => gallery.slug || "—"
		},
		{
			accessor: "event_date",
			title: t("templeGallery.eventDate"),
			sortable: true,
			toggleable: true,
			render: (gallery) => gallery.event_date_formatted || "—"
		},
		{
			accessor: "location",
			title: t("templeGallery.location"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (gallery) => gallery.location || "—"
		},
		{
			accessor: "photographer",
			title: t("templeGallery.photographer"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (gallery) => gallery.photographer || "—"
		},
		{
			accessor: "status",
			title: t("templeGallery.status"),
			sortable: true,
			toggleable: true,
			render: (gallery) => {
				const meta = STATUS_BADGE_CONFIG[gallery.status] ?? STATUS_BADGE_CONFIG.draft;
				return /* @__PURE__ */ jsx(Badge, {
					size: "sm",
					variant: "light",
					color: meta.color,
					children: t(meta.labelKey)
				});
			}
		},
		{
			accessor: "is_featured",
			title: t("templeGallery.isFeatured"),
			textAlign: "center",
			sortable: false,
			toggleable: true,
			render: (gallery) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: gallery.is_featured ? "blue" : "gray",
				children: gallery.is_featured ? t("templeGallery.featuredYes") : t("templeGallery.featuredNo")
			})
		},
		{
			accessor: "display_order",
			title: t("templeGallery.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "photos",
			title: t("templeGallery.photosCount"),
			textAlign: "center",
			sortable: false,
			toggleable: true,
			render: (gallery) => gallery.photos.length
		},
		{
			accessor: "videos",
			title: t("templeGallery.videosCount"),
			textAlign: "center",
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (gallery) => gallery.videos.length
		},
		{
			accessor: "view_count",
			title: t("templeGallery.viewCount"),
			textAlign: "center",
			sortable: true,
			toggleable: true,
			defaultToggle: false
		},
		{
			accessor: "created_at",
			title: t("templeGallery.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (gallery) => gallery.created_at_formatted || "—"
		},
		{
			accessor: "created_name",
			title: t("templeGallery.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (gallery) => gallery.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeGallery.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (gallery) => gallery.updated_at_formatted || "—"
		},
		{
			accessor: "updated_name",
			title: t("templeGallery.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (gallery) => gallery.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeGallery.actions"),
			textAlign: "right",
			toggleable: false,
			render: (gallery) => /* @__PURE__ */ jsxs(Group, {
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
						onClick: () => onEdit(gallery),
						"aria-label": `${t("actions.edit")}: ${gallery.title}`,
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
						title: t("actions.delete"),
						onClick: () => onDelete(gallery),
						color: "red",
						"aria-label": `${t("actions.delete")}: ${gallery.title}`,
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
		onEdit,
		onDelete
	]);
}
// resources/js/features/admin/temple-gallery/hooks/useGalleryColumns.ts
function useGalleryColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeGallery.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_gallery, index) => rowOffset + index + 1
	}, {
		accessor: "title",
		title: t("templeGallery.title"),
		sortable: true,
		toggleable: false,
		render: (gallery) => gallery.title
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-gallery/hooks/useTempleGallery.ts
function useTempleGallery({ filters, indexUrl, currentPage }) {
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
	function searchGalleries() {
		visitIndex({
			search,
			page: 1
		}, true);
	}
	function resetFilters() {
		setSearch("");
		setPerPage(String(10));
		visitIndex({
			search: "",
			sort_by: DEFAULT_SORT_BY,
			sort_dir: DEFAULT_SORT_DIR,
			per_page: 10,
			page: 1
		}, true);
	}
	function changeSort(sortBy, direction) {
		if (!isColumnAccessor(sortBy)) return;
		visitIndex({
			sort_by: sortBy,
			sort_dir: direction,
			page: 1
		});
	}
	function changePage(page) {
		visitIndex({ page });
	}
	function changeRecordsPerPage(value) {
		setPerPage(String(value));
		visitIndex({
			per_page: value,
			page: 1
		});
	}
	function navigateToDetail(gallery) {
		router.visit(gallery.detail_url);
	}
	function navigateToDelete(gallery) {
		router.visit(gallery.delete_confirmation_url);
	}
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sort_by !== "updated_at" || filters.sort_dir !== "desc" || Number(perPage) !== 10,
		searchGalleries,
		resetFilters,
		changeSort,
		changePage,
		changeRecordsPerPage,
		navigateToDetail,
		navigateToDelete
	};
}
// resources/js/features/admin/temple-gallery/components/GalleryTable.tsx
function GalleryTable({ galleries, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const columns = useGalleryColumns({ rowOffset: (galleries.current_page - 1) * galleries.per_page });
	const additionalColumns = useGalleryAdditionalColumns({
		onEdit,
		onDelete
	});
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const sortStatus = {
		columnAccessor: filters.sort_by || "updated_at",
		direction: filters.sort_dir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: galleries.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-gallery-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeGallery.noRecordsFound"),
		emptyDescription: t("templeGallery.emptyDescription"),
		search: {
			value: search,
			label: t("templeGallery.search"),
			placeholder: t("templeGallery.placeholderSearch"),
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
			page: galleries.current_page,
			onPageChange,
			totalRecords: galleries.total,
			recordsPerPage: galleries.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			recordsPerPageLabel: t("templeGallery.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeGallery.countLabel")}`
		}
	});
}
// resources/js/features/admin/temple-gallery/components/TempleGalleryStats.tsx
function TempleGalleryStats({ totalGalleries, totalActive, totalHidden, totalDeleted }) {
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
				label: t("templeGallery.totalGalleries"),
				value: totalGalleries,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "photo",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeGallery.publishedCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeGallery.draftCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeGallery.deletedCount"),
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
// resources/js/pages/admin/temple-gallery/index.tsx
function TempleGalleryIndex({ galleries, totalGalleries, totalActive, totalHidden, totalDeleted, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useTempleGallery({
		filters,
		indexUrl: urls.index,
		currentPage: galleries.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.templeGalleryTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeGalleryTitle"),
					description: t("pageHeader.templeGalleryDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeGallery") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						"aria-label": t("actions.create"),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(TempleGalleryStats, {
					totalGalleries,
					totalActive,
					totalHidden,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(GalleryTable, {
						galleries,
						filters,
						locale,
						search: index.search,
						fetching: index.fetching,
						hasActiveFilters: index.hasActiveFilters,
						onSearchChange: index.setSearch,
						onSearch: index.searchGalleries,
						onClearFilters: index.resetFilters,
						onSortChange: index.changeSort,
						onPageChange: index.changePage,
						onRecordsPerPageChange: index.changeRecordsPerPage,
						onEdit: index.navigateToDetail,
						onDelete: index.navigateToDelete
					})
				})
			]
		})
	});
}
export { TempleGalleryIndex as default };

//# sourceMappingURL=temple-gallery-CmAxNR-P.js.map