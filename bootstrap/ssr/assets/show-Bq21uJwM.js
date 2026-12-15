import { Stack } from "@mantine/core";
import { t as AbbotForm } from "./AbbotForm-BiUqPzJf.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-abbot/show.tsx
function TempleAbbotShow({ item, monastics, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: item.dharma_name,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeAbbotDetailTitle"),
				description: t("pageHeader.templeAbbotDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeAbbots"),
						href: urls.index
					},
					{ label: item.dharma_name }
				]
			}), /* @__PURE__ */ jsx(AbbotForm, {
				item,
				monastics,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation,
				exportPdfUrl: urls.exportPdf,
				searchMonasticsUrl: urls.searchMonastics
			})]
		})
	});
}
export { TempleAbbotShow as default };

//# sourceMappingURL=show-Bq21uJwM.js.map