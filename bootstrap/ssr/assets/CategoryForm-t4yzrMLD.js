import { Badge, Grid, Stack } from "@mantine/core";
import { o as useCategoryForm } from "./hooks-BHG2qvgP.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/temple-notification-category/components/CategoryForm.tsx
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
				title: t("cards.templeNotificationCategoryFormTitle"),
				description: t("cards.templeNotificationCategoryFormDescription"),
				padding: "md",
				children: /* @__PURE__ */ jsxs(Grid, { children: [
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 8
						},
						children: /* @__PURE__ */ jsx(TextField, {
							label: t("input.labels.templeNotificationCategoryName"),
							placeholder: t("input.placeholders.templeNotificationCategoryName"),
							required: true,
							autoFocus: true,
							minLength: 5,
							maxLength: 255,
							value: form.data.notification_category_name,
							error: form.errors.notification_category_name,
							onChange: (event) => {
								form.setData("notification_category_name", event.currentTarget.value);
								if (form.errors.notification_category_name) form.clearErrors("notification_category_name");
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
							label: t("input.labels.parentNotificationCategory"),
							placeholder: t("input.placeholders.parentNotificationCategory"),
							data: [...parentCategories].sort((a, b) => {
								const aRootId = a.parent_id ?? a.id;
								const bRootId = b.parent_id ?? b.id;
								if (aRootId !== bRootId) return aRootId - bRootId;
								return a.depth_level - b.depth_level || a.id - b.id;
							}).map((cat) => {
								const levelLabel = t("templeNotificationCategory.levelBadge", { level: cat.depth_level });
								const label = cat.depth_level > 1 && cat.parent_name ? `[${levelLabel}] ${cat.parent_name} › ${cat.notification_category_name}` : `[${levelLabel}] ${cat.notification_category_name}`;
								return {
									value: String(cat.id),
									label,
									description: cat.parent_name ? `${t("templeNotificationCategory.parentCategory")}: ${cat.parent_name}` : void 0,
									rightSection: /* @__PURE__ */ jsx(Badge, {
										size: "xs",
										variant: "light",
										color: cat.depth_level === 1 ? "blue" : "teal",
										children: levelLabel
									})
								};
							}),
							value: form.data.parent_id || null,
							error: form.errors.parent_id,
							onChange: (nextValue) => {
								form.setData("parent_id", nextValue ?? "");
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
export { CategoryForm as t };

//# sourceMappingURL=CategoryForm-t4yzrMLD.js.map