import { router, useForm } from "@inertiajs/react";
import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import { Group } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-Ch6hUJr1.js";
import { i as Icon } from "./LanguageSwitcher-gf3Hrzpy.js";
import { i as AppTooltip } from "./PageHeader-BoRCNhXb.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/temple-event-category/utils/categoryFormData.ts
function getCategoryFormData(item) {
	return {
		event_category_name: item?.event_category_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		is_active: item?.is_active ?? true,
		display_order: item ? String(item.display_order) : "",
		version: item?.version
	};
}
function serializeCategoryFormData(data) {
	const trimmedName = data.event_category_name.trim();
	const trimmedSlug = data.slug.trim();
	const trimmedDescription = data.description.trim();
	const parsedDisplayOrder = data.display_order.trim() !== "" ? Number(data.display_order) : null;
	return {
		event_category_name: trimmedName,
		slug: trimmedSlug !== "" ? trimmedSlug : null,
		description: trimmedDescription !== "" ? trimmedDescription : null,
		is_active: data.is_active,
		display_order: parsedDisplayOrder,
		...data.version !== void 0 ? { version: data.version } : {}
	};
}
// resources/js/features/admin/temple-event-category/hooks/useCategoryForm.ts
function useCategoryForm(item) {
	const form = useForm(getCategoryFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeCategoryFormData(data));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getCategoryFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	return form;
}
// resources/js/features/admin/temple-event-category/hooks/useEventCategoryAdditionalColumns.tsx
function useEventCategoryAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "slug",
			title: t("templeEventCategory.slug"),
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "display_order",
			title: t("templeEventCategory.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: t("templeEventCategory.active"),
			sortable: true,
			toggleable: true,
			render: (category) => /* @__PURE__ */ jsx(StatusBadge, {
				status: category.is_active ? "active" : "inactive",
				labels: {
					active: t("stats.active"),
					inactive: t("stats.hidden")
				}
			})
		},
		{
			accessor: "created_at",
			title: t("templeEventCategory.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("templeEventCategory.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeEventCategory.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("templeEventCategory.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeEventCategory.actions"),
			textAlign: "right",
			toggleable: false,
			render: (category) => /* @__PURE__ */ jsxs(Group, {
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
						onClick: () => onEdit(category),
						"aria-label": `${t("actions.edit")}: ${category.event_category_name}`,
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
						onClick: () => onDelete(category),
						color: "red",
						"aria-label": `${t("actions.delete")}: ${category.event_category_name}`,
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
// resources/js/features/admin/temple-event-category/hooks/useEventCategoryColumns.ts
function useEventCategoryColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeEventCategory.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_category, index) => rowOffset + index + 1
	}, {
		accessor: "event_category_name",
		title: t("templeEventCategory.templeEventCategoryName"),
		sortable: true,
		toggleable: false,
		render: (category) => category.event_category_name
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-event-category/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	event_category_name: "eventCategoryName",
	slug: "slug",
	display_order: "displayOrder",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	eventCategoryName: "event_category_name",
	event_category_name: "event_category_name",
	slug: "slug",
	displayOrder: "display_order",
	display_order: "display_order",
	isActive: "is_active",
	is_active: "is_active",
	createdAt: "created_at",
	created_at: "created_at",
	updatedAt: "updated_at",
	updated_at: "updated_at"
};
function isColumnAccessor(value) {
	return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
function buildCategoryActionUrls(indexUrl, id) {
	const base = indexUrl.replace(/\/+$/, "");
	return {
		detailUrl: `${base}/${id}`,
		deleteConfirmationUrl: `${base}/${id}/delete`
	};
}
// resources/js/features/admin/temple-event-category/hooks/useTempleEventCategory.ts
function useTempleEventCategory({ filters, indexUrl, currentPage }) {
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
	const searchCategories = useCallback(() => {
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
		if (!isColumnAccessor(accessor)) return;
		visitIndex({
			sortBy: SORT_ACCESSOR_TO_QUERY[accessor],
			sortDir: direction,
			page: 1
		});
	}, [visitIndex]);
	const changePage = useCallback((page) => {
		visitIndex({ page });
	}, [visitIndex]);
	const changeRecordsPerPage = useCallback((value) => {
		setPerPage(String(value));
		visitIndex({
			perPage: value,
			page: 1
		});
	}, [visitIndex]);
	const navigateToDetail = useCallback((category) => {
		const { detailUrl } = buildCategoryActionUrls(indexUrl, category.id);
		router.visit(detailUrl);
	}, [indexUrl]);
	const navigateToDelete = useCallback((category) => {
		const { deleteConfirmationUrl } = buildCategoryActionUrls(indexUrl, category.id);
		router.visit(deleteConfirmationUrl);
	}, [indexUrl]);
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || Number(perPage) !== 10,
		searchCategories,
		resetFilters,
		changeSort,
		changePage,
		changeRecordsPerPage,
		navigateToDetail,
		navigateToDelete
	};
}
export { useEventCategoryAdditionalColumns as a, useEventCategoryColumns as i, PER_PAGE_OPTIONS as n, useCategoryForm as o, QUERY_TO_SORT_ACCESSOR as r, useTempleEventCategory as t };

//# sourceMappingURL=hooks-DIW6ee34.js.map