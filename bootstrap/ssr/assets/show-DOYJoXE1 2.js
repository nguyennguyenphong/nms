import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/show-DATpCuEb.js
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { t as TempleEventForm } from "./TempleEventForm-n0a2ahPo.js";
========
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { t as TempleEventForm } from "./TempleEventForm-7G8iKaqW.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-DOYJoXE1 2.js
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

<<<<<<<< HEAD:bootstrap/ssr/assets/show-DATpCuEb.js
//# sourceMappingURL=show-DATpCuEb.js.map
========
//# sourceMappingURL=show-DOYJoXE1.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-DOYJoXE1 2.js
