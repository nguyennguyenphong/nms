import { Stack } from "@mantine/core";
import { i as DharmaVoiceForm } from "./components-BhVheFP0.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice/create.tsx
function DharmaVoiceCreate({ categories, monastics, mediaTypes, statuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.dharmaVoicesCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.dharmaVoiceCreateTitle"),
				description: t("pageHeader.dharmaVoiceCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.dharmaVoice"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createDharmaVoice") }
				]
			}), /* @__PURE__ */ jsx(DharmaVoiceForm, {
				categories,
				monastics,
				mediaTypes,
				statuses,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { DharmaVoiceCreate as default };

//# sourceMappingURL=create-CRv5mQxa.js.map