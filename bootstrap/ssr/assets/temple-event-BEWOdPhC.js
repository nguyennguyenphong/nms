import { router, usePage } from "@inertiajs/react";
import { Group, SimpleGrid, Stack } from "@mantine/core";
import { useEffect, useMemo, useState } from "react";
import { c as useTranslation, i as Icon, s as SectionCard } from "./LanguageSwitcher-Dfh3BNa4.js";
import { n as StatusBadge, r as AppActionIcon, t as StatCard } from "./StatCard-Hzfu7Wnm.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-CzB0NSoe.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as DataTable } from "./DataTable-FMWyL2we.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
// resources/js/features/admin/temple-event/components/createEventColumns.tsx
function createEventColumns() {
	return [{
		accessor: "index",
		title: "STT",
		sortable: false,
		toggleable: false,
		render: (_event, index) => index + 1
	}, {
		accessor: "title",
		title: "Tên sự kiện",
		sortable: true,
		toggleable: false,
		render: (event) => event.title
	}];
}
function createEventAdditionalColumns() {
	return [
		{
			accessor: "slug",
			title: "Đường dẫn tĩnh",
			sortable: true,
			toggleable: true,
			render: (event) => event.slug || "—"
		},
		{
			accessor: "event_type",
			title: "Loại sự kiện",
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.event_type || "—"
		},
		{
			accessor: "description",
			title: "Mô tả",
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.description || "—"
		},
		{
			accessor: "start_date",
			title: "Ngày bắt đầu",
			sortable: false,
			toggleable: true,
			render: (event) => event.start_date || "—"
		},
		{
			accessor: "end_date",
			title: "Ngày kết thúc",
			sortable: false,
			toggleable: true,
			render: (event) => event.end_date || "—"
		},
		{
			accessor: "max_participants",
			title: "Số lượng người tham gia tối đa",
			sortable: false,
			toggleable: true,
			render: (event) => event.max_participants || "—"
		},
		{
			accessor: "location",
			title: "Địa điểm",
			sortable: false,
			toggleable: true,
			render: (event) => event.location || "—"
		},
		{
			accessor: "status",
			title: "Trạng thái",
			sortable: true,
			toggleable: true,
			render: (event) => /* @__PURE__ */ jsx(StatusBadge, {
				status: event.status === "published" || event.status === "active" ? "active" : "inactive",
				labels: {
					active: "Hiển thị",
					inactive: "Ẩn"
				}
			})
		},
		{
			accessor: "created_at",
			title: "Ngày tạo",
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.created_at_formatted
		},
		{
			accessor: "created_name",
			title: "Người tạo",
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: "Ngày cập nhật",
			sortable: true,
			toggleable: true,
			render: (event) => event.updated_at_formatted
		},
		{
			accessor: "updated_name",
			title: "Người cập nhật",
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (event) => event.updated_name || "—"
		},
		{
			accessor: "actions",
			title: "Thao tác",
			textAlign: "right",
			toggleable: false,
			render: (event) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: "Chỉnh sửa",
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: "Chỉnh sửa",
						onClick: () => router.visit(event.detail_url),
						"aria-label": `Chỉnh sửa: ${event.title}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 17
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: "Xóa",
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						title: "Xóa",
						onClick: () => router.visit(event.delete_confirmation_url),
						"aria-label": `Xóa: ${event.title}`,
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
// resources/js/features/admin/temple-event/components/EventTable.tsx
function EventTable({ events, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange }) {
	const columns = useMemo(() => createEventColumns(), []);
	const additionalColumns = useMemo(() => createEventAdditionalColumns(), []);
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
		storeColumnsKey: "admin-temple-event-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("table.empty_title"),
		emptyDescription: t("table.empty_description"),
		search: {
			value: search,
			label: t("input.labels.search"),
			placeholder: t("input.placeholder.search"),
			buttonLabel: t("input.placeholder.search"),
			onChange: onSearchChange,
			onSearch
		},
		hasActiveFilters,
		clearFiltersLabel: "Xóa bộ lọc",
		onClearFilters,
		columnVisibility: {
			label: "Cấu hình cột",
			resetLabel: "Khôi phục mặc định",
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
			recordsPerPageLabel: "Số dòng mỗi trang",
			paginationText: ({ from, to, totalRecords }) => `Hiển thị ${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`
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
				label: t("stats.total"),
				value: totalEvents,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("stats.active"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("stats.hidden"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				})
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("stats.deleted"),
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
		title: "Quản lý sự kiện",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: "Quản lý sự kiện",
					description: "Quản lý toàn bộ thông tin sự kiện trên hệ thống, bao gồm việc tạo mới, cập nhật, theo dõi và kiểm soát nội dung sự kiện. Hỗ trợ tổ chức, phân loại, quản lý thời gian, địa điểm, hình ảnh và trạng thái hiển thị của sự kiện, đảm bảo thông tin được quản lý tập trung, chính xác và nhất quán trên website.",
					breadcrumbs: [{ label: "Quản trị" }, { label: "Sự kiện" }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.add")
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

//# sourceMappingURL=temple-event-BEWOdPhC.js.map