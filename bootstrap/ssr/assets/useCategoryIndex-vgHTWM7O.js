import { router, useForm } from "@inertiajs/react";
import { useCallback, useEffect, useRef, useState } from "react";
// resources/js/features/admin/shared/category/useCategoryForm.ts
function useCategoryForm(item, getInitialData, serializeData) {
	const form = useForm(getInitialData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	const getInitialDataRef = useRef(getInitialData);
	const serializeDataRef = useRef(serializeData);
	useEffect(() => {
		itemRef.current = item;
		getInitialDataRef.current = getInitialData;
		serializeDataRef.current = serializeData;
	}, [
		item,
		getInitialData,
		serializeData
	]);
	useEffect(() => {
		transform((data) => serializeDataRef.current(data));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getInitialDataRef.current(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	return form;
}
// resources/js/features/admin/shared/category/constants.ts
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
function buildCategoryActionUrls(indexUrl, id) {
	const base = indexUrl.replace(/\/+$/, "");
	return {
		detailUrl: `${base}/${id}`,
		deleteConfirmationUrl: `${base}/${id}/delete`
	};
}
// resources/js/features/admin/shared/category/useCategoryIndex.ts
function useCategoryIndex({ filters, indexUrl, currentPage, defaultSortBy, sortAccessorToQuery, isColumnAccessor }) {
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
			sortBy: defaultSortBy,
			sortDir: DEFAULT_SORT_DIR,
			perPage: 10,
			page: 1
		}, true);
	}, [visitIndex, defaultSortBy]);
	const changeSort = useCallback((accessor, direction) => {
		if (!isColumnAccessor(accessor)) return;
		visitIndex({
			sortBy: sortAccessorToQuery[accessor],
			sortDir: direction,
			page: 1
		});
	}, [
		visitIndex,
		isColumnAccessor,
		sortAccessorToQuery
	]);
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
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || filters.sortBy !== defaultSortBy || filters.sortDir !== "desc" || Number(perPage) !== 10,
		searchCategories,
		resetFilters,
		changeSort,
		changePage,
		changeRecordsPerPage,
		navigateToDetail,
		navigateToDelete
	};
}
export { PER_PAGE_OPTIONS as n, useCategoryForm as r, useCategoryIndex as t };

//# sourceMappingURL=useCategoryIndex-vgHTWM7O.js.map