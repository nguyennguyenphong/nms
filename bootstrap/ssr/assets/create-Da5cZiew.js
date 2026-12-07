import { Stack } from "@mantine/core";
import { t as RetreatForm } from "./RetreatForm-DRtRG_jA.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat/create.tsx
function RetreatCreate({ categories, retreatStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("retreat.createTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("retreat.createTitle"),
				description: t("retreat.createDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("layout.sidebar.retreatsList"),
						href: urls.index
					},
					{ label: t("retreat.createTitle") }
				]
			}), /* @__PURE__ */ jsx(RetreatForm, {
				categories,
				retreatStatuses,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { RetreatCreate as default };

//# sourceMappingURL=create-Da5cZiew.js.map