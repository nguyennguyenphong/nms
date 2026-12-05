import { Grid, Stack, Switch } from "@mantine/core";
import { t as AppActions } from "./AppActions-2LnlOAfb.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { n as TextareaField, t as NumberField } from "./NumberField-BgulJVbg.js";
import { c as useTranslation, s as SectionCard } from "./LanguageSwitcher-Dfh3BNa4.js";
import { useEffect } from "react";
import { useForm } from "@inertiajs/react";
// resources/js/shared/ui/forms/SwitchField.tsx
function SwitchField(props) {
	return /* @__PURE__ */ jsx(Switch, { ...props });
}
// resources/js/features/admin/temple-event-category/utils/categoryFormData.ts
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
// resources/js/features/admin/temple-event-category/hooks/useCategoryForm.ts
function useCategoryForm(item) {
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
	return form;
}
// resources/js/features/admin/temple-event-category/components/CategoryForm.tsx
function CategoryForm({ item, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const form = useCategoryForm(item);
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
				title: t("cards.templeEventCategoryFormTitle"),
				description: t("cards.templeEventCategoryFormDescription"),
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
								label: t("input.labels.templeEventCategoryName"),
								placeholder: t("input.placeholders.templeEventCategoryName"),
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
								label: t("input.labels.displayOrder"),
								placeholder: t("input.placeholders.displayOrder"),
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
								label: t("input.labels.slug"),
								placeholder: t("input.placeholders.slug"),
								value: form.data.slug,
								error: form.errors.slug,
								description: t("input.helptexts.slug"),
								onChange: (event) => form.setData("slug", event.currentTarget.value)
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
								onChange: (event) => form.setData("description", event.currentTarget.value)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(SwitchField, {
								label: t("input.labels.active"),
								description: t("input.helptexts.active"),
								checked: form.data.is_active,
								onChange: (event) => form.setData("is_active", event.currentTarget.checked)
							})
						})
					] })
				})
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

//# sourceMappingURL=CategoryForm-CP3304jt.js.map