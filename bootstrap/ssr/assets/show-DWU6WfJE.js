import { Stack } from "@mantine/core";
import { t as RetreatForm } from "./RetreatForm-DRtRG_jA.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat/show.tsx
function RetreatShow({ item, categories, retreatStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: item.retreat_name,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: item.retreat_name,
				description: item.description ?? t("retreat.pageDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("layout.sidebar.retreatsList"),
						href: urls.index
					},
					{ label: item.retreat_name }
				]
			}), /* @__PURE__ */ jsx(RetreatForm, {
				item,
				categories,
				retreatStatuses,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { RetreatShow as default };

//# sourceMappingURL=show-DWU6WfJE.js.map