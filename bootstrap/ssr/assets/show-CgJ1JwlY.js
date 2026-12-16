import { Stack } from "@mantine/core";
import { t as TempleNotificationTemplateForm } from "./TempleNotificationTemplateForm-BIxJzH_E.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-template/show.tsx
function TempleNotificationTemplateShow({ item, channels, usedChannels, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showNotificationTemplateTitle", { name: item.name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNotificationTemplateTitle"),
				description: t("pageHeader.templeNotificationTemplateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeNotificationTemplate"),
						href: urls.index
					},
					{ label: item.name }
				]
			}), /* @__PURE__ */ jsx(TempleNotificationTemplateForm, {
				item,
				channels,
				usedChannels,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { TempleNotificationTemplateShow as default };

//# sourceMappingURL=show-CgJ1JwlY.js.map