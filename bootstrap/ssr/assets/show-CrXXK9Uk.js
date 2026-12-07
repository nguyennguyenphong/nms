import { Stack } from "@mantine/core";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { t as TempleEventForm } from "./TempleEventForm-Bq1nt3b6.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/show.tsx
function TempleEventShow({ item, categories, eventTypes, eventStatuses, availableTags, urls }) {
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
				availableTags,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { TempleEventShow as default };

//# sourceMappingURL=show-CrXXK9Uk.js.map