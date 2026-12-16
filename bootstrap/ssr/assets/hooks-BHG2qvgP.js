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
// resources/js/features/admin/temple-notification-category/utils/categoryFormData.ts
function getCategoryFormData(item) {
	return {
		notification_category_name: item?.notification_category_name ?? "",
		parent_id: item?.parent_id !== null && item?.parent_id !== void 0 ? String(item.parent_id) : "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		is_active: item?.is_active ?? true,
		display_order: item ? String(item.display_order) : "",
		version: item?.version
	};
}
function serializeCategoryFormData(data) {
	const trimmedName = data.notification_category_name.trim();
	const trimmedSlug = data.slug.trim();
	const trimmedDescription = data.description.trim();
	const parsedParentId = data.parent_id.trim() !== "" ? Number(data.parent_id) : null;
	const parsedDisplayOrder = data.display_order.trim() !== "" ? Number(data.display_order) : null;
	return {
		notification_category_name: trimmedName,
		parent_id: parsedParentId,
		slug: trimmedSlug !== "" ? trimmedSlug : null,
		description: trimmedDescription !== "" ? trimmedDescription : null,
		is_active: data.is_active,
		display_order: parsedDisplayOrder,
		...data.version !== void 0 ? { version: data.version } : {}
	};
}
// resources/js/features/admin/temple-notification-category/hooks/useCategoryForm.ts
function useCategoryForm(item) {
	return useCategoryForm$1(item, getCategoryFormData, serializeCategoryFormData);
}
// resources/js/features/admin/temple-notification-category/hooks/useNotificationCategoryAdditionalColumns.tsx
function useNotificationCategoryAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "parent_id",
			title: t("templeNotificationCategory.parentCategory"),
			sortable: true,
			toggleable: true,
			render: (category) => category.parent_name || t("templeNotificationCategory.rootCategory")
		},
		{
			accessor: "depth_level",
			title: t("templeNotificationCategory.depthLevel"),
			textAlign: "center",
			sortable: false,
			toggleable: true,
			render: (category) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: category.depth_level === 1 ? "blue" : category.depth_level === 2 ? "teal" : "violet",
				children: t("templeNotificationCategory.levelBadge", { level: category.depth_level })
			})
		},
		{
			accessor: "slug",
			title: t("templeNotificationCategory.slug"),
			sortable: true,
			toggleable: true,
			render: (category) => category.slug || "—"
		},
		{
			accessor: "display_order",
			title: t("templeNotificationCategory.displayOrder"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_active",
			title: t("templeNotificationCategory.active"),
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
			title: t("templeNotificationCategory.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("templeNotificationCategory.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeNotificationCategory.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (category) => category.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("templeNotificationCategory.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (category) => category.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeNotificationCategory.actions"),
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
						"aria-label": `${t("actions.edit")}: ${category.notification_category_name}`,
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
						"aria-label": `${t("actions.delete")}: ${category.notification_category_name}`,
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
// resources/js/features/admin/temple-notification-category/hooks/useNotificationCategoryColumns.ts
function useNotificationCategoryColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("templeNotificationCategory.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_category, index) => rowOffset + index + 1
	}, {
		accessor: "notification_category_name",
		title: t("templeNotificationCategory.templeNotificationCategoryName"),
		sortable: true,
		toggleable: false,
		render: (category) => category.notification_category_name
	}], [t, rowOffset]);
}
// resources/js/features/admin/temple-notification-category/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	notification_category_name: "notificationCategoryName",
	parent_id: "parentId",
	slug: "slug",
	display_order: "displayOrder",
	is_active: "isActive",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	notificationCategoryName: "notification_category_name",
	notification_category_name: "notification_category_name",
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
// resources/js/features/admin/temple-notification-category/hooks/useTempleNotificationCategory.ts
function useTempleNotificationCategory({ filters, indexUrl, currentPage }) {
	return useCategoryIndex({
		filters,
		indexUrl,
		currentPage,
		defaultSortBy: DEFAULT_SORT_BY,
		sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
		isColumnAccessor
	});
}
export { useNotificationCategoryAdditionalColumns as a, useNotificationCategoryColumns as i, PER_PAGE_OPTIONS as n, useCategoryForm as o, QUERY_TO_SORT_ACCESSOR as r, useTempleNotificationCategory as t };

//# sourceMappingURL=hooks-BHG2qvgP.js.map