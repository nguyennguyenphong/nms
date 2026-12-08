import { router, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { n as useDharmaVoice, r as DharmaVoiceStats, t as DharmaVoiceTable } from "./components-BBpNyOFe.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-JSF7mLti.js";
import { i as Icon, s as SectionCard } from "./LanguageSwitcher-CBPFjzMr.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/dharma-voice/index.tsx
function DharmaVoiceIndex({ voices, categories, mediaTypes, statuses, totalVoices, totalActive, totalHidden, totalDeletedData, filters, urls }) {
	const { t } = useTranslation();
	const { locale } = usePage().props;
	const index = useDharmaVoice({
		filters,
		indexUrl: urls.index,
		currentPage: voices.current_page
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.dharmaVoicesList"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.dharmaVoiceTitle"),
					description: t("pageHeader.dharmaVoiceDescription"),
					breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.dharmaVoice") }],
					actions: /* @__PURE__ */ jsx(AppButton, {
						onClick: () => router.visit(urls.create),
						"aria-label": t("actions.create"),
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "plus",
							size: 17
						}),
						children: t("actions.create")
					})
				}),
				/* @__PURE__ */ jsx(DharmaVoiceStats, {
					locale,
					totalVoices,
					totalActive,
					totalHidden,
					totalDeleted: totalDeletedData
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					padding: "md",
					children: /* @__PURE__ */ jsx(DharmaVoiceTable, {
						voices,
						categories,
						mediaTypes,
						statuses,
						filters,
						locale,
						search: index.search,
						categoryId: index.categoryId,
						type: index.type,
						status: index.status,
						fetching: index.fetching,
						hasActiveFilters: index.hasActiveFilters,
						onSearchChange: index.setSearch,
						onSearch: index.searchVoices,
						onCategoryChange: index.changeCategory,
						onTypeChange: index.changeType,
						onStatusChange: index.changeStatus,
						onClearFilters: index.resetFilters,
						onSortChange: index.changeSort,
						onPageChange: index.changePage,
						onRecordsPerPageChange: index.changeRecordsPerPage,
						onEdit: index.navigateToDetail,
						onDelete: index.navigateToDelete
					})
				})
			]
		})
	});
}
export { DharmaVoiceIndex as default };

//# sourceMappingURL=dharma-voice-DCqXmEyu.js.map