import { Grid, Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/CategoryForm-BAoVr5jM.js
import { o as useCategoryForm } from "./hooks-wQDZbjXH.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-Dzs6CFeI.js";
import { n as NumberField, t as TextareaField } from "./TextareaField-CxVBuQoc.js";
========
import { o as useCategoryForm } from "./hooks-CUurRHrT.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-DlYTWFki.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/CategoryForm-COe7ENqU 3.js
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/CategoryForm-BAoVr5jM.js
import { o as SectionCard } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/CategoryForm-COe7ENqU 3.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/temple-event-category/components/CategoryForm.tsx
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
				title: t("cards.templeEventCategoryFormTitle"),
				description: t("cards.templeEventCategoryFormDescription"),
				padding: "md",
				children: /* @__PURE__ */ jsxs(Grid, { children: [
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 8
						},
						children: /* @__PURE__ */ jsx(TextField, {
							label: t("input.labels.templeEventCategoryName"),
							placeholder: t("input.placeholders.templeEventCategoryName"),
							required: true,
							autoFocus: true,
							minLength: 5,
							maxLength: 255,
							value: form.data.event_category_name,
							error: form.errors.event_category_name,
							onChange: (event) => {
								form.setData("event_category_name", event.currentTarget.value);
								if (form.errors.event_category_name) form.clearErrors("event_category_name");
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

<<<<<<<< HEAD:bootstrap/ssr/assets/CategoryForm-BAoVr5jM.js
//# sourceMappingURL=CategoryForm-BAoVr5jM.js.map
========
//# sourceMappingURL=CategoryForm-COe7ENqU.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/CategoryForm-COe7ENqU 3.js
