import { Stack } from "@mantine/core";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CgifPTvV.js";
import { t as TempleEventForm } from "./TempleEventForm-yQklS2xH.js";
import { c as useTranslation } from "./LanguageSwitcher-CIyrQJ6w.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/show.tsx
function TempleEventShow({ item, categories, eventTypes, eventStatuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.showEventTitle", { name: item.title }),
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

//# sourceMappingURL=show-DgGwqGAC.js.map