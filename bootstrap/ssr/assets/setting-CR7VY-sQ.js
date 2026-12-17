import { t as __exportAll } from "./rolldown-runtime-D3KUYPsf.js";
import { router, usePage } from "@inertiajs/react";
import { Badge, Group, Skeleton, Stack, Text } from "@mantine/core";
import { Suspense, lazy, useCallback, useMemo, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/setting/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	key_name: "keyName",
	group_name: "groupName",
	type: "type",
	is_encrypted: "isEncrypted",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_COLUMN_ACCESSOR = {
	keyName: "key_name",
	groupName: "group_name",
	type: "type",
	isEncrypted: "is_encrypted",
	createdAt: "created_at",
	updatedAt: "updated_at"
};
// resources/js/features/admin/setting/hooks/useSetting.ts
function useSetting({ indexUrl, filters }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [fetching, setFetching] = useState(false);
	const navigate = useCallback((nextFilters) => {
		const params = {};
		const searchValue = (nextFilters.search ?? "").trim();
		if (searchValue !== "") params.search = searchValue;
		if (nextFilters.sortBy) params.sortBy = nextFilters.sortBy;
		if (nextFilters.sortDir) params.sortDir = nextFilters.sortDir;
		if (nextFilters.perPage) params.perPage = nextFilters.perPage;
		if (nextFilters.page && nextFilters.page > 1) params.page = nextFilters.page;
		router.get(indexUrl, params, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [indexUrl]);
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters: Boolean((filters.search ?? "").trim() !== ""),
		handleSearchSubmit: () => navigate({
			...filters,
			search,
			page: 1
		}),
		handleResetFilters: () => {
			setSearch("");
			navigate({
				sortBy: DEFAULT_SORT_BY,
				sortDir: DEFAULT_SORT_DIR,
				perPage: filters.perPage ?? 10,
				page: 1
			});
		},
		handleSortChange: (sortBy, sortDir) => navigate({
			...filters,
			sortBy,
			sortDir,
			page: 1
		}),
		handleRecordsPerPageChange: (perPage) => navigate({
			...filters,
			perPage,
			page: 1
		}),
		handlePageChange: (page) => navigate({
			...filters,
			page
		})
	};
}
// resources/js/features/admin/setting/hooks/useSettingAdditionalColumns.tsx
function useSettingAdditionalColumns() {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "description",
			title: t("setting.table.description"),
			toggleable: true,
			defaultToggle: false,
			width: 240,
			render: (record) => record.description || "—"
		},
		{
			accessor: "created_at",
			title: t("setting.table.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			width: 170,
			render: (record) => record.created_at || "—"
		},
		{
			accessor: "created_by_name",
			title: t("setting.table.createdBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.created_by_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("setting.table.updatedAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: true,
			width: 170,
			render: (record) => record.updated_at || "—"
		},
		{
			accessor: "updated_by_name",
			title: t("setting.table.updatedBy"),
			toggleable: true,
			defaultToggle: false,
			width: 150,
			render: (record) => record.updated_by_name || "—"
		},
		{
			accessor: "actions",
			title: t("setting.table.actions"),
			width: 110,
			textAlign: "center",
			toggleable: false,
			render: (record) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "center",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.edit"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "blue",
						"aria-label": t("actions.edit"),
						onClick: () => router.visit(record.urls.show),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "eye",
							size: 16
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						"aria-label": t("actions.delete"),
						onClick: () => router.visit(record.urls.deleteConfirmation),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				})]
			})
		}
	], [t]);
}
// resources/js/features/admin/setting/hooks/useSettingColumns.tsx
function useSettingColumns({ page, perPage }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "index",
			title: t("setting.table.index"),
			width: 68,
			textAlign: "center",
			render: (_record, index) => (page - 1) * perPage + index + 1
		},
		{
			accessor: "key_name",
			title: t("setting.table.keyName"),
			sortable: true,
			render: (record) => /* @__PURE__ */ jsx(Text, {
				fw: 500,
				size: "sm",
				children: record.key_name
			})
		},
		{
			accessor: "group_name",
			title: t("setting.table.groupName"),
			sortable: true,
			width: 140,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: "blue",
				size: "sm",
				children: record.group_name
			})
		},
		{
			accessor: "type",
			title: t("setting.table.type"),
			sortable: true,
			width: 115,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "outline",
				color: "teal",
				size: "sm",
				children: record.type
			})
		},
		{
			accessor: "display_value",
			title: t("setting.table.value"),
			width: 220,
			render: (record) => /* @__PURE__ */ jsx(Text, {
				size: "sm",
				lineClamp: 1,
				c: record.is_encrypted ? "dimmed" : void 0,
				children: record.display_value || "—"
			})
		},
		{
			accessor: "is_encrypted",
			title: t("setting.table.isEncrypted"),
			sortable: true,
			width: 130,
			render: (record) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: record.is_encrypted ? "orange" : "gray",
				size: "sm",
				children: record.is_encrypted ? t("setting.encryptedBadge") : t("setting.stats.plain")
			})
		}
	], [
		page,
		perPage,
		t
	]);
}
// resources/js/pages/admin/setting/index.tsx
var setting_exports = /* @__PURE__ */ __exportAll({ default: () => SettingIndex });
var SettingTable = lazy(() => import("./SettingTable-Dr1aRUBX.js"));
function SettingIndex({ settings, filters, urls }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const { search, setSearch, fetching, hasActiveFilters, handleSearchSubmit, handleResetFilters, handleSortChange, handleRecordsPerPageChange, handlePageChange } = useSetting({
		indexUrl: urls.index,
		filters
	});
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("pageHeader.settingTitle"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.settingTitle"),
				description: t("pageHeader.settingDescription"),
				breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.settings") }],
				actions: urls.create ? /* @__PURE__ */ jsx(AppButton, {
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "plus",
						size: 16
					}),
					onClick: () => router.visit(urls.create),
					children: t("actions.create")
				}) : void 0
			}), /* @__PURE__ */ jsx(SectionCard, {
				padding: "md",
				children: /* @__PURE__ */ jsx(Suspense, {
					fallback: /* @__PURE__ */ jsx(Skeleton, {
						height: 320,
						animate: true
					}),
					children: /* @__PURE__ */ jsx(SettingTable, {
						settings,
						filters,
						locale,
						search,
						fetching,
						hasActiveFilters,
						onSearchChange: setSearch,
						onSearchSubmit: handleSearchSubmit,
						onResetFilters: handleResetFilters,
						onSortChange: handleSortChange,
						onRecordsPerPageChange: handleRecordsPerPageChange,
						onPageChange: handlePageChange
					})
				})
			})]
		})
	});
}
export { DEFAULT_SORT_DIR as a, SORT_ACCESSOR_TO_QUERY as c, SettingIndex as default, DEFAULT_SORT_BY as i, useSettingColumns as n, PER_PAGE_OPTIONS as o, useSettingAdditionalColumns as r, QUERY_TO_COLUMN_ACCESSOR as s, setting_exports as t };

//# sourceMappingURL=setting-CR7VY-sQ.js.map