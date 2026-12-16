import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
import { o as SectionCard, r as SelectField } from "./LanguageSwitcher-DZqRyt_D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/permission-role/components/PermissionRoleForm.tsx
function PermissionRoleForm({ item, roles, permissions, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const isUpdate = Boolean(item);
	const form = useForm({
		role_id: item ? String(item.role_id) : "",
		permission_id: item ? String(item.permission_id) : "",
		is_active: item?.is_active ?? true
	});
	const handleSubmit = (event) => {
		event.preventDefault();
		if (isUpdate) form.put(actionUrl, { preserveScroll: true });
		else form.post(actionUrl, { preserveScroll: true });
	};
	return /* @__PURE__ */ jsx("form", {
		onSubmit: handleSubmit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(SectionCard, {
				title: t("cards.permissionRoleInformation"),
				description: t("cards.permissionRoleInformationDescription"),
				children: /* @__PURE__ */ jsxs(Grid, { children: [
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 5
						},
						children: /* @__PURE__ */ jsx(SelectField, {
							required: true,
							label: t("permissionRole.role"),
							placeholder: t("permissionRole.rolePlaceholder"),
							data: roles,
							value: form.data.role_id || null,
							error: form.errors.role_id,
							onChange: (nextValue) => form.setData("role_id", nextValue ?? ""),
							searchable: true,
							clearable: true
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 5
						},
						children: /* @__PURE__ */ jsx(SelectField, {
							required: true,
							label: t("permissionRole.permission"),
							placeholder: t("permissionRole.permissionPlaceholder"),
							data: permissions,
							value: form.data.permission_id || null,
							error: form.errors.permission_id,
							onChange: (nextValue) => form.setData("permission_id", nextValue ?? ""),
							searchable: true,
							clearable: true
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 2
						},
						children: /* @__PURE__ */ jsx(SwitchField, {
							label: t("permissionRole.isActive"),
							checked: form.data.is_active,
							error: form.errors.is_active,
							onChange: (event) => form.setData("is_active", event.currentTarget.checked)
						})
					})
				] })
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

//# sourceMappingURL=PermissionRoleForm-CxJy1LkO.js.map