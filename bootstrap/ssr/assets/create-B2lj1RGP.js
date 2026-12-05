import { Stack } from "@mantine/core";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CzB0NSoe.js";
import { t as TempleEventForm } from "./TempleEventForm-fMbSgE5S.js";
import { c as useTranslation } from "./LanguageSwitcher-Dfh3BNa4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/create.tsx
function TempleEventCreate({ categories, eventTypes, eventStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.eventsCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeEventCreateTitle"),
				description: t("pageHeader.templeEventCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeEvent"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createTempleEvent") }
				]
			}), /* @__PURE__ */ jsx(TempleEventForm, {
				categories,
				eventTypes,
				eventStatuses,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleEventCreate as default };

//# sourceMappingURL=create-B2lj1RGP.js.map