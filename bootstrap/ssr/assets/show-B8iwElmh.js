import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/show-Dr4vE2EW.js
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { t as TempleEventForm } from "./TempleEventForm-Db5Zhd-_.js";
========
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BoRCNhXb.js";
import { t as TempleEventForm } from "./TempleEventForm-BtzRG5yU.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/show-B8iwElmh.js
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

<<<<<<<< HEAD:bootstrap/ssr/assets/show-Dr4vE2EW.js
//# sourceMappingURL=show-Dr4vE2EW.js.map
========
//# sourceMappingURL=show-B8iwElmh.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/show-B8iwElmh.js
