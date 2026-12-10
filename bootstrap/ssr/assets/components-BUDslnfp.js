import { Grid, Group, SimpleGrid, Stack } from "@mantine/core";
import { router, useForm } from "@inertiajs/react";
import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-Ch6hUJr1.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/components-B6i5GRoi.js
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { i as AppTooltip } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-Dzs6CFeI.js";
import { t as AppCombobox } from "./AppCombobox-BEn1M5sQ.js";
import { n as NumberField, t as TextareaField } from "./TextareaField-CxVBuQoc.js";
========
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
import { i as AppTooltip } from "./PageHeader-BxuSy-wg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-DlYTWFki.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/components-BUDslnfp.js
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/components-B6i5GRoi.js
import { t as StatCard } from "./StatCard-SNvM2-Mj.js";
import { t as DataTable } from "./DataTable-yQ97VrJU.js";
// resources/js/features/admin/temple-scripture-category/utils/categoryFormData.ts
========
import { t as StatCard } from "./StatCard-BpfwZm0D.js";
import { t as DataTable } from "./DataTable-CG6MzSWd.js";
// resources/js/features/admin/dharma-voice-category/utils/categoryFormData.ts
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/components-BUDslnfp.js
function getCategoryFormData(item) {
	return {
		parent_id: item?.parent_id ? String(item.parent_id) : "",
		scripture_category_name: item?.scripture_category_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		is_active: item?.is_active ?? true,
		display_order: item ? String(item.display_order) : "",
		version: item?.version
	};
}
function serializeCategoryFormData(data) {
	const trimmedName = data.scripture_category_name.trim();
	const trimmedSlug = data.slug.trim();
	const trimmedDescription = data.description.trim();
	const parsedParentId = data.parent_id.trim() !== "" ? Number(data.parent_id) : null;
	const parsedDisplayOrder = data.display_order.trim() !== "" ? Number(data.display_order) : null;
	return {
		parent_id: parsedParentId,
		scripture_category_name: trimmedName,
		slug: trimmedSlug !== "" ? trimmedSlug : null,
		description: trimmedDescription !== "" ? trimmedDescription : null,
		is_active: data.is_active,
		display_order: parsedDisplayOrder,
		...data.version !== void 0 ? { version: data.version } : {}
	};
}
// resources/js/features/admin/temple-scripture-category/hooks/useCategoryForm.ts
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
// resources/js/features/admin/temple-scripture-category/hooks/useScriptureCategoryAdditionalColumns.tsx
function useScriptureCategoryAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "parent_name",
			title: t("templeScriptureCategory.parentCategory"),
			sortable: false,
			toggleable: true,
			render: (category) => category.parent_name || "—"
		},
		{
			accessor: "slug",
			title: t("templeScriptureCategory.slug"),
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "display_order",
			title: t("templeScriptureCategory.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: t("templeScriptureCategory.active"),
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
			title: t("templeScriptureCategory.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("templeScriptureCategory.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeScriptureCategory.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("templeScriptureCategory.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeScriptureCategory.actions"),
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
						"aria-label": `${t("actions.edit")}: ${category.scripture_category_name}`,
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
						"aria-label": `${t("actions.delete")}: ${category.scripture_category_name}`,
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
// resources/js/features/admin/temple-scripture-category/hooks/useScriptureCategoryColumns.ts
function useScriptureCategoryColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeScriptureCategory.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_category, index) => rowOffset + index + 1
	}, {
		accessor: "scripture_category_name",
		title: t("templeScriptureCategory.scriptureCategoryName"),
		sortable: true,
		toggleable: false,
		render: (category) => category.scripture_category_name
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-scripture-category/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	scripture_category_name: "scriptureCategoryName",
	slug: "slug",
	display_order: "displayOrder",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	scriptureCategoryName: "scripture_category_name",
	scripture_category_name: "scripture_category_name",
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
// resources/js/features/admin/temple-scripture-category/hooks/useTempleScriptureCategory.ts
function useTempleScriptureCategory({ filters, indexUrl, currentPage }) {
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
// resources/js/features/admin/temple-scripture-category/components/CategoryForm.tsx
function CategoryForm({ item, parentCategories, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const form = useCategoryForm(item);
	function submit(event) {
		event.preventDefault();
		if (item) {
			form.put(actionUrl, { preserveScroll: true });
			return;
		}
		form.post(actionUrl, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(SectionCard, {
				title: t("cards.templeScriptureCategoryFormTitle"),
				description: t("cards.templeScriptureCategoryFormDescription"),
				padding: "md",
				children: /* @__PURE__ */ jsxs(Grid, { children: [
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 8
						},
						children: /* @__PURE__ */ jsx(TextField, {
							label: t("input.labels.templeScriptureCategoryName"),
							placeholder: t("input.placeholders.templeScriptureCategoryName"),
							required: true,
							autoFocus: true,
							minLength: 2,
							maxLength: 255,
							value: form.data.scripture_category_name,
							error: form.errors.scripture_category_name,
							onChange: (event) => {
								form.setData("scripture_category_name", event.currentTarget.value);
								if (form.errors.scripture_category_name) form.clearErrors("scripture_category_name");
							}
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 4
						},
						children: /* @__PURE__ */ jsx(NumberField, {
							label: t("input.labels.displayOrder"),
							placeholder: t("input.placeholders.displayOrder"),
							min: 1,
							max: 9998,
							value: form.data.display_order,
							error: form.errors.display_order,
							onChange: (value) => {
								form.setData("display_order", value === "" ? "" : String(value));
								if (form.errors.display_order) form.clearErrors("display_order");
							}
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(AppCombobox, {
							label: t("input.labels.parentCategory"),
							placeholder: t("input.placeholders.parentCategory"),
							description: t("templeScriptureCategory.parentCategoryHint"),
							data: parentCategories.map((category) => {
								const indent = category.level > 1 ? `${"— ".repeat(category.level - 1)}` : "";
								const levelLabel = t("templeScriptureCategory.levelBadge", { level: category.level });
								return {
									value: String(category.id),
									label: `${indent}${category.scripture_category_name} (${levelLabel})`,
									disabled: !category.is_active || !category.can_be_parent
								};
							}),
							value: form.data.parent_id || null,
							error: form.errors.parent_id,
							onChange: (value) => {
								form.setData("parent_id", value ?? "");
								if (form.errors.parent_id) form.clearErrors("parent_id");
							},
							searchable: true,
							clearable: true
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(TextField, {
							label: t("input.labels.slug"),
							placeholder: t("input.placeholders.slug"),
							maxLength: 255,
							value: form.data.slug,
							error: form.errors.slug,
							description: t("input.helptexts.slug"),
							onChange: (event) => {
								form.setData("slug", event.currentTarget.value);
								if (form.errors.slug) form.clearErrors("slug");
							}
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(TextareaField, {
							label: t("input.labels.description"),
							placeholder: t("input.placeholders.description"),
							value: form.data.description,
							error: form.errors.description,
							maxLength: 2e3,
							onChange: (event) => {
								form.setData("description", event.currentTarget.value);
								if (form.errors.description) form.clearErrors("description");
							}
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(SwitchField, {
							label: t("input.labels.active"),
							description: t("input.helptexts.active"),
							checked: form.data.is_active,
							error: form.errors.is_active,
							onChange: (event) => {
								form.setData("is_active", event.currentTarget.checked);
								if (form.errors.is_active) form.clearErrors("is_active");
							}
						})
					})
				] })
			}), /* @__PURE__ */ jsx(AppActions, {
				back: {
					href: indexUrl,
					label: t("actions.backToList")
				},
				save: {
					loading: form.processing,
					label: t("actions.save")
				},
				delete: item && deleteUrl ? {
					show: true,
					href: deleteUrl,
					label: t("actions.delete")
				} : false,
				scrollTopLabel: t("actions.scrollToTop")
			})]
		})
	});
}
// resources/js/features/admin/temple-scripture-category/components/TempleScriptureCategoryStats.tsx
function TempleScriptureCategoryStats({ locale, totalCategories, totalActive, totalHidden, totalDeleted }) {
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
				label: t("templeScriptureCategory.totalCategories"),
				value: totalCategories,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "category",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScriptureCategory.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScriptureCategory.hiddenCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("templeScriptureCategory.deletedCount"),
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
// resources/js/features/admin/temple-scripture-category/components/TempleScriptureCategoryTable.tsx
function TempleScriptureCategoryTable({ categories, filters, locale, search, fetching, hasActiveFilters, onSearchChange, onSearch, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const columns = useScriptureCategoryColumns({ rowOffset: (categories.current_page - 1) * categories.per_page });
	const additionalColumns = useScriptureCategoryAdditionalColumns({
		onEdit,
		onDelete
	});
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: categories.data,
		idAccessor: "id",
		storeColumnsKey: "admin-temple-scripture-category-columns-v1",
		minWidth: 720,
		fetching,
		emptyTitle: t("templeScriptureCategory.noRecordsFound"),
		emptyDescription: t("templeScriptureCategory.emptyDescription"),
		search: {
			value: search,
			label: t("templeScriptureCategory.search"),
			placeholder: t("templeScriptureCategory.placeholderSearch"),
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
			page: categories.current_page,
			onPageChange,
			totalRecords: categories.total,
			recordsPerPage: categories.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			recordsPerPageLabel: t("templeScriptureCategory.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("templeScriptureCategory.countLabel")}`
		}
	});
}
export { useTempleScriptureCategory as i, TempleScriptureCategoryStats as n, CategoryForm as r, TempleScriptureCategoryTable as t };

<<<<<<<< HEAD:bootstrap/ssr/assets/components-B6i5GRoi.js
//# sourceMappingURL=components-B6i5GRoi.js.map
========
//# sourceMappingURL=components-BUDslnfp.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/components-BUDslnfp.js
