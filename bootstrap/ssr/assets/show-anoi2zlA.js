import { Stack } from "@mantine/core";
import { t as CharityActivityForm } from "./CharityActivityForm-DXQLptKe.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CSutCkmR.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/charity-activity/show.tsx
function CharityActivityShow({ item, funds, activityTypes, activityStatuses, availableTags, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showCharityActivityTitle", { name: item.title }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.charityActivityTitle", { name: item.title }),
				description: t("pageHeader.charityActivityDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.charityActivity"),
						href: urls.index
					},
					{ label: item.title }
				]
			}), /* @__PURE__ */ jsx(CharityActivityForm, {
				item,
				funds,
				activityTypes,
				activityStatuses,
				availableTags,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { CharityActivityShow as default };

//# sourceMappingURL=show-anoi2zlA.js.map