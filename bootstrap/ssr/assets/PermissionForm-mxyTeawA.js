import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { o as SectionCard } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
// resources/js/features/admin/permission/components/PermissionForm/components/PermissionInformationSection.tsx
function PermissionInformationSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.permissionInformation"),
		description: t("cards.permissionInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					autoFocus: true,
					label: t("permission.permissionName"),
					placeholder: t("permission.permissionNamePlaceholder"),
					value: value.permission_name,
					error: errors.permission_name,
					onChange: (event) => onChange("permission_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("permission.isActive"),
					checked: value.is_active,
					error: errors.is_active,
					onChange: (event) => onChange("is_active", event.currentTarget.checked)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					label: t("permission.resource"),
					placeholder: t("permission.resourcePlaceholder"),
					value: value.resource,
					error: errors.resource,
					onChange: (event) => onChange("resource", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					label: t("permission.action"),
					placeholder: t("permission.actionPlaceholder"),
					value: value.action,
					error: errors.action,
					onChange: (event) => onChange("action", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("permission.description"),
					placeholder: t("permission.descriptionPlaceholder"),
					value: value.description,
					error: errors.description,
					rows: 3,
					onChange: (event) => onChange("description", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/permission/components/PermissionForm/utils/getPermissionFormData.ts
function getPermissionFormData(item) {
	return {
		permission_name: item?.permission_name ?? "",
		resource: item?.resource ?? "",
		action: item?.action ?? "",
		description: item?.description ?? "",
		is_active: item?.is_active ?? true
	};
}
// resources/js/features/admin/permission/components/PermissionForm/hooks/usePermissionForm.ts
function usePermissionForm({ item, actionUrl }) {
	const isUpdate = Boolean(item);
	const form = useForm(getPermissionFormData(item));
	const submit = (event) => {
		event.preventDefault();
		if (isUpdate) form.put(actionUrl, { preserveScroll: true });
		else form.post(actionUrl, { preserveScroll: true });
	};
	return {
		form,
		submit,
		isUpdate
	};
}
// resources/js/features/admin/permission/components/PermissionForm/PermissionForm.tsx
function PermissionForm({ item, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const { form, submit } = usePermissionForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PermissionInformationSection, {
				value: form.data,
				errors: form.errors,
				onChange: form.setData
			}), /* @__PURE__ */ jsx(AppActions, {
				back: {
					label: t("actions.cancel"),
					onClick: () => router.visit(cancelUrl)
				},
				delete: deleteConfirmationUrl ? {
					label: t("actions.delete"),
					onClick: () => router.visit(deleteConfirmationUrl)
				} : false,
				save: {
					loading: form.processing,
					label: t("actions.save")
				},
				scrollTopLabel: t("actions.scrollToTop")
			})]
		})
	});
}
export { PermissionForm as default };

//# sourceMappingURL=PermissionForm-mxyTeawA.js.map