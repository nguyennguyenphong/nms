import { Stack } from "@mantine/core";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { t as TempleEventForm } from "./TempleEventForm-wv-M5k5v.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/create.tsx
function TempleEventCreate({ categories, eventTypes, eventStatuses, availableTags, defaultContact, contactRequired, urls }) {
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
				availableTags,
				defaultContact,
				contactRequired,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleEventCreate as default };

//# sourceMappingURL=create-B0JGlgHO.js.map