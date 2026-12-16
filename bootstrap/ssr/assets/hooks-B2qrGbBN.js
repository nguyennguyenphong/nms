import { t as useCategoryForm$1 } from "./useCategoryForm-BkH9aXOj.js";
import { Group } from "@mantine/core";
import { useMemo } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as useCategoryIndex } from "./useCategoryIndex-DyydAyMa.js";
// resources/js/features/admin/temple-news-category/utils/categoryFormData.ts
function getCategoryFormData(item) {
	return {
		news_category_name: item?.news_category_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		is_active: item?.is_active ?? true,
		display_order: item ? String(item.display_order) : "",
		version: item?.version
	};
}
function serializeCategoryFormData(data) {
	const trimmedName = data.news_category_name.trim();
	const trimmedSlug = data.slug.trim();
	const trimmedDescription = data.description.trim();
	const parsedDisplayOrder = data.display_order.trim() !== "" ? Number(data.display_order) : null;
	return {
		news_category_name: trimmedName,
		slug: trimmedSlug !== "" ? trimmedSlug : null,
		description: trimmedDescription !== "" ? trimmedDescription : null,
		is_active: data.is_active,
		display_order: parsedDisplayOrder,
		...data.version !== void 0 ? { version: data.version } : {}
	};
}
// resources/js/features/admin/temple-news-category/hooks/useCategoryForm.ts
function useCategoryForm(item) {
	return useCategoryForm$1(item, getCategoryFormData, serializeCategoryFormData);
}
// resources/js/features/admin/temple-news-category/hooks/useNewsCategoryAdditionalColumns.tsx
function useNewsCategoryAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "slug",
			title: t("templeNewsCategory.slug"),
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "display_order",
			title: t("templeNewsCategory.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: t("templeNewsCategory.active"),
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
			title: t("templeNewsCategory.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("templeNewsCategory.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeNewsCategory.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("templeNewsCategory.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeNewsCategory.actions"),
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
						"aria-label": `${t("actions.edit")}: ${category.news_category_name}`,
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
						"aria-label": `${t("actions.delete")}: ${category.news_category_name}`,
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
// resources/js/features/admin/temple-news-category/hooks/useNewsCategoryColumns.ts
function useNewsCategoryColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeNewsCategory.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_category, index) => rowOffset + index + 1
	}, {
		accessor: "news_category_name",
		title: t("templeNewsCategory.templeNewsCategoryName"),
		sortable: true,
		toggleable: false,
		render: (category) => category.news_category_name
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-news-category/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	news_category_name: "newsCategoryName",
	slug: "slug",
	display_order: "displayOrder",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	newsCategoryName: "news_category_name",
	news_category_name: "news_category_name",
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
// resources/js/features/admin/temple-news-category/hooks/useTempleNewsCategory.ts
function useTempleNewsCategory({ filters, indexUrl, currentPage }) {
	return useCategoryIndex({
		filters,
		indexUrl,
		currentPage,
		defaultSortBy: DEFAULT_SORT_BY,
		sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
		isColumnAccessor
	});
}
export { useNewsCategoryAdditionalColumns as a, useNewsCategoryColumns as i, PER_PAGE_OPTIONS as n, useCategoryForm as o, QUERY_TO_SORT_ACCESSOR as r, useTempleNewsCategory as t };

//# sourceMappingURL=hooks-B2qrGbBN.js.map