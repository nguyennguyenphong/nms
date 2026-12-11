import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/create-BPsaN8rU.js
import { r as CategoryForm } from "./components-DQviFva7.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
========
import { r as CategoryForm } from "./components-JdniO3n2.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/create-ByRWRs3l.js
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

<<<<<<<< HEAD:bootstrap/ssr/assets/create-BPsaN8rU.js
//# sourceMappingURL=create-BPsaN8rU.js.map
========
//# sourceMappingURL=create-ByRWRs3l.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/create-ByRWRs3l.js
