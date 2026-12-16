import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { a as SectionCard, o as SelectField } from "./FlashNotifications-X0BYLGMT.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/permission/components/PermissionForm/components/PermissionInformationSection.tsx
function PermissionInformationSection({ resources, actions, existingActionsByResource, value, errors, onChange }) {
	const { t } = useTranslation();
	const usedActions = value.resource ? existingActionsByResource[value.resource] ?? [] : [];
	const actionOptions = actions.map((option) => {
		const isUsed = usedActions.includes(option.value);
		return {
			value: option.value,
			label: isUsed ? `${option.label} (${t("permission.alreadyExists")})` : option.label,
			disabled: isUsed
		};
	});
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
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					searchable: true,
					label: t("permission.resource"),
					placeholder: t("permission.resourcePlaceholder"),
					data: resources,
					value: value.resource || null,
					error: errors.resource,
					onChange: (nextValue) => {
						const nextResource = nextValue ?? "";
						onChange("resource", nextResource);
						const nextUsedActions = nextResource ? existingActionsByResource[nextResource] ?? [] : [];
						if (value.action && nextUsedActions.includes(value.action)) onChange("action", "");
					}
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					searchable: true,
					label: t("permission.action"),
					placeholder: t("permission.actionPlaceholder"),
					data: actionOptions,
					value: value.action || null,
					error: errors.action,
					onChange: (nextValue) => onChange("action", nextValue ?? "")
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
function PermissionForm({ item, resources, actions, existingActionsByResource = {}, actionUrl, cancelUrl, deleteConfirmationUrl }) {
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
				resources,
				actions,
				existingActionsByResource,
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

//# sourceMappingURL=PermissionForm-Sw4aDwPG.js.map