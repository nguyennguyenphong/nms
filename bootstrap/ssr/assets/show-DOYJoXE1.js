import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/show-Bnb_KzG8.js
import { i as DharmaVoiceForm } from "./components-CNzTYwqb.js";
========
import { n as AdminLayout, t as PageHeader } from "./PageHeader-BxuSy-wg.js";
import { t as TempleEventForm } from "./TempleEventForm-7G8iKaqW.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-DOYJoXE1.js
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-DS4L4a9T.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice/show.tsx
function DharmaVoiceShow({ item, categories, monastics, mediaTypes, statuses, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showDharmaVoiceTitle", { name: item.title }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.dharmaVoiceTitle", { name: item.title }),
				description: t("pageHeader.dharmaVoiceDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.dharmaVoice"),
						href: urls.index
					},
					{ label: item.title }
				]
			}), /* @__PURE__ */ jsx(DharmaVoiceForm, {
				item,
				categories,
				monastics,
				mediaTypes,
				statuses,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { DharmaVoiceShow as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/show-Bnb_KzG8.js
//# sourceMappingURL=show-Bnb_KzG8.js.map
========
//# sourceMappingURL=show-DOYJoXE1.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/show-DOYJoXE1.js
