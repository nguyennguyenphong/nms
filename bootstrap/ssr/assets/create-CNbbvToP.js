import { Stack } from "@mantine/core";
import { t as RetreatForm } from "./RetreatForm-CcwRA01Q.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat/create.tsx
function RetreatCreate({ categories, retreatStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.retreatsCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.retreatCreateTitle"),
				description: t("pageHeader.retreatCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.retreat"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createRetreat") }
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

//# sourceMappingURL=create-CNbbvToP.js.map