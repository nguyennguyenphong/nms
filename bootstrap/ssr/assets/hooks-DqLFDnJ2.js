import { Link, router, useForm } from "@inertiajs/react";
import { Anchor, Badge, Group, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-Ch6hUJr1.js";
import { i as Icon } from "./LanguageSwitcher-D2xrrzH7.js";
import { i as AppTooltip } from "./PageHeader-BxuSy-wg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { useState } from "react";
// resources/js/features/admin/temple-scripture/hooks/useScriptureAdditionalColumns.tsx
function useScriptureAdditionalColumns() {
	const { t } = useTranslation();
	return [
		{
			accessor: "category_name",
			title: t("templeScripture.category"),
			sortable: false,
			toggleable: true,
			render: (record) => record.category_name && record.category_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: record.category_url,
				size: "sm",
				fw: 500,
				onClick: (event) => event.stopPropagation(),
				children: record.category_name
			}) : record.category_name || "—"
		},
		{
			accessor: "author",
			title: t("templeScripture.author"),
			sortable: true,
			toggleable: true,
			render: (record) => record.author || "—"
		},
		{
			accessor: "translator",
			title: t("templeScripture.translator"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.translator || "—"
		},
		{
			accessor: "slug",
			title: t("templeScripture.slug"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.slug || "—"
		},
		{
			accessor: "download_count",
			title: t("templeScripture.downloadCount"),
			sortable: true,
			toggleable: true,
			textAlign: "center",
			render: (record) => /* @__PURE__ */ jsx(Text, {
				size: "sm",
				fw: 500,
				children: record.download_count
			})
		},
		{
			accessor: "view_count",
			title: t("templeScripture.viewCount"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			textAlign: "center",
			render: (record) => /* @__PURE__ */ jsx(Text, {
				size: "sm",
				fw: 500,
				children: record.view_count
			})
		},
		{
			accessor: "is_featured",
			title: t("templeScripture.featured"),
			sortable: true,
			toggleable: true,
			render: (record) => record.is_featured ? /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: "yellow",
				children: t("templeScripture.featuredYes")
			}) : /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				children: "—"
			})
		},
		{
			accessor: "is_public",
			title: t("templeScripture.status"),
			sortable: true,
			toggleable: true,
			render: (record) => /* @__PURE__ */ jsx(StatusBadge, {
				active: record.is_public,
				activeLabel: t("templeScripture.statusPublic"),
				inactiveLabel: t("templeScripture.statusHidden")
			})
		},
		{
			accessor: "created_at",
			title: t("templeScripture.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.created_at_formatted ?? record.created_at ?? "—"
		},
		{
			accessor: "creator_name",
			title: t("templeScripture.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeScripture.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (record) => record.updated_at_formatted ?? record.updated_at ?? "—"
		},
		{
			accessor: "updater_name",
			title: t("templeScripture.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeScripture.actions"),
			width: 110,
			textAlign: "center",
			sortable: false,
			toggleable: false,
			render: (record) => /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				justify: "center",
				wrap: "nowrap",
				onClick: (event) => event.stopPropagation(),
				children: [record.detail_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.edit"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "subtle",
						color: "blue",
						onClick: () => router.visit(record.detail_url),
						"aria-label": t("actions.edit"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "edit",
							size: 16
						})
					})
				}), record.delete_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "subtle",
						color: "red",
						onClick: () => router.visit(record.delete_url),
						"aria-label": t("actions.delete"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						})
					})
				})]
			})
		}
	];
}
// resources/js/features/admin/temple-scripture/hooks/useScriptureColumns.tsx
function useScriptureColumns() {
	const { t } = useTranslation();
	return [{
		accessor: "index",
		title: t("templeScripture.index"),
		width: 72,
		textAlign: "center",
		sortable: false,
		toggleable: false,
		render: (_record, index, rowNumber) => /* @__PURE__ */ jsx(Text, {
			size: "sm",
			c: "dimmed",
			fw: 500,
			children: rowNumber ?? index + 1
		})
	}, {
		accessor: "title",
		title: t("templeScripture.title"),
		sortable: true,
		toggleable: false,
		render: (record) => /* @__PURE__ */ jsx(Text, {
			size: "sm",
			fw: 500,
			children: record.title
		})
	}];
}
// resources/js/features/admin/temple-scripture/utils/scriptureFormData.ts
function getScriptureFormData(item) {
	return {
		category_id: item?.category_id ? String(item.category_id) : "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		author: item?.author ?? "",
		translator: item?.translator ?? "",
		summary: item?.summary ?? "",
		content: item?.content ?? "",
		cover_image: item?.cover_image ?? null,
		pdf_url: item?.pdf_url ?? null,
		epub_url: item?.epub_url ?? null,
		is_featured: item?.is_featured ?? false,
		is_public: item?.is_public ?? true,
		is_downloaded: item?.is_downloaded ?? true,
		remove_cover_image: false,
		remove_pdf_url: false,
		remove_epub_url: false,
		version: item?.version
	};
}
function serializeScriptureFormData(data, isUpdate) {
	const trimmedSlug = data.slug.trim();
	const trimmedAuthor = data.author.trim();
	const trimmedTranslator = data.translator.trim();
	const trimmedContent = data.content.trim();
	const payload = {
		category_id: data.category_id ? Number(data.category_id) : "",
		title: data.title.trim(),
		slug: trimmedSlug !== "" ? trimmedSlug : null,
		author: trimmedAuthor !== "" ? trimmedAuthor : null,
		translator: trimmedTranslator !== "" ? trimmedTranslator : null,
		summary: data.summary.trim(),
		content: trimmedContent !== "" ? trimmedContent : null,
		is_featured: data.is_featured,
		is_public: data.is_public,
		is_downloaded: data.is_downloaded,
		remove_cover_image: data.remove_cover_image,
		remove_pdf_url: data.remove_pdf_url,
		remove_epub_url: data.remove_epub_url
	};
	if (data.cover_image instanceof File) payload.cover_image = data.cover_image;
	if (data.pdf_url instanceof File) payload.pdf_url = data.pdf_url;
	if (data.epub_url instanceof File) payload.epub_url = data.epub_url;
	if (isUpdate) {
		payload._method = "PUT";
		if (data.version !== void 0) payload.version = data.version;
	}
	return payload;
}
// resources/js/features/admin/temple-scripture/hooks/useScriptureForm.ts
function useScriptureForm(item) {
	const isUpdate = Boolean(item);
	const form = useForm(getScriptureFormData(item));
	form.transform((data) => serializeScriptureFormData(data, isUpdate));
	const submitForm = (actionUrl) => {
		form.post(actionUrl, {
			forceFormData: true,
			preserveScroll: true
		});
	};
	return {
		form,
		submitForm,
		isUpdate
	};
}
// resources/js/features/admin/temple-scripture/hooks/useTempleScripture.ts
function useTempleScripture({ filters, indexUrl, currentPage }) {
	const [search, setSearch] = useState(filters.search ?? "");
	const [fetching, setFetching] = useState(false);
	const hasActiveFilters = search.trim() !== "";
	const visitIndex = (overrides = {}) => {
		const nextSearch = overrides.search !== void 0 ? overrides.search : search.trim() || null;
		router.get(indexUrl, {
			...nextSearch ? { search: nextSearch } : {},
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
			perPage: overrides.perPage ?? filters.perPage,
			page: overrides.page ?? currentPage
		}, {
			preserveState: true,
			preserveScroll: true,
			replace: true,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	};
	const searchScriptures = (nextSearch) => {
		const value = nextSearch !== void 0 ? nextSearch : search;
		setSearch(value);
		visitIndex({
			search: value.trim() || null,
			page: 1
		});
	};
	const resetFilters = () => {
		setSearch("");
		visitIndex({
			search: null,
			page: 1
		});
	};
	const changeSort = (sortBy, sortDir) => {
		visitIndex({
			sortBy,
			sortDir,
			page: 1
		});
	};
	const changeRecordsPerPage = (perPage) => {
		visitIndex({
			perPage,
			page: 1
		});
	};
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters,
		searchScriptures,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
export { useScriptureAdditionalColumns as i, useScriptureForm as n, useScriptureColumns as r, useTempleScripture as t };

//# sourceMappingURL=hooks-DqLFDnJ2.js.map