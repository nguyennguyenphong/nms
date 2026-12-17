import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/setting/create.tsx
var SettingForm = lazy(() => import("./SettingForm-CMrzm-P2.js"));
function SettingCreate({ groupOptions, typeOptions, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.settingCreateTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.settingCreateTitle"),
				description: t("pageHeader.settingCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.settings"),
						href: urls.index
					},
					{ label: t("actions.create") }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(SettingForm, {
					groupOptions,
					typeOptions,
					actionUrl: urls.store,
					cancelUrl: urls.index
				})
			})]
		})
	});
}
export { SettingCreate as default };

//# sourceMappingURL=create-ypXaWRuW.js.map