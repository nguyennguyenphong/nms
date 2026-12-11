import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/show-CYdc5Xy8.js
import { r as CategoryForm } from "./components-DQviFva7.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
========
import { r as CategoryForm } from "./components-JdniO3n2.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/show-DHafJDvZ.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice-category/show.tsx
function DharmaVoiceCategoryShow({ item, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showDharmaVoiceCategoryTitle", { name: item.dharma_category_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.dharmaVoiceCategoryTitle", { name: item.dharma_category_name }),
				description: t("pageHeader.dharmaVoiceCategoryDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.dharmaVoiceCategories"),
						href: urls.index
					},
					{ label: item.dharma_category_name }
				]
			}), /* @__PURE__ */ jsx(CategoryForm, {
				item,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { DharmaVoiceCategoryShow as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/show-CYdc5Xy8.js
//# sourceMappingURL=show-CYdc5Xy8.js.map
========
//# sourceMappingURL=show-DHafJDvZ.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/show-DHafJDvZ.js
