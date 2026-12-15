import { router, useForm } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-wRLP_ofT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/buddhist/delete 2.tsx
function BuddhistDelete({ item, urls }) {
	const { t } = useTranslation();
	const form = useForm({});
	function handleDelete(event) {
		event.preventDefault();
		form.delete(urls.delete, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.buddhistDeleteTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.buddhistDeleteTitle"),
				description: t("pageHeader.buddhistDeleteDescription", { name: item.full_name }),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.buddhists"),
						href: urls.index
					},
					{
						label: item.full_name,
						href: item.detail_url
					},
					{ label: t("actions.delete") }
				]
			}), /* @__PURE__ */ jsx(SectionCard, {
				title: item.full_name,
				description: item.dharma_name || void 0,
				children: /* @__PURE__ */ jsx("form", {
					onSubmit: handleDelete,
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "md",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("pageHeader.buddhistDeleteDescription", { name: item.full_name })
						}), /* @__PURE__ */ jsxs(Group, {
							justify: "flex-end",
							gap: "sm",
							children: [/* @__PURE__ */ jsx(AppButton, {
								variant: "default",
								onClick: () => router.visit(urls.index),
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
export { BuddhistDelete as default };

//# sourceMappingURL=delete%202-zh1wgzNl.js.map