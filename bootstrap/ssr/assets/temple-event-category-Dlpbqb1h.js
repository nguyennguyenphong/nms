import { router, usePage } from "@inertiajs/react";
import { ActionIcon, Badge, Group, SimpleGrid, Skeleton, Stack, Text, ThemeIcon, Tooltip } from "@mantine/core";
import { useEffect, useMemo, useState } from "react";
import { n as AdminLayout, r as Icon, t as PageHeader } from "./PageHeader-j1BkaPNM.js";
import { n as useButtonLoading, t as AppButton } from "./AppButton-BB_1XIsg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as DataTable } from "./DataTable-DirrYAZm.js";
import { r as SectionCard } from "./LanguageSwitcher-BjQO-oJJ.js";
// resources/js/shared/ui/actions/AppActionIcon.tsx
function AppActionIcon({ children, type = "button", loading = false, ...props }) {
	const { isLoading, buttonAttributes } = useButtonLoading({ loading });
	return /* @__PURE__ */ jsx(ActionIcon, {
		type,
		radius: "md",
		size: "md",
		...props,
		...buttonAttributes,
		loading: isLoading,
		children
	});
}
// resources/js/shared/ui/overlays/Tooltip.tsx
function AppTooltip({ children, label, position = "top", offset = 8, radius = "sm", openDelay = 100, closeDelay = 0, withArrow = true, withinPortal = true, events = {
	hover: true,
	focus: true,
	touch: false
}, ...props }) {
	return /* @__PURE__ */ jsx(Tooltip, {
		label,
		position,
		offset,
		radius,
		openDelay,
		closeDelay,
		withArrow,
		withinPortal,
		events,
		...props,
		children
	});
}
// resources/js/shared/ui/data-display/StatusBadge.tsx
var statusColors = {
	active: "green",
	approved: "green",
	draft: "gray",
	error: "red",
	inactive: "gray",
	pending: "yellow",
	published: "blue",
	rejected: "red"
};
var defaultLabels = {
	active: "Đang hoạt động",
	approved: "Đã duyệt",
	draft: "Bản nháp",
	inactive: "Ngừng hoạt động",
	pending: "Chờ xử lý",
	published: "Đã xuất bản",
	rejected: "Từ chối"
};
function StatusBadge({ status, labels = defaultLabels, ...props }) {
	const key = status.toLocaleLowerCase("en-US");
	return /* @__PURE__ */ jsx(Badge, {
		color: statusColors[key] ?? "gray",
		variant: "light",
		...props,
		children: labels[key] ?? status
	});
}
// resources/js/features/admin/temple-event-category/components/createEventCategoryColumns.tsx
function createEventCategoryColumns(labels) {
	return [{
		accessor: "index",
		title: labels.index,
		sortable: true,
		toggleable: false,
		render: (_category, index) => index + 1
	}, {
		accessor: "event_category_name",
		title: labels.name,
		sortable: true,
		toggleable: false,
		render: (category) => category.event_category_name
	}];
}
function createEventCategoryAdditionalColumns(labels) {
	return [
		{
			accessor: "slug",
			title: labels.slug,
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "display_order",
			title: labels.display_order,
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: labels.status,
			sortable: true,
			toggleable: true,
			render: (category) => /* @__PURE__ */ jsx(StatusBadge, {
				status: category.is_active ? "active" : "inactive",
				labels: {
					active: labels.status_active,
					inactive: labels.status_hidden
				}
			})
		},
		{
			accessor: "created_at",
			title: labels.created_at,
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at_formatted
		},
		{
			accessor: "updated_at",
			title: labels.updated_at,
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at_formatted
		},
		{
			accessor: "actions",
			title: labels.actions,
			textAlign: "right",
			toggleable: false,
			render: (category) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: labels.edit,
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: labels.edit,
						onClick: () => router.visit(category.detail_url),
						"aria-label": `${labels.edit}: ${category.event_category_name}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 17
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: labels.delete,
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: labels.delete,
						onClick: () => router.visit(category.delete_confirmation_url),
						color: "red",
						"aria-label": `${labels.edit}: ${category.event_category_name}`,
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
// resources/js/features/admin/temple-event-category/components/EventCategoryTable.tsx
function EventCategoryTable({ categories, filters, labels, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useMemo(() => createEventCategoryColumns(labels), [labels]);
	const additionalColumns = useMemo(() => createEventCategoryAdditionalColumns(labels), [labels]);
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const sortStatus = {
		columnAccessor: filters.sort_by,
		direction: filters.sort_dir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: categories.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-event-category-columns-v3",
		minWidth: 720,
		fetching,
		emptyTitle: labels.empty_title,
		emptyDescription: labels.empty_description,
		search: {
			value: search,
			label: labels.search,
			placeholder: labels.search_placeholder,
			buttonLabel: labels.search,
			onChange: onSearchChange,
			onSearch
		},
		hasActiveFilters,
		clearFiltersLabel: labels.reset,
		onClearFilters,
		columnVisibility: {
			label: labels.column_visibility,
			resetLabel: labels.reset_columns,
			columns: additionalColumns
		},
		sortStatus,
		onSortStatusChange: (status) => {
			const sortBy = status.sortKey ?? status.columnAccessor;
			if (typeof sortBy === "string") onSortChange(sortBy, status.direction);
		},
		pagination: {
			page: categories.current_page,
			onPageChange,
			totalRecords: categories.total,
			recordsPerPage: categories.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [
				10,
				25,
				50,
				100
			],
			recordsPerPageLabel: labels.per_page,
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${labels.count_label}`
		}
	});
}
// resources/js/shared/ui/data-display/StatCard.tsx
function formatValue(value, locale, options) {
	if (typeof value === "string") return value;
	return new Intl.NumberFormat(locale, options).format(value);
}
function StatCard({ label, value, color = "blue", icon, locale, numberFormatOptions, description, trend, loading = false, iconSize = 42, iconVariant = "light", cardProps, children }) {
	const formattedValue = formatValue(value, locale ?? "vi-VN", numberFormatOptions);
	return /* @__PURE__ */ jsxs(SectionCard, {
		...cardProps,
		children: [/* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "center",
			wrap: "nowrap",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				miw: 0,
				flex: 1,
				children: [
					/* @__PURE__ */ jsx(Text, {
						size: "sm",
						c: "dimmed",
						lineClamp: 1,
						children: label
					}),
					loading ? /* @__PURE__ */ jsx(Skeleton, {
						height: 30,
						width: "60%",
						radius: "sm"
					}) : /* @__PURE__ */ jsx(Text, {
						size: "xl",
						fw: 700,
						className: "tabular-nums",
						lineClamp: 1,
						children: formattedValue
					}),
					description && !loading && /* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						children: description
					}),
					trend && !loading && trend
				]
			}), icon && /* @__PURE__ */ jsx(ThemeIcon, {
				size: iconSize,
				radius: "md",
				variant: iconVariant,
				color,
				flex: "none",
				children: icon
			})]
		}), children]
	});
}
// resources/js/features/admin/temple-event-category/components/TempleEventCategoryStats.tsx
function TempleEventCategoryStats({ labels, locale, totalCategories, totalActive, totalHidden, totalDeleted }) {
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			xs: 2,
			xl: 4
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: labels.total,
				value: totalCategories,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: labels.active_count,
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: labels.hidden_count,
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: labels.deleted_count,
				value: totalDeleted,
				color: "red",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "trash",
					size: 20
				}),
				locale
			})
		]
	});
}
// resources/js/features/admin/temple-event-category/hooks/useTempleEventCategory.ts
var sortableColumns = /* @__PURE__ */ new Set([
	"event_category_name",
	"slug",
	"display_order",
	"is_active",
	"updated_at",
	"created_at"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useTempleEventCategory({ filters, indexUrl, currentPage }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.per_page));
	const [fetching, setFetching] = useState(false);
	useEffect(() => {
		setSearch(filters.search ?? "");
		setPerPage(String(filters.per_page));
	}, [filters.search, filters.per_page]);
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
	function searchCategories() {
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
		searchCategories,
		resetFilters,
		changeSort,
		changePage: (page) => visitIndex({ page }),
		changeRecordsPerPage
	};
}
// resources/js/pages/admin/temple-event-category/index.tsx
function EventCategoryIndex({ categories, totalCategories, totalActive, totalHidden, totalDeletedData, filters, urls, labels }) {
	const { locale } = usePage().props;
	const index = useTempleEventCategory({
		filters,
		indexUrl: urls.index,
		currentPage: categories.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: labels.title,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: labels.title,
					description: labels.description,
					breadcrumbs: [{ label: labels.admin_area }, { label: labels.title }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						"aria-label": labels.create,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: labels.create
					})
				}),
				/* @__PURE__ */ jsx(TempleEventCategoryStats, {
					labels,
					locale,
					totalCategories,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(EventCategoryTable, {
						categories,
						filters,
						labels,
						locale,
						search: index.search,
						fetching: index.fetching,
						hasActiveFilters: index.hasActiveFilters,
						onSearchChange: index.setSearch,
						onSearch: index.searchCategories,
						onClearFilters: index.resetFilters,
						onSortChange: index.changeSort,
						onPageChange: index.changePage,
						onRecordsPerPageChange: index.changeRecordsPerPage
					})
				})
			]
		})
	});
}
export { EventCategoryIndex as default };

//# sourceMappingURL=temple-event-category-Dlpbqb1h.js.map