import { Stack } from "@mantine/core";
import { t as TempleNotificationTemplateForm } from "./TempleNotificationTemplateForm-CBw7_UV2.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-template/create.tsx
function TempleNotificationTemplateCreate({ channels, usedChannels, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.createNotificationTemplateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNotificationTemplateCreateTitle"),
				description: t("pageHeader.templeNotificationTemplateCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeNotificationTemplate"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createTempleNotificationTemplate") }
				]
			}), /* @__PURE__ */ jsx(TempleNotificationTemplateForm, {
				channels,
				usedChannels,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleNotificationTemplateCreate as default };

//# sourceMappingURL=create-BPOojKG3.js.map