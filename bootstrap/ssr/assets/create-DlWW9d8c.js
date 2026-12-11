import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/create-eLGtUkWY.js
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { t as TempleEventForm } from "./TempleEventForm-Db5Zhd-_.js";
========
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { t as TempleEventForm } from "./TempleEventForm-BtzRG5yU.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/create-DlWW9d8c.js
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

<<<<<<<< HEAD:bootstrap/ssr/assets/create-eLGtUkWY.js
//# sourceMappingURL=create-eLGtUkWY.js.map
========
//# sourceMappingURL=create-DlWW9d8c.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/create-DlWW9d8c.js
