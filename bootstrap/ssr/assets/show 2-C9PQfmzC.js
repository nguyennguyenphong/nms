import { Stack } from "@mantine/core";
import { t as BuddhistForm } from "./BuddhistForm-DMjdcp9j.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/buddhist/show 2.tsx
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

//# sourceMappingURL=show%202-C9PQfmzC.js.map