import { Link, router, useForm } from "@inertiajs/react";
import { Anchor, Badge, Group } from "@mantine/core";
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
			render: (scripture) => scripture.category_name && scripture.category_url ? /* @__PURE__ */ jsx(Anchor, {
				component: Link,
				href: scripture.category_url,
				size: "sm",
				fw: 500,
				onClick: (event) => event.stopPropagation(),
				children: scripture.category_name
			}) : scripture.category_name || "—"
		},
		{
			accessor: "slug",
			title: t("templeScripture.slug"),
			sortable: true,
			toggleable: true,
			render: (scripture) => scripture.slug || "—"
		},
		{
			accessor: "author",
			title: t("templeScripture.author"),
			sortable: true,
			toggleable: true,
			render: (scripture) => scripture.author || "—"
		},
		{
			accessor: "translator",
			title: t("templeScripture.translator"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => scripture.translator || "—"
		},
		{
			accessor: "summary",
			title: t("templeScripture.summary"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => scripture.summary || "—"
		},
		{
			accessor: "pdf_page_count",
			title: t("templeScripture.pdfPageCount"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => scripture.pdf_page_count ?? "—"
		},
		{
			accessor: "download_count",
			title: t("templeScripture.downloadCount"),
			sortable: true,
			toggleable: true,
			render: (scripture) => scripture.download_count
		},
		{
			accessor: "view_count",
			title: t("templeScripture.viewCount"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => scripture.view_count
		},
		{
			accessor: "is_featured",
			title: t("templeScripture.featured"),
			sortable: true,
			toggleable: true,
			render: (scripture) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: scripture.is_featured ? "yellow" : "gray",
				children: scripture.is_featured ? t("templeScripture.featuredYes") : t("templeScripture.featuredNo")
			})
		},
		{
			accessor: "is_downloaded",
			title: t("templeScripture.isDownloaded"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => /* @__PURE__ */ jsx(Badge, {
				size: "sm",
				variant: "light",
				color: scripture.is_downloaded ? "green" : "gray",
				children: scripture.is_downloaded ? t("templeScripture.downloadAllowed") : t("templeScripture.downloadDisabled")
			})
		},
		{
			accessor: "is_public",
			title: t("templeScripture.status"),
			sortable: true,
			toggleable: true,
			render: (scripture) => /* @__PURE__ */ jsx(StatusBadge, {
				status: scripture.is_public ? "active" : "inactive",
				labels: {
					active: t("templeScripture.statusPublic"),
					inactive: t("templeScripture.statusHidden")
				}
			})
		},
		{
			accessor: "created_at",
			title: t("templeScripture.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => scripture.created_at_formatted || "—"
		},
		{
			accessor: "created_name",
			title: t("templeScripture.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => scripture.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("templeScripture.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (scripture) => scripture.updated_at_formatted || "—"
		},
		{
			accessor: "updated_name",
			title: t("templeScripture.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (scripture) => scripture.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("templeScripture.actions"),
			textAlign: "right",
			toggleable: false,
			render: (scripture) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [scripture.detail_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.edit"),
						onClick: () => router.visit(scripture.detail_url),
						"aria-label": `${t("actions.edit")}: ${scripture.title}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 17
						})
					})
				}), scripture.delete_confirmation_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						title: t("actions.delete"),
						onClick: () => router.visit(scripture.delete_confirmation_url),
						"aria-label": `${t("actions.delete")}: ${scripture.title}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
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
		sortable: false,
		toggleable: false,
		render: (_scripture, index) => index + 1
	}, {
		accessor: "title",
		title: t("templeScripture.title"),
		sortable: true,
		toggleable: false,
		render: (scripture) => scripture.title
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
var sortableColumns = /* @__PURE__ */ new Set([
	"title",
	"slug",
	"author",
	"download_count",
	"view_count",
	"is_featured",
	"is_public",
	"created_at",
	"updated_at"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useTempleScripture({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.per_page
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.per_page));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.per_page) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.per_page
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.per_page));
	}
	const hasActiveFilters = search.trim() !== "" || filters.per_page !== 10;
	function visitIndex(overrides = {}, replace = false) {
		router.get(indexUrl, {
			search,
			sort_by: filters.sort_by,
			sort_dir: filters.sort_dir,
			per_page: Number(perPage),
			page: currentPage,
			...overrides
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}
	function searchScriptures() {
		visitIndex({
			search: search.trim(),
			page: 1
		}, true);
	}
	function resetFilters() {
		setSearch("");
		setPerPage("10");
		visitIndex({
			search: "",
			sort_by: "updated_at",
			sort_dir: "desc",
			per_page: 10,
			page: 1
		}, true);
	}
	function changeSort(sortBy, sortDir) {
		if (!isSortableColumn(sortBy)) return;
		visitIndex({
			sort_by: sortBy,
			sort_dir: sortDir,
			page: 1
		});
	}
	function changeRecordsPerPage(nextPerPage) {
		setPerPage(String(nextPerPage));
		visitIndex({
			per_page: nextPerPage,
			page: 1
		});
	}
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

//# sourceMappingURL=hooks-CKdsAv6d.js.map