import { Stack } from "@mantine/core";
import { t as AbbotForm } from "./AbbotForm-Da1L45zo.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-abbot/create.tsx
function TempleAbbotCreate({ monastics, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.templeAbbotCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeAbbotCreateTitle"),
				description: t("pageHeader.templeAbbotCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeAbbots"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createTempleAbbot") }
				]
			}), /* @__PURE__ */ jsx(AbbotForm, {
				item: null,
				monastics,
				indexUrl: urls.index,
				actionUrl: urls.store,
				searchMonasticsUrl: urls.searchMonastics
			})]
		})
	});
}
export { TempleAbbotCreate as default };

//# sourceMappingURL=create-yIlBj3KJ.js.map