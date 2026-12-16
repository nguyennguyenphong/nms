import { router, useForm } from "@inertiajs/react";
import { Grid, Paper, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
import { o as SectionCard, r as SelectField } from "./LanguageSwitcher-DZqRyt_D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/role-user/components/RoleUserForm.tsx
function RoleUserForm({ item, users, roles, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const isUpdate = Boolean(item);
	const form = useForm({
		user_id: item ? String(item.user_id) : "",
		role_id: item ? String(item.role_id) : "",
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
				title: t("cards.roleUserInformation"),
				description: t("cards.roleUserInformationDescription"),
				children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [/* @__PURE__ */ jsxs(Grid, { children: [
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 5
							},
							children: /* @__PURE__ */ jsx(SelectField, {
								required: true,
								label: t("roleUser.user"),
								placeholder: t("roleUser.userPlaceholder"),
								data: users,
								value: form.data.user_id || null,
								error: form.errors.user_id,
								onChange: (nextValue) => form.setData("user_id", nextValue ?? ""),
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
								label: t("roleUser.role"),
								placeholder: t("roleUser.rolePlaceholder"),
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
								md: 2
							},
							children: /* @__PURE__ */ jsx(SwitchField, {
								label: t("roleUser.isActive"),
								checked: form.data.is_active,
								error: form.errors.is_active,
								onChange: (event) => form.setData("is_active", event.currentTarget.checked)
							})
						})
					] }), item && /* @__PURE__ */ jsx(Paper, {
						withBorder: true,
						p: "md",
						radius: "md",
						children: /* @__PURE__ */ jsxs(Grid, { children: [
							/* @__PURE__ */ jsxs(Grid.Col, {
								span: {
									base: 12,
									md: 3
								},
								children: [/* @__PURE__ */ jsx(Text, {
									size: "xs",
									c: "dimmed",
									children: t("roleUser.table.assignedAt")
								}), /* @__PURE__ */ jsx(Text, {
									size: "sm",
									fw: 500,
									mt: 4,
									children: item.assigned_at || "—"
								})]
							}),
							/* @__PURE__ */ jsxs(Grid.Col, {
								span: {
									base: 12,
									md: 3
								},
								children: [/* @__PURE__ */ jsx(Text, {
									size: "xs",
									c: "dimmed",
									children: t("roleUser.table.assignedBy")
								}), /* @__PURE__ */ jsx(Text, {
									size: "sm",
									fw: 500,
									mt: 4,
									children: item.assigned_by_name || "—"
								})]
							}),
							/* @__PURE__ */ jsxs(Grid.Col, {
								span: {
									base: 12,
									md: 3
								},
								children: [/* @__PURE__ */ jsx(Text, {
									size: "xs",
									c: "dimmed",
									children: t("roleUser.table.revokedAt")
								}), /* @__PURE__ */ jsx(Text, {
									size: "sm",
									fw: 500,
									mt: 4,
									children: item.revoked_at || "—"
								})]
							}),
							/* @__PURE__ */ jsxs(Grid.Col, {
								span: {
									base: 12,
									md: 3
								},
								children: [/* @__PURE__ */ jsx(Text, {
									size: "xs",
									c: "dimmed",
									children: t("roleUser.table.revokedBy")
								}), /* @__PURE__ */ jsx(Text, {
									size: "sm",
									fw: 500,
									mt: 4,
									children: item.revoked_by_name || "—"
								})]
							})
						] })
					})]
				})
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

//# sourceMappingURL=RoleUserForm-BMTiLJF4.js.map