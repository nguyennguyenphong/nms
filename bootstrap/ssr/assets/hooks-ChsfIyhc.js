import { router, useForm } from "@inertiajs/react";
import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import { Group } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-Ch6hUJr1.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/hooks-ChsfIyhc.js
import { s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { i as AppTooltip } from "./PageHeader-DS4L4a9T.js";
========
import { i as Icon } from "./LanguageSwitcher-D2xrrzH7.js";
import { i as AppTooltip } from "./PageHeader-BxuSy-wg.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/hooks-CUurRHrT 2.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/retreat-category/utils/categoryFormData.ts
function getRetreatCategoryFormData(item) {
	return {
		retreat_category_name: item?.retreat_category_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		is_active: item?.is_active ?? true,
		display_order: item ? String(item.display_order) : "",
		version: item?.version
	};
}
// resources/js/features/admin/retreat-category/hooks/useCategoryForm.ts
function useCategoryForm(item) {
	const form = useForm(getRetreatCategoryFormData(item));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getRetreatCategoryFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.id,
		item?.version,
		setData,
		setDefaults
	]);
	return form;
}
// resources/js/features/admin/retreat-category/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	retreat_category_name: "retreatCategoryName",
	slug: "slug",
	display_order: "displayOrder",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	retreatCategoryName: "retreat_category_name",
	retreat_category_name: "retreat_category_name",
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
function buildRetreatCategoryActionUrls(indexUrl, id) {
	const base = indexUrl.replace(/\/+$/, "");
	return {
		detailUrl: `${base}/${id}`,
		deleteConfirmationUrl: `${base}/${id}/delete`
	};
}
// resources/js/features/admin/retreat-category/hooks/useRetreatCategory.ts
function useRetreatCategory({ filters, indexUrl, currentPage }) {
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
		const { detailUrl } = buildRetreatCategoryActionUrls(indexUrl, category.id);
		router.visit(detailUrl);
	}, [indexUrl]);
	const navigateToDelete = useCallback((category) => {
		const { deleteConfirmationUrl } = buildRetreatCategoryActionUrls(indexUrl, category.id);
		router.visit(deleteConfirmationUrl);
	}, [indexUrl]);
	return {
		search,
		setSearch,
		perPage,
		fetching,
		hasActiveFilters: Boolean(filters.search || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || filters.perPage !== 10),
		searchCategories,
		resetFilters,
		changeSort,
		changePage,
		changeRecordsPerPage,
		navigateToDetail,
		navigateToDelete
	};
}
// resources/js/features/admin/retreat-category/hooks/useRetreatCategoryAdditionalColumns.tsx
function useRetreatCategoryAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "slug",
			title: t("retreatCategory.slug"),
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "display_order",
			title: t("retreatCategory.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: t("retreatCategory.active"),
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
			title: t("retreatCategory.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("retreatCategory.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("retreatCategory.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("retreatCategory.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("retreatCategory.actions"),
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
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 16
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
						onClick: () => onDelete(category),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				})]
			})
		}
	], [
		onDelete,
		onEdit,
		t
	]);
}
// resources/js/features/admin/retreat-category/hooks/useRetreatCategoryColumns.ts
function useRetreatCategoryColumns({ rowOffset }) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("retreatCategory.index"),
		width: 68,
		textAlign: "center",
		sortable: false,
		toggleable: false,
		render: (_category, index) => rowOffset + index + 1
	}, {
		accessor: "retreat_category_name",
		title: t("retreatCategory.retreatCategoryName"),
		sortable: true,
		toggleable: false
	}], [rowOffset, t]);
}
export { QUERY_TO_SORT_ACCESSOR as a, PER_PAGE_OPTIONS as i, useRetreatCategoryAdditionalColumns as n, useCategoryForm as o, useRetreatCategory as r, useRetreatCategoryColumns as t };

<<<<<<<< HEAD:bootstrap/ssr/assets/hooks-ChsfIyhc.js
//# sourceMappingURL=hooks-ChsfIyhc.js.map
========
//# sourceMappingURL=hooks-CUurRHrT.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/hooks-CUurRHrT 2.js
