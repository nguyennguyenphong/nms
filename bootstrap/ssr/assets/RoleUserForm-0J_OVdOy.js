import { router, useForm } from "@inertiajs/react";
import { Grid, Paper, SimpleGrid, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { o as SectionCard, r as SelectField } from "./LanguageSwitcher-DZqRyt_D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
// resources/js/features/admin/role-user/components/RoleUserForm/components/RoleUserInformationSection.tsx
function RoleUserInformationSection({ item, users, roles, value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.roleUserInformation"),
		description: t("cards.roleUserInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					searchable: true,
					label: t("roleUser.user"),
					placeholder: t("roleUser.userPlaceholder"),
					data: users,
					value: value.user_id || null,
					error: errors.user_id,
					onChange: (nextValue) => onChange("user_id", nextValue ?? "")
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
					label: t("roleUser.role"),
					placeholder: t("roleUser.rolePlaceholder"),
					data: roles,
					value: value.role_id || null,
					error: errors.role_id,
					onChange: (nextValue) => onChange("role_id", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("roleUser.isActive"),
					checked: value.is_active,
					error: errors.is_active,
					onChange: (event) => onChange("is_active", event.currentTarget.checked)
				})
			}),
			item ? /* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(Paper, {
					withBorder: true,
					p: "md",
					radius: "md",
					children: /* @__PURE__ */ jsxs(SimpleGrid, {
						cols: {
							base: 1,
							sm: 2,
							md: 4
						},
						spacing: "md",
						children: [
							/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("roleUser.table.assignedAt")
							}), /* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 500,
								children: item.assigned_at || "—"
							})] }),
							/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("roleUser.table.assignedBy")
							}), /* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 500,
								children: item.assigned_by_name || "—"
							})] }),
							/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("roleUser.table.revokedAt")
							}), /* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 500,
								children: item.revoked_at || "—"
							})] }),
							/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("roleUser.table.revokedBy")
							}), /* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 500,
								children: item.revoked_by_name || "—"
							})] })
						]
					})
				})
			}) : null
		] })
	});
}
// resources/js/features/admin/role-user/components/RoleUserForm/utils/getRoleUserFormData.ts
function getRoleUserFormData(item) {
	return {
		user_id: item?.user_id ? String(item.user_id) : "",
		role_id: item?.role_id ? String(item.role_id) : "",
		is_active: item?.is_active ?? true
	};
}
// resources/js/features/admin/role-user/components/RoleUserForm/hooks/useRoleUserForm.ts
function useRoleUserForm({ item, actionUrl }) {
	const isUpdate = Boolean(item);
	const form = useForm(getRoleUserFormData(item));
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
// resources/js/features/admin/role-user/components/RoleUserForm/RoleUserForm.tsx
function RoleUserForm({ item, users, roles, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useRoleUserForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(RoleUserInformationSection, {
				item,
				users,
				roles,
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
export { RoleUserForm as default };

//# sourceMappingURL=RoleUserForm-0J_OVdOy.js.map