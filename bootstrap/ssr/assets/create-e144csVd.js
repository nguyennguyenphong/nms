import { Stack } from "@mantine/core";
import { t as CharityActivityForm } from "./CharityActivityForm-CFDMnRO6.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/charity-activity/create.tsx
function CharityActivityCreate({ funds, activityTypes, activityStatuses, availableTags, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.charityActivitiesCreate"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.charityActivityCreateTitle"),
				description: t("pageHeader.charityActivityCreateDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.charityActivity"),
						href: urls.index
					},
					{ label: t("pageHeader.breadcrumbs.createCharityActivity") }
				]
			}), /* @__PURE__ */ jsx(CharityActivityForm, {
				funds,
				activityTypes,
				activityStatuses,
				availableTags,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { CharityActivityCreate as default };

//# sourceMappingURL=create-e144csVd.js.map