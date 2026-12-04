import { Grid, NumberInput, Stack, Switch } from "@mantine/core";
import { useForm } from "@inertiajs/react";
import { useEffect } from "react";
import { t as AppActions } from "./AppActions-DJL1LArd.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { a as SectionCard } from "./LanguageSwitcher-BmUIK2rO.js";
// resources/js/shared/ui/forms/SwitchField.tsx
function SwitchField(props) {
	return /* @__PURE__ */ jsx(Switch, { ...props });
}
// resources/js/shared/ui/forms/NumberField.tsx
function NumberField(props) {
	return /* @__PURE__ */ jsx(NumberInput, {
		...props,
		radius: "md",
		size: "sm"
	});
}
// resources/js/features/admin/temple-event-category/components/CategoryForm.tsx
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
function CategoryForm({ item, labels, indexUrl, actionUrl, deleteUrl }) {
	const form = useForm(getCategoryFormData(item));
	const { setData, setDefaults } = form;
	useEffect(() => {
		if (!item) return;
		const latestData = getCategoryFormData(item);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		if (item) {
			form.put(actionUrl);
			return;
		}
		form.post(actionUrl);
	}
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(SectionCard, {
				title: labels.form_section,
				padding: "md",
				children: /* @__PURE__ */ jsx(Stack, {
					gap: "md",
					children: /* @__PURE__ */ jsxs(Grid, { children: [
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 8
							},
							children: /* @__PURE__ */ jsx(TextField, {
								label: labels.name,
								placeholder: labels.name_placeholder,
								required: true,
								autoFocus: true,
								value: form.data.event_category_name,
								error: form.errors.event_category_name,
								onChange: (event) => form.setData("event_category_name", event.currentTarget.value)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 4
							},
							children: /* @__PURE__ */ jsx(NumberField, {
								label: labels.display_order,
								placeholder: labels.display_order_placeholder,
								min: 1,
								max: 9998,
								value: form.data.display_order,
								error: form.errors.display_order,
								onChange: (value) => form.setData("display_order", value === "" ? "" : String(value))
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(TextField, {
								label: labels.slug,
								placeholder: labels.slug_placeholder,
								value: form.data.slug,
								error: form.errors.slug,
								description: labels.slug_help,
								onChange: (event) => form.setData("slug", event.currentTarget.value)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(TextareaField, {
								label: labels.description_label,
								placeholder: labels.description_placeholder,
								value: form.data.description,
								error: form.errors.description,
								maxLength: 2e3,
								onChange: (event) => form.setData("description", event.currentTarget.value)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(SwitchField, {
								label: labels.active_label,
								description: labels.active_help,
								checked: form.data.is_active,
								onChange: (event) => form.setData("is_active", event.currentTarget.checked)
							})
						})
					] })
				})
			}), /* @__PURE__ */ jsx(AppActions, {
				back: {
					href: indexUrl,
					label: labels.back_to_list
				},
				save: {
					loading: form.processing,
					label: labels.save
				},
				delete: item && deleteUrl ? {
					show: true,
					href: deleteUrl,
					label: labels.delete
				} : false,
				scrollTopLabel: labels.scroll_to_top
			})]
		})
	});
}
export { CategoryForm as t };

//# sourceMappingURL=CategoryForm-dl0gNtWn.js.map