import { router, useForm } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/monastic/delete.tsx
function MonasticDelete({ item, urls }) {
	const { t } = useTranslation();
	const form = useForm({});
	function handleDelete(event) {
		event.preventDefault();
		form.delete(urls.delete, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.monasticDeleteTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.monasticDeleteTitle"),
				description: t("pageHeader.monasticDeleteDescription", { name: item.dharma_name }),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.monastics"),
						href: urls.index
					},
					{
						label: item.dharma_name,
						href: item.detail_url
					},
					{ label: t("actions.delete") }
				]
			}), /* @__PURE__ */ jsx(SectionCard, {
				title: item.dharma_name,
				description: item.full_name || item.rank_title || void 0,
				children: /* @__PURE__ */ jsx("form", {
					onSubmit: handleDelete,
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "md",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("pageHeader.monasticDeleteDescription", { name: item.dharma_name })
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
export { MonasticDelete as default };

//# sourceMappingURL=delete-BMaT8fu4.js.map