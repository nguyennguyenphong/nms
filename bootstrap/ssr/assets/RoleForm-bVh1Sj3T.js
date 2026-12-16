import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { o as SectionCard } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/role/components/RoleForm.tsx
function RoleForm({ item, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const isUpdate = Boolean(item);
	const form = useForm({
		role_name: item?.role_name ?? "",
		description: item?.description ?? "",
		is_system: item?.is_system ?? false,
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
							disabled: Boolean(item?.is_system),
							label: t("role.roleName"),
							placeholder: t("role.roleNamePlaceholder"),
							value: form.data.role_name,
							error: form.errors.role_name,
							onChange: (event) => form.setData("role_name", event.currentTarget.value)
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 3
						},
						children: /* @__PURE__ */ jsx(SwitchField, {
							label: t("role.isActive"),
							disabled: Boolean(item?.is_system),
							checked: form.data.is_active,
							error: form.errors.is_active,
							onChange: (event) => form.setData("is_active", event.currentTarget.checked)
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 3
						},
						children: /* @__PURE__ */ jsx(SwitchField, {
							label: t("role.isSystem"),
							disabled: Boolean(item?.is_system),
							checked: form.data.is_system,
							error: form.errors.is_system,
							onChange: (event) => form.setData("is_system", event.currentTarget.checked)
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(TextareaField, {
							label: t("role.description"),
							placeholder: t("role.descriptionPlaceholder"),
							value: form.data.description,
							error: form.errors.description,
							rows: 3,
							onChange: (event) => form.setData("description", event.currentTarget.value)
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
export { RoleForm as default };

//# sourceMappingURL=RoleForm-bVh1Sj3T.js.map