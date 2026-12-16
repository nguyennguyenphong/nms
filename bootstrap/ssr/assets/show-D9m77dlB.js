import { Stack } from "@mantine/core";
import { i as DharmaVoiceForm } from "./components-3sfGvb3G.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-Bvxp7-o4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice/show.tsx
function DharmaVoiceShow({ item, categories, monastics, mediaTypes, statuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showDharmaVoiceTitle", { name: item.title }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.dharmaVoiceTitle", { name: item.title }),
				description: t("pageHeader.dharmaVoiceDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.dharmaVoice"),
						href: urls.index
					},
					{ label: item.title }
				]
			}), /* @__PURE__ */ jsx(DharmaVoiceForm, {
				item,
				categories,
				monastics,
				mediaTypes,
				statuses,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { DharmaVoiceShow as default };

//# sourceMappingURL=show-D9m77dlB.js.map