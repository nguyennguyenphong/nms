import { Stack } from "@mantine/core";
import { t as ScriptureForm } from "./ScriptureForm-CY2AExZ0.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-scripture/create.tsx
function TempleScriptureCreate({ categories, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.scripturesCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("templeScripture.createTitle"),
				description: t("templeScripture.createDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("templeScripture.breadcrumb"),
						href: urls.index
					},
					{ label: t("templeScripture.createBreadcrumb") }
				]
			}), /* @__PURE__ */ jsx(ScriptureForm, {
				categories,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleScriptureCreate as default };

//# sourceMappingURL=create-Dd3Y7QFQ.js.map