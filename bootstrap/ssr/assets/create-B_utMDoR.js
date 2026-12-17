import { Stack } from "@mantine/core";
import { t as TempleNewsForm } from "./TempleNewsForm-CyDkcE_d.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-news/create.tsx
function TempleNewsCreate({ categories, newsStatuses, newsPriorities, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.newsCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeNewsCreateTitle"),
				description: t("pageHeader.templeNewsCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeNews"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createTempleNews") }
				]
			}), /* @__PURE__ */ jsx(TempleNewsForm, {
				categories,
				newsStatuses,
				newsPriorities,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleNewsCreate as default };

//# sourceMappingURL=create-B_utMDoR.js.map