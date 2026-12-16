import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { o as SectionCard, r as SelectField } from "./LanguageSwitcher-DZqRyt_D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
// resources/js/features/admin/permission-role/components/PermissionRoleForm/components/PermissionRoleInformationSection.tsx
function PermissionRoleInformationSection({ roles, permissions, value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.permissionRoleInformation"),
		description: t("cards.permissionRoleInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					searchable: true,
					label: t("permissionRole.role"),
					placeholder: t("permissionRole.rolePlaceholder"),
					data: roles,
					value: value.role_id || null,
					error: errors.role_id,
					onChange: (nextValue) => onChange("role_id", nextValue ?? "")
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
					label: t("permissionRole.permission"),
					placeholder: t("permissionRole.permissionPlaceholder"),
					data: permissions,
					value: value.permission_id || null,
					error: errors.permission_id,
					onChange: (nextValue) => onChange("permission_id", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("permissionRole.isActive"),
					checked: value.is_active,
					error: errors.is_active,
					onChange: (event) => onChange("is_active", event.currentTarget.checked)
				})
			})
		] })
	});
}
// resources/js/features/admin/permission-role/components/PermissionRoleForm/utils/getPermissionRoleFormData.ts
function getPermissionRoleFormData(item) {
	return {
		role_id: item?.role_id ? String(item.role_id) : "",
		permission_id: item?.permission_id ? String(item.permission_id) : "",
		is_active: item?.is_active ?? true
	};
}
// resources/js/features/admin/permission-role/components/PermissionRoleForm/hooks/usePermissionRoleForm.ts
function usePermissionRoleForm({ item, actionUrl }) {
	const isUpdate = Boolean(item);
	const form = useForm(getPermissionRoleFormData(item));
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
// resources/js/features/admin/permission-role/components/PermissionRoleForm/PermissionRoleForm.tsx
function PermissionRoleForm({ item, roles, permissions, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const { form, submit } = usePermissionRoleForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PermissionRoleInformationSection, {
				roles,
				permissions,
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
export { PermissionRoleForm as default };

//# sourceMappingURL=PermissionRoleForm-CgnheuJC.js.map