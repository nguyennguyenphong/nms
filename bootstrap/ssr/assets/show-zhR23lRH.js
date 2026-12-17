import { Skeleton, Stack } from "@mantine/core";
import { Suspense, lazy } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/setting/show.tsx
var SettingForm = lazy(() => import("./SettingForm-CMrzm-P2.js"));
function SettingShow({ item, groupOptions, typeOptions, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: item.key_name,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.settingDetailTitle"),
				description: t("pageHeader.settingDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.settings"),
						href: urls.index
					},
					{ label: item.key_name }
				]
			}), /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					height: 320,
					animate: true
				}),
				children: /* @__PURE__ */ jsx(SettingForm, {
					item,
					groupOptions,
					typeOptions,
					actionUrl: urls.update,
					cancelUrl: urls.index,
					deleteConfirmationUrl: urls.deleteConfirmation
				})
			})]
		})
	});
}
export { SettingShow as default };

//# sourceMappingURL=show-zhR23lRH.js.map