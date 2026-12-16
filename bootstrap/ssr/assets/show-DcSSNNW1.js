import { Stack } from "@mantine/core";
import { t as AbbotForm } from "./AbbotForm-Da1L45zo.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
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
				searchMonasticsUrl: urls.searchMonastics
			})]
		})
	});
}
export { TempleAbbotShow as default };

//# sourceMappingURL=show-DcSSNNW1.js.map