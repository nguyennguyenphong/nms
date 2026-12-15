import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { n as useBuddhist, r as BuddhistStats, t as BuddhistTable } from "./BuddhistTable-CY9NUIoh.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-2vq5eEw9.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-wRLP_ofT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/buddhist/index 2.tsx
function BuddhistIndex({ buddhists, totalRecords, totalActive, totalHidden, totalDeleted, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, searchBuddhists, resetFilters, changeSort, changeRecordsPerPage, visitIndex } = useBuddhist({
		filters,
		indexUrl: urls.index,
		currentPage: buddhists.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.buddhists"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.buddhistTitle"),
					description: t("pageHeader.buddhistDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.buddhists") }],
					actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 16
						}),
						children: t("actions.create")
					}) : null
				}),
				/* @__PURE__ */ jsx(BuddhistStats, {
					locale,
					totalRecords,
					totalActive,
					totalHidden,
					totalDeleted
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(BuddhistTable, {
						buddhists,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearchSubmit: searchBuddhists,
						onResetFilters: resetFilters,
						onSortChange: changeSort,
						onRecordsPerPageChange: changeRecordsPerPage,
						onPageChange: (nextPage) => visitIndex({ page: nextPage })
					})
				})
			]
		})
	});
}
export { BuddhistIndex as default };

//# sourceMappingURL=index%202-DOb_p18f.js.map