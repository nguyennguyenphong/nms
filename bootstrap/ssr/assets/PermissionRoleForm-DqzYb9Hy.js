import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { useEffect, useRef, useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { o as SectionCard, r as SelectField, s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-CypXh-o5.js";
// resources/js/features/admin/permission-role/components/PermissionRoleForm/components/PermissionRoleInformationSection.tsx
function PermissionRoleInformationSection({ permissionRoleId, roles, permissions, searchPermissionsUrl, value, errors, onChange }) {
	const { t } = useTranslation();
	const [remotePermissions, setRemotePermissions] = useState(null);
	const [permissionSearch, setPermissionSearch] = useState("");
	const [loadingPermissions, setLoadingPermissions] = useState(false);
	const abortRef = useRef(null);
	const hasSearchedRef = useRef(false);
	const prevRoleIdRef = useRef(value.role_id);
	const permissionOptions = remotePermissions ?? permissions;
	useEffect(() => {
		if (!searchPermissionsUrl) return;
		const roleChanged = prevRoleIdRef.current !== value.role_id;
		prevRoleIdRef.current = value.role_id;
		const trimmed = permissionSearch.trim();
		if (trimmed === "" && !hasSearchedRef.current && !roleChanged) return;
		hasSearchedRef.current = true;
		const timer = window.setTimeout(async () => {
			abortRef.current?.abort();
			const controller = new AbortController();
			abortRef.current = controller;
			setLoadingPermissions(true);
			try {
				const url = new URL(searchPermissionsUrl, window.location.origin);
				if (trimmed !== "") url.searchParams.set("search", trimmed);
				if (value.role_id) url.searchParams.set("roleId", value.role_id);
				if (permissionRoleId) url.searchParams.set("excludeId", String(permissionRoleId));
				if (value.permission_id) url.searchParams.set("selectedPermissionId", value.permission_id);
				const response = await fetch(url.toString(), {
					headers: { Accept: "application/json" },
					signal: controller.signal
				});
				if (!response.ok) return;
				const fetched = (await response.json()).data ?? [];
				setRemotePermissions((prev) => {
					const source = prev ?? permissions;
					const selected = value.permission_id ? source.find((option) => option.value === value.permission_id) : void 0;
					if (selected && !fetched.some((option) => option.value === selected.value)) return [selected, ...fetched];
					return fetched;
				});
			} catch (error) {
				if (error.name !== "AbortError") console.error("Failed to search permissions:", error);
			} finally {
				if (abortRef.current === controller) setLoadingPermissions(false);
			}
		}, roleChanged ? 0 : 300);
		return () => {
			window.clearTimeout(timer);
		};
	}, [
		permissionSearch,
		searchPermissionsUrl,
		permissions,
		value.permission_id,
		value.role_id,
		permissionRoleId
	]);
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
				children: /* @__PURE__ */ jsx(AppCombobox, {
					required: true,
					searchable: true,
					clearable: true,
					label: t("permissionRole.permission"),
					placeholder: t("permissionRole.permissionPlaceholder"),
					data: permissionOptions,
					value: value.permission_id || null,
					error: errors.permission_id,
					loading: loadingPermissions,
					searchValue: permissionSearch,
					onSearchChange: setPermissionSearch,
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
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "blue",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "infoCircle",
						size: 18
					}),
					title: t("permissionRole.revokeHintTitle"),
					children: t("permissionRole.revokeHint")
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
function PermissionRoleForm({ item, roles, permissions, actionUrl, cancelUrl, deleteConfirmationUrl, searchPermissionsUrl }) {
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
				permissionRoleId: item?.id,
				roles,
				permissions,
				searchPermissionsUrl,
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

//# sourceMappingURL=PermissionRoleForm-DqzYb9Hy.js.map