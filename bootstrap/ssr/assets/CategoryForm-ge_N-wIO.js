import { Grid, Stack } from "@mantine/core";
import { o as useCategoryForm } from "./hooks-CyKmUrJP.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/retreat-category/components/CategoryForm.tsx
function CategoryForm({ item, indexUrl, actionUrl, deleteUrl }) {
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
				title: t("cards.retreatCategoryFormTitle"),
				description: t("cards.retreatCategoryFormDescription"),
				padding: "md",
				children: /* @__PURE__ */ jsxs(Grid, { children: [
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 8
						},
						children: /* @__PURE__ */ jsx(TextField, {
							label: t("input.labels.retreatCategoryName"),
							placeholder: t("input.placeholders.retreatCategoryName"),
							required: true,
							autoFocus: true,
							minLength: 5,
							maxLength: 255,
							value: form.data.retreat_category_name,
							error: form.errors.retreat_category_name,
							onChange: (event) => {
								form.setData("retreat_category_name", event.currentTarget.value);
								if (form.errors.retreat_category_name) form.clearErrors("retreat_category_name");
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
					label: t("actions.back")
				},
				save: {
					label: item ? t("actions.update") : t("actions.create"),
					loading: form.processing,
					disabled: form.processing
				},
				delete: item && deleteUrl ? {
					show: true,
					href: deleteUrl,
					label: t("actions.delete")
				} : void 0,
				scrollTopLabel: t("actions.scrollToTop")
			})]
		})
	});
}
export { CategoryForm as t };

//# sourceMappingURL=CategoryForm-ge_N-wIO.js.map