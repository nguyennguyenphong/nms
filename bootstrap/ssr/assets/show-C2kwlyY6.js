import { Stack } from "@mantine/core";
import { t as BuddhistForm } from "./BuddhistForm-DvSr6ll9.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/buddhist/show.tsx
function BuddhistShow({ item, templeInfo, pdfAssets, users, genders, urls }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.buddhistDetailTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.buddhistDetailTitle"),
				description: t("pageHeader.buddhistDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.buddhists"),
						href: urls.index
					},
					{ label: item.full_name }
				]
			}), /* @__PURE__ */ jsx(BuddhistForm, {
				item,
				templeInfo,
				pdfAssets,
				users,
				genders,
				actionUrl: urls.update,
				cancelUrl: urls.index,
				exportRefugeCardUrl: urls.exportRefugeCard,
				deleteConfirmationUrl: urls.deleteConfirmation,
				searchUsersUrl: urls.searchUsers
			})]
		})
	});
}
export { BuddhistShow as default };

//# sourceMappingURL=show-C2kwlyY6.js.map