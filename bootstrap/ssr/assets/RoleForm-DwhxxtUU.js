import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/role/components/RoleForm/components/RoleInformationSection.tsx
function RoleInformationSection({ value, errors, isSystemRole, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.roleInformation"),
		description: t("cards.roleInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					autoFocus: true,
					disabled: isSystemRole,
					label: t("role.roleName"),
					placeholder: t("role.roleNamePlaceholder"),
					value: value.role_name,
					error: errors.role_name,
					onChange: (event) => onChange("role_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 3
				},
				children: /* @__PURE__ */ jsx(SwitchField, {
					disabled: isSystemRole,
					label: t("role.isActive"),
					checked: value.is_active,
					error: errors.is_active,
					onChange: (event) => onChange("is_active", event.currentTarget.checked)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 3
				},
				children: /* @__PURE__ */ jsx(SwitchField, {
					disabled: isSystemRole,
					label: t("role.isSystem"),
					checked: value.is_system,
					error: errors.is_system,
					onChange: (event) => onChange("is_system", event.currentTarget.checked)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("role.description"),
					placeholder: t("role.descriptionPlaceholder"),
					value: value.description,
					error: errors.description,
					rows: 3,
					onChange: (event) => onChange("description", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/role/components/RoleForm/utils/getRoleFormData.ts
function getRoleFormData(item) {
	return {
		role_name: item?.role_name ?? "",
		description: item?.description ?? "",
		is_system: item?.is_system ?? false,
		is_active: item?.is_active ?? true
	};
}
// resources/js/features/admin/role/components/RoleForm/hooks/useRoleForm.ts
function useRoleForm({ item, actionUrl }) {
	const isUpdate = Boolean(item);
	const form = useForm(getRoleFormData(item));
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
// resources/js/features/admin/role/components/RoleForm/RoleForm.tsx
function RoleForm({ item, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useRoleForm({
		item,
		actionUrl
	});
	const isSystemRole = Boolean(item?.is_system);
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(RoleInformationSection, {
				value: form.data,
				errors: form.errors,
				isSystemRole,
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
export { RoleForm as default };

//# sourceMappingURL=RoleForm-DwhxxtUU.js.map