import { t as useCategoryForm$1 } from "./useCategoryForm-BkH9aXOj.js";
import { Badge, Group } from "@mantine/core";
import { useMemo } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as useCategoryIndex } from "./useCategoryIndex-DyydAyMa.js";
// resources/js/features/admin/temple-gallery-category/utils/categoryFormData.ts
function getCategoryFormData(item) {
	return {
		parent_id: item?.parent_id ? String(item.parent_id) : "",
		gallery_category_name: item?.gallery_category_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		cover_image: item?.cover_image ?? null,
		remove_cover_image: false,
		is_active: item?.is_active ?? true,
		display_order: item ? String(item.display_order) : "",
		version: item?.version
	};
}
function serializeCategoryFormData(data) {
	const trimmedName = data.gallery_category_name.trim();
	const trimmedSlug = data.slug.trim();
	const trimmedDescription = data.description.trim();
	const parsedDisplayOrder = data.display_order.trim() !== "" ? Number(data.display_order) : null;
	return {
		parent_id: data.parent_id.trim() !== "" ? Number(data.parent_id) : null,
		gallery_category_name: trimmedName,
		slug: trimmedSlug !== "" ? trimmedSlug : null,
		description: trimmedDescription !== "" ? trimmedDescription : null,
		cover_image: data.cover_image,
		remove_cover_image: data.remove_cover_image,
		is_active: data.is_active,
		display_order: parsedDisplayOrder,
		...data.version !== void 0 ? {
			version: data.version,
			_method: "put"
		} : {}
	};
}
// resources/js/features/admin/temple-gallery-category/hooks/useCategoryForm.ts
function useCategoryForm(item) {
	return useCategoryForm$1(item, getCategoryFormData, serializeCategoryFormData);
}
// resources/js/features/admin/temple-gallery-category/hooks/useGalleryCategoryAdditionalColumns.tsx
function useGalleryCategoryAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "parent_id",
			title: t("templeGalleryCategory.parentCategory"),
			sortable: true,
			toggleable: true,
			render: (category) => category.parent_name || t("templeGalleryCategory.rootCategory")
		},
		{
			accessor: "slug",
			title: t("templeGalleryCategory.slug"),
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "depth_level",
			title: t("templeGalleryCategory.depthLevel"),
			textAlign: "center",
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => /* @__PURE__ */ jsx(Badge, {
				size: "xs",
				variant: "light",
				color: "gray",
				children: category.depth_level
			})
		},
		{
			accessor: "display_order",
			title: t("templeGalleryCategory.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: t("templeGalleryCategory.active"),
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
			title: t("templeGalleryCategory.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("templeGalleryCategory.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeGalleryCategory.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("templeGalleryCategory.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeGalleryCategory.actions"),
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
						"aria-label": `${t("actions.edit")}: ${category.gallery_category_name}`,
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
						"aria-label": `${t("actions.delete")}: ${category.gallery_category_name}`,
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
// resources/js/features/admin/temple-gallery-category/hooks/useGalleryCategoryColumns.ts
function useGalleryCategoryColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeGalleryCategory.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_category, index) => rowOffset + index + 1
	}, {
		accessor: "gallery_category_name",
		title: t("templeGalleryCategory.templeGalleryCategoryName"),
		sortable: true,
		toggleable: false,
		render: (category) => category.gallery_category_name
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-gallery-category/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var SORT_ACCESSOR_TO_QUERY = {
	gallery_category_name: "galleryCategoryName",
	parent_id: "parentId",
	slug: "slug",
	display_order: "displayOrder",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	galleryCategoryName: "gallery_category_name",
	gallery_category_name: "gallery_category_name",
	parentId: "parent_id",
	parent_id: "parent_id",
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
// resources/js/features/admin/temple-gallery-category/hooks/useTempleGalleryCategory.ts
function useTempleGalleryCategory({ filters, indexUrl, currentPage }) {
	return useCategoryIndex({
		filters,
		indexUrl,
		currentPage,
		defaultSortBy: DEFAULT_SORT_BY,
		sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
		isColumnAccessor
	});
}
export { useCategoryForm as a, useGalleryCategoryAdditionalColumns as i, QUERY_TO_SORT_ACCESSOR as n, useGalleryCategoryColumns as r, useTempleGalleryCategory as t };

//# sourceMappingURL=hooks-hDCGo4Qh.js.map