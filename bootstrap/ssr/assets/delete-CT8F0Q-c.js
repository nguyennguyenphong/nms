import { router, useForm } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-abbot/delete.tsx
function TempleAbbotDelete({ item, urls }) {
	const { t } = useTranslation();
	const form = useForm({});
	function handleDelete(event) {
		event.preventDefault();
		form.delete(urls.delete, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.templeAbbotDeleteTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeAbbotDeleteTitle"),
				description: t("pageHeader.templeAbbotDeleteDescription", { name: item.dharma_name }),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeAbbots"),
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
				description: item.full_name || item.tenure || void 0,
				children: /* @__PURE__ */ jsx("form", {
					onSubmit: handleDelete,
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "md",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: t("pageHeader.templeAbbotDeleteDescription", { name: item.dharma_name })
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
export { TempleAbbotDelete as default };

//# sourceMappingURL=delete-CT8F0Q-c.js.map