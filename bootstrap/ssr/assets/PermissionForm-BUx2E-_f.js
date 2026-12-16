import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { o as SectionCard } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/permission/components/PermissionForm.tsx
function PermissionForm({ item, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const isUpdate = Boolean(item);
	const form = useForm({
		permission_name: item?.permission_name ?? "",
		resource: item?.resource ?? "",
		action: item?.action ?? "",
		description: item?.description ?? "",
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
							value: form.data.permission_name,
							error: form.errors.permission_name,
							onChange: (event) => form.setData("permission_name", event.currentTarget.value)
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 6
						},
						children: /* @__PURE__ */ jsx(SwitchField, {
							label: t("permission.isActive"),
							checked: form.data.is_active,
							error: form.errors.is_active,
							onChange: (event) => form.setData("is_active", event.currentTarget.checked)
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
							value: form.data.resource,
							error: form.errors.resource,
							onChange: (event) => form.setData("resource", event.currentTarget.value)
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
							value: form.data.action,
							error: form.errors.action,
							onChange: (event) => form.setData("action", event.currentTarget.value)
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(TextareaField, {
							label: t("permission.description"),
							placeholder: t("permission.descriptionPlaceholder"),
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
export { PermissionForm as default };

//# sourceMappingURL=PermissionForm-BUx2E-_f.js.map