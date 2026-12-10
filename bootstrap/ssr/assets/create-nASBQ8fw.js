import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/create-nASBQ8fw.js
import { r as CategoryForm } from "./components-Dul76Fiw.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
========
import { r as CategoryForm } from "./components-BUDslnfp.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/create-C_hv76s_ 2.js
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

<<<<<<<< HEAD:bootstrap/ssr/assets/create-nASBQ8fw.js
//# sourceMappingURL=create-nASBQ8fw.js.map
========
//# sourceMappingURL=create-C_hv76s_.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/create-C_hv76s_ 2.js
