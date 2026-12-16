import { router, useForm } from "@inertiajs/react";
import { Grid, Paper, SimpleGrid, Stack, Text } from "@mantine/core";
import { useEffect, useRef, useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, o as SelectField, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/role-user/components/RoleUserForm/components/RoleUserInformationSection.tsx
function RoleUserInformationSection({ item, users, roles, searchUsersUrl, value, errors, onChange }) {
	const { t } = useTranslation();
	const [remoteUsers, setRemoteUsers] = useState(null);
	const [userSearch, setUserSearch] = useState("");
	const [loadingUsers, setLoadingUsers] = useState(false);
	const abortRef = useRef(null);
	const hasSearchedRef = useRef(false);
	const userOptions = remoteUsers ?? users;
	useEffect(() => {
		if (!searchUsersUrl) return;
		const trimmed = userSearch.trim();
		if (trimmed === "" && !hasSearchedRef.current) return;
		hasSearchedRef.current = true;
		const timer = window.setTimeout(async () => {
			abortRef.current?.abort();
			const controller = new AbortController();
			abortRef.current = controller;
			setLoadingUsers(true);
			try {
				const url = new URL(searchUsersUrl, window.location.origin);
				if (trimmed !== "") url.searchParams.set("search", trimmed);
				if (value.user_id) url.searchParams.set("selectedUserId", value.user_id);
				const response = await fetch(url.toString(), {
					headers: { Accept: "application/json" },
					signal: controller.signal
				});
				if (!response.ok) return;
				const fetched = (await response.json()).data ?? [];
				setRemoteUsers((prev) => {
					const source = prev ?? users;
					const selected = value.user_id ? source.find((option) => option.value === value.user_id) : void 0;
					if (selected && !fetched.some((option) => option.value === selected.value)) return [selected, ...fetched];
					return fetched;
				});
			} catch (error) {
				if (error.name !== "AbortError") console.error("Failed to search users:", error);
			} finally {
				if (abortRef.current === controller) setLoadingUsers(false);
			}
		}, 300);
		return () => {
			window.clearTimeout(timer);
		};
	}, [
		userSearch,
		searchUsersUrl,
		users,
		value.user_id
	]);
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.roleUserInformation"),
		description: t("cards.roleUserInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(AppCombobox, {
					required: true,
					searchable: true,
					clearable: true,
					label: t("roleUser.user"),
					placeholder: t("roleUser.userPlaceholder"),
					data: userOptions,
					value: value.user_id || null,
					error: errors.user_id,
					loading: loadingUsers,
					searchValue: userSearch,
					onSearchChange: setUserSearch,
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
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "blue",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "infoCircle",
						size: 18
					}),
					title: t("roleUser.revokeHintTitle"),
					children: t("roleUser.revokeHint")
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
function RoleUserForm({ item, users, roles, actionUrl, cancelUrl, deleteConfirmationUrl, searchUsersUrl }) {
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
				searchUsersUrl,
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

//# sourceMappingURL=RoleUserForm-BoHgJ2no.js.map