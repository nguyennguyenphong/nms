import { Stack } from "@mantine/core";
import { t as RetreatForm } from "./RetreatForm-DrJ6vVec.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/retreat/show.tsx
function RetreatShow({ item, categories, retreatStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showRetreatTitle", { name: item.retreat_name }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.retreatTitle"),
				description: t("pageHeader.retreatDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.retreat"),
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

//# sourceMappingURL=show-Cf2GKd6U.js.map