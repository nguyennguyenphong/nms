import { Stack } from "@mantine/core";
import { r as CategoryForm } from "./components-CBTJoTL9.js";
import { n as useTranslation } from "../ssr.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-TL90jl2X.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice-category/create.tsx
function DharmaVoiceCategoryCreate({ urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.createDharmaVoiceCategories"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.dharmaVoiceCategoryCreateTitle"),
				description: t("pageHeader.dharmaVoiceCategoryCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.dharmaVoiceCategories"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createDharmaVoiceCategory") }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { DharmaVoiceCategoryCreate as default };

//# sourceMappingURL=create-D4hbFTRq.js.map