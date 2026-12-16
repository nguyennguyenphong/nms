import { router, useForm } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-DZqRyt_D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/user/delete.tsx
function UserDelete({ item, urls }) {
	const { t } = useTranslation();
	const form = useForm({});
	function handleDelete(event) {
		event.preventDefault();
		form.delete(urls.delete, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.userDeleteTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.userDeleteTitle"),
				description: t("pageHeader.userDeleteDescription", { name: item.username }),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.users"),
						href: urls.index
					},
					{
						label: item.username,
						href: urls.detail
					},
					{ label: t("actions.delete") }
				]
			}), /* @__PURE__ */ jsx(SectionCard, {
				title: item.username,
				description: item.email,
				children: /* @__PURE__ */ jsx("form", {
					onSubmit: handleDelete,
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "md",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("pageHeader.userDeleteDescription", { name: item.username })
						}), /* @__PURE__ */ jsxs(Group, {
							justify: "flex-end",
							gap: "sm",
							children: [/* @__PURE__ */ jsx(AppButton, {
								variant: "default",
								disabled: form.processing,
								onClick: () => router.visit(urls.detail),
								children: t("actions.cancel")
							}), /* @__PURE__ */ jsx(AppButton, {
								type: "submit",
								color: "red",
								leftSection: /* @__PURE__ */ jsx(Icon, {
									name: "trash",
									size: 16
								}),
								loading: form.processing,
								children: t("actions.delete")
							})]
						})]
					})
				})
			})]
		})
	});
}
export { UserDelete as default };

//# sourceMappingURL=delete-BeIA4_RZ.js.map