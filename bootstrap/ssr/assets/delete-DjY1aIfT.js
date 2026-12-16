import { router, useForm } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/permission-role/delete.tsx
function PermissionRoleDelete({ item, urls }) {
	const { t } = useTranslation();
	const form = useForm({});
	const displayLabel = `${item.role_name ?? item.role_id} - ${item.permission_name ?? item.permission_id}`;
	function handleDelete(event) {
		event.preventDefault();
		form.delete(urls.delete, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.permissionRoleDeleteTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.permissionRoleDeleteTitle"),
				description: t("pageHeader.permissionRoleDeleteDescription", { name: displayLabel }),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.permissionRoles"),
						href: urls.list
					},
					{
						label: displayLabel,
						href: urls.show
					},
					{ label: t("actions.delete") }
				]
			}), /* @__PURE__ */ jsx(SectionCard, {
				title: item.role_name || String(item.role_id),
				description: item.permission_name || String(item.permission_id),
				children: /* @__PURE__ */ jsx("form", {
					onSubmit: handleDelete,
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "md",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("pageHeader.permissionRoleDeleteDescription", { name: displayLabel })
						}), /* @__PURE__ */ jsxs(Group, {
							justify: "flex-end",
							gap: "sm",
							children: [/* @__PURE__ */ jsx(AppButton, {
								variant: "default",
								disabled: form.processing,
								onClick: () => router.visit(urls.show),
								children: t("actions.cancel")
							}), /* @__PURE__ */ jsx(AppButton, {
								type: "submit",
								color: "red",
								loading: form.processing,
								leftSection: /* @__PURE__ */ jsx(Icon, {
									name: "trash",
									size: 16
								}),
								children: t("actions.delete")
							})]
						})]
					})
				})
			})]
		})
	});
}
export { PermissionRoleDelete as default };

//# sourceMappingURL=delete-DjY1aIfT.js.map