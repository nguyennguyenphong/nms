import { Stack } from "@mantine/core";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-D7BxKBo6.js";
import { t as TempleEventForm } from "./TempleEventForm-CIfdVP5B.js";
import { c as useTranslation } from "./LanguageSwitcher-vm2HBr4h.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/show.tsx
function TempleEventShow({ item, categories, eventTypes, eventStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showEventTitle", { name: item.title }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeEventTitle", { name: item.title }),
				description: t("pageHeader.templeEventDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.templeEvent"),
						href: urls.index
					},
					{ label: item.title }
				]
			}), /* @__PURE__ */ jsx(TempleEventForm, {
				item,
				categories,
				eventTypes,
				eventStatuses,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { TempleEventShow as default };

//# sourceMappingURL=show-YgwQdrvp.js.map