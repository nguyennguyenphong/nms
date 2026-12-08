import { ActionIcon, Badge, Box, FileInput, Grid, Group, Image, SimpleGrid, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as NumberField, t as TextareaField } from "./TextareaField-CxVBuQoc.js";
import { i as Icon, n as SelectField, s as SectionCard } from "./LanguageSwitcher-CBPFjzMr.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { i as AppCombobox, n as APP_DROPZONE_PRESETS, r as TinyMCEEditor, t as AppDropzone } from "./AppDropzone-1rwKDjoU.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { IconX } from "@tabler/icons-react";
import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import { i as AppTooltip } from "./PageHeader-JSF7mLti.js";
import { router, useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-CC8_CkCM.js";
import { t as StatCard } from "./StatCard-7ViKfPRi.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as DataTable } from "./DataTable-DI3b7r_i.js";
// resources/js/features/admin/dharma-voice/components/DharmaVoiceForm/components/DharmaVoiceConfigSection.tsx
function DharmaVoiceConfigSection({ form, statuses }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.dharmaVoiceConfig"),
		description: t("cards.dharmaVoiceConfigDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					label: t("input.labels.dharmaVoiceStatus"),
					placeholder: t("input.placeholders.dharmaVoiceStatus"),
					required: true,
					data: statuses,
					value: form.data.status,
					error: form.errors.status,
					onChange: (value) => {
						form.setData("status", value ?? "published");
						if (form.errors.status) form.clearErrors("status");
					}
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(NumberField, {
					label: t("input.labels.duration"),
					placeholder: t("input.placeholders.duration"),
					min: 0,
					value: form.data.duration,
					error: form.errors.duration,
					onChange: (value) => {
						form.setData("duration", value === "" ? "" : String(value));
						if (form.errors.duration) form.clearErrors("duration");
					}
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("input.labels.isFeatured"),
					checked: form.data.is_featured,
					onChange: (event) => {
						form.setData("is_featured", event.currentTarget.checked);
					}
				})
			})
		] })
	});
}
// resources/js/features/admin/dharma-voice/components/DharmaVoiceForm/components/DharmaVoiceInfoSection.tsx
function DharmaVoiceInfoSection({ form, categories, monastics }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.dharmaVoiceInformation"),
		description: t("cards.dharmaVoiceInformationDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						label: t("input.labels.dharmaVoiceCategory"),
						placeholder: t("input.placeholders.dharmaVoiceCategory"),
						required: true,
						data: categories.map((category) => ({
							value: String(category.id),
							label: category.dharma_category_name,
							disabled: !category.is_active
						})),
						value: form.data.category_id || null,
						error: form.errors.category_id,
						onChange: (value) => {
							form.setData("category_id", value ?? "");
							if (form.errors.category_id) form.clearErrors("category_id");
						},
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.slug"),
						placeholder: t("input.placeholders.slug"),
						maxLength: 255,
						value: form.data.slug,
						error: form.errors.slug,
						description: t("input.helptexts.slug"),
						onChange: (event) => {
							form.setData("slug", event.currentTarget.value);
							if (form.errors.slug) form.clearErrors("slug");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.dharmaVoiceTitle"),
						placeholder: t("input.placeholders.dharmaVoiceTitle"),
						required: true,
						autoFocus: true,
						minLength: 3,
						maxLength: 500,
						value: form.data.title,
						error: form.errors.title,
						onChange: (event) => {
							form.setData("title", event.currentTarget.value);
							if (form.errors.title) form.clearErrors("title");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("input.labels.hasAccount"),
						checked: form.data.has_account,
						onChange: (event) => {
							const checked = event.currentTarget.checked;
							form.setData("has_account", checked);
							if (checked) form.setData("monastic_name", "");
							else form.setData("monastic_id", "");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: form.data.has_account ? /* @__PURE__ */ jsx(AppCombobox, {
						label: t("input.labels.monastic"),
						placeholder: t("input.placeholders.monastic"),
						data: monastics,
						value: form.data.monastic_id || null,
						error: form.errors.monastic_id,
						onChange: (value) => {
							form.setData("monastic_id", value ?? "");
							if (form.errors.monastic_id) form.clearErrors("monastic_id");
						}
					}) : /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.monasticName"),
						placeholder: t("input.placeholders.monasticName"),
						maxLength: 255,
						value: form.data.monastic_name,
						error: form.errors.monastic_name,
						onChange: (event) => {
							form.setData("monastic_name", event.currentTarget.value);
							if (form.errors.monastic_name) form.clearErrors("monastic_name");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.description"),
						placeholder: t("input.placeholders.description"),
						value: form.data.description,
						error: form.errors.description,
						onChange: (event) => {
							form.setData("description", event.currentTarget.value);
							if (form.errors.description) form.clearErrors("description");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("input.labels.content"),
						value: form.data.content,
						error: form.errors.content,
						onChange: (content) => {
							form.setData("content", content);
							if (form.errors.content) form.clearErrors("content");
						}
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/dharma-voice/components/DharmaVoiceForm/components/DharmaVoiceMediaSection.tsx
function resolveExistingUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function DharmaVoiceMediaSection({ form, mediaTypes }) {
	const { t } = useTranslation();
	const thumbnailValue = form.data.thumbnail;
	const previewUrl = useMemo(() => {
		if (thumbnailValue instanceof File) return URL.createObjectURL(thumbnailValue);
		if (typeof thumbnailValue === "string" && thumbnailValue.trim() !== "") return resolveExistingUrl(thumbnailValue);
		return null;
	}, [thumbnailValue]);
	useEffect(() => {
		return () => {
			if (previewUrl && previewUrl.startsWith("blob:")) URL.revokeObjectURL(previewUrl);
		};
	}, [previewUrl]);
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.dharmaVoiceMedia"),
		description: t("cards.dharmaVoiceMediaDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						label: t("input.labels.dharmaVoiceType"),
						placeholder: t("input.placeholders.dharmaVoiceType"),
						required: true,
						data: mediaTypes,
						value: form.data.type,
						error: form.errors.type,
						onChange: (value) => {
							form.setData("type", value ?? "video");
							if (form.errors.type) form.clearErrors("type");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 8
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.mediaUrl"),
						placeholder: t("input.placeholders.mediaUrl"),
						maxLength: 500,
						value: form.data.media_url,
						error: form.errors.media_url,
						onChange: (event) => {
							form.setData("media_url", event.currentTarget.value);
							if (form.errors.media_url) form.clearErrors("media_url");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(FileInput, {
						label: t("input.labels.mediaFile"),
						value: form.data.media_file,
						error: form.errors.media_file,
						accept: ".mp3,.wav,.ogg,.m4a,.mp4,.webm,.aac,.pdf",
						clearable: true,
						onChange: (file) => {
							form.setData("media_file", file);
							form.setData("remove_media_file", file === null && Boolean(form.data.media_url));
							if (form.errors.media_file) form.clearErrors("media_file");
						}
					})
				}),
				/* @__PURE__ */ jsxs(Grid.Col, {
					span: 12,
					children: [/* @__PURE__ */ jsx(AppDropzone, {
						label: t("input.labels.thumbnail"),
						description: t("input.helptexts.thumbnailEvent"),
						accept: APP_DROPZONE_PRESETS.image.accept,
						maxSize: APP_DROPZONE_PRESETS.image.maxSize,
						maxFiles: 1,
						value: thumbnailValue instanceof File ? [thumbnailValue] : [],
						error: form.errors.thumbnail,
						onDrop: (files) => {
							const file = files[0] ?? null;
							form.setData("thumbnail", file);
							form.setData("remove_thumbnail", false);
							if (form.errors.thumbnail) form.clearErrors("thumbnail");
						}
					}), previewUrl && /* @__PURE__ */ jsxs(Group, {
						mt: "xs",
						gap: "sm",
						align: "center",
						children: [/* @__PURE__ */ jsxs(Box, {
							pos: "relative",
							w: 120,
							children: [/* @__PURE__ */ jsx(Image, {
								src: previewUrl,
								alt: form.data.title || "Thumbnail",
								radius: "sm",
								h: 80,
								fit: "cover"
							}), /* @__PURE__ */ jsx(AppTooltip, {
								label: t("actions.delete"),
								children: /* @__PURE__ */ jsx(ActionIcon, {
									size: "xs",
									color: "red",
									variant: "filled",
									pos: "absolute",
									top: 4,
									right: 4,
									onClick: () => {
										form.setData("thumbnail", null);
										form.setData("remove_thumbnail", true);
									},
									children: /* @__PURE__ */ jsx(IconX, { size: 12 })
								})
							})]
						}), /* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							children: thumbnailValue instanceof File ? thumbnailValue.name : String(thumbnailValue)
						})]
					})]
				})
			] })
		})
	});
}
// resources/js/features/admin/dharma-voice/components/DharmaVoiceForm/utils/getDharmaVoiceFormData.ts
function getDharmaVoiceFormData(item) {
	const hasAccount = item ? Boolean(item.monastic_id) : true;
	return {
		category_id: item ? String(item.category_id) : "",
		has_account: hasAccount,
		monastic_id: item?.monastic_id ? String(item.monastic_id) : "",
		monastic_name: !hasAccount && item?.monastic_name ? item.monastic_name : "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		content: item?.content ?? "",
		type: item?.type ?? "video",
		media_url: item?.media_url ?? "",
		media_file: null,
		remove_media_file: false,
		duration: item?.duration !== null && item?.duration !== void 0 ? String(item.duration) : "",
		is_featured: item?.is_featured ?? false,
		status: item?.status ?? "published",
		thumbnail: item?.thumbnail ?? null,
		remove_thumbnail: false,
		version: item?.version
	};
}
// resources/js/features/admin/dharma-voice/components/DharmaVoiceForm/hooks/useDharmaVoiceForm.ts
function useDharmaVoiceForm(item) {
	const form = useForm(getDharmaVoiceFormData(item));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getDharmaVoiceFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	return form;
}
// resources/js/features/admin/dharma-voice/components/DharmaVoiceForm/DharmaVoiceForm.tsx
function DharmaVoiceForm({ item, categories, monastics, mediaTypes, statuses, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const form = useDharmaVoiceForm(item);
	function submit(event) {
		event.preventDefault();
		if (item) {
			form.transform((data) => ({
				...data,
				_method: "put"
			}));
			form.post(actionUrl, {
				forceFormData: true,
				preserveScroll: true
			});
			return;
		}
		form.transform((data) => data);
		form.post(actionUrl, {
			forceFormData: true,
			preserveScroll: true
		});
	}
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(DharmaVoiceInfoSection, {
					form,
					categories,
					monastics
				}),
				/* @__PURE__ */ jsx(DharmaVoiceMediaSection, {
					form,
					mediaTypes
				}),
				/* @__PURE__ */ jsx(DharmaVoiceConfigSection, {
					form,
					statuses
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: indexUrl,
						label: t("actions.backToList")
					},
					save: {
						loading: form.processing,
						label: t("actions.save")
					},
					delete: item && deleteUrl ? {
						show: true,
						href: deleteUrl,
						label: t("actions.delete")
					} : false,
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		})
	});
}
// resources/js/features/admin/dharma-voice/components/DharmaVoiceStats.tsx
function DharmaVoiceStats({ locale, totalVoices, totalActive, totalHidden, totalDeleted }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			xs: 2,
			xl: 4
		},
		spacing: "md",
		children: [
			/* @__PURE__ */ jsx(StatCard, {
				label: t("dharmaVoice.totalVoices"),
				value: totalVoices,
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "activity",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("dharmaVoice.activeCount"),
				value: totalActive,
				color: "green",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("dharmaVoice.hiddenCount"),
				value: totalHidden,
				color: "gray",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "eyeOff",
					size: 20
				}),
				locale
			}),
			/* @__PURE__ */ jsx(StatCard, {
				label: t("dharmaVoice.deletedCount"),
				value: totalDeleted,
				color: "red",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "trash",
					size: 20
				}),
				locale
			})
		]
	});
}
// resources/js/features/admin/dharma-voice/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	title: "title",
	slug: "slug",
	type: "type",
	status: "status",
	view_count: "viewCount",
	is_featured: "isFeatured",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	title: "title",
	slug: "slug",
	type: "type",
	status: "status",
	viewCount: "view_count",
	view_count: "view_count",
	isFeatured: "is_featured",
	is_featured: "is_featured",
	createdAt: "created_at",
	created_at: "created_at",
	updatedAt: "updated_at",
	updated_at: "updated_at"
};
function isColumnAccessor(value) {
	return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
function buildDharmaVoiceActionUrls(indexUrl, id) {
	const base = indexUrl.replace(/\/+$/, "");
	return {
		detailUrl: `${base}/${id}`,
		deleteConfirmationUrl: `${base}/${id}/delete`
	};
}
// resources/js/features/admin/dharma-voice/hooks/useDharmaVoice.ts
function useDharmaVoice({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		categoryId: filters.categoryId,
		type: filters.type,
		status: filters.status,
		perPage: filters.perPage
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [categoryId, setCategoryId] = useState(filters.categoryId ?? "");
	const [type, setType] = useState(filters.type ?? "");
	const [status, setStatus] = useState(filters.status ?? "");
	const [perPage, setPerPage] = useState(String(filters.perPage));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.categoryId !== filters.categoryId || prevFilters.type !== filters.type || prevFilters.status !== filters.status || prevFilters.perPage !== filters.perPage) {
		setPrevFilters({
			search: filters.search,
			categoryId: filters.categoryId,
			type: filters.type,
			status: filters.status,
			perPage: filters.perPage
		});
		setSearch(filters.search ?? "");
		setCategoryId(filters.categoryId ?? "");
		setType(filters.type ?? "");
		setStatus(filters.status ?? "");
		setPerPage(String(filters.perPage));
	}
	const visitIndex = useCallback((overrides = {}, replace = false) => {
		router.get(indexUrl, {
			search: overrides.search ?? search,
			categoryId: overrides.categoryId ?? categoryId,
			type: overrides.type ?? type,
			status: overrides.status ?? status,
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
			perPage: overrides.perPage ?? Number(perPage),
			page: overrides.page ?? currentPage
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [
		indexUrl,
		search,
		categoryId,
		type,
		status,
		filters.sortBy,
		filters.sortDir,
		perPage,
		currentPage
	]);
	const searchVoices = useCallback(() => {
		visitIndex({
			search,
			page: 1
		}, true);
	}, [visitIndex, search]);
	const changeCategory = useCallback((value) => {
		setCategoryId(value);
		visitIndex({
			categoryId: value,
			page: 1
		});
	}, [visitIndex]);
	const changeType = useCallback((value) => {
		setType(value);
		visitIndex({
			type: value,
			page: 1
		});
	}, [visitIndex]);
	const changeStatus = useCallback((value) => {
		setStatus(value);
		visitIndex({
			status: value,
			page: 1
		});
	}, [visitIndex]);
	const resetFilters = useCallback(() => {
		setSearch("");
		setCategoryId("");
		setType("");
		setStatus("");
		setPerPage(String(10));
		visitIndex({
			search: "",
			categoryId: "",
			type: "",
			status: "",
			sortBy: DEFAULT_SORT_BY,
			sortDir: DEFAULT_SORT_DIR,
			perPage: 10,
			page: 1
		}, true);
	}, [visitIndex]);
	const changeSort = useCallback((accessor, direction) => {
		if (!isColumnAccessor(accessor)) return;
		visitIndex({
			sortBy: SORT_ACCESSOR_TO_QUERY[accessor],
			sortDir: direction,
			page: 1
		});
	}, [visitIndex]);
	const changePage = useCallback((page) => {
		visitIndex({ page });
	}, [visitIndex]);
	const changeRecordsPerPage = useCallback((value) => {
		setPerPage(String(value));
		visitIndex({
			perPage: value,
			page: 1
		});
	}, [visitIndex]);
	const navigateToDetail = useCallback((voice) => {
		const { detailUrl } = buildDharmaVoiceActionUrls(indexUrl, voice.id);
		router.visit(detailUrl);
	}, [indexUrl]);
	const navigateToDelete = useCallback((voice) => {
		const { deleteConfirmationUrl } = buildDharmaVoiceActionUrls(indexUrl, voice.id);
		router.visit(deleteConfirmationUrl);
	}, [indexUrl]);
	return {
		search,
		setSearch,
		categoryId,
		type,
		status,
		perPage,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || Boolean(categoryId || filters.categoryId) || Boolean(type || filters.type) || Boolean(status || filters.status) || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || Number(perPage) !== 10,
		searchVoices,
		changeCategory,
		changeType,
		changeStatus,
		resetFilters,
		changeSort,
		changePage,
		changeRecordsPerPage,
		navigateToDetail,
		navigateToDelete
	};
}
// resources/js/features/admin/dharma-voice/hooks/useDharmaVoiceAdditionalColumns.tsx
var STATUS_BADGE_COLORS = {
	published: "green",
	draft: "yellow",
	archived: "red"
};
function useDharmaVoiceAdditionalColumns({ onEdit, onDelete }) {
	const { t } = useTranslation();
	return useMemo(() => [
		{
			accessor: "category_name",
			title: t("dharmaVoice.category"),
			sortable: false,
			toggleable: true,
			render: (voice) => voice.category_name || "—"
		},
		{
			accessor: "monastic_name",
			title: t("dharmaVoice.monastic"),
			sortable: false,
			toggleable: true,
			render: (voice) => voice.monastic_name || "—"
		},
		{
			accessor: "type",
			title: t("dharmaVoice.type"),
			sortable: true,
			toggleable: true,
			render: (voice) => voice.type_label || voice.type
		},
		{
			accessor: "duration",
			title: t("dharmaVoice.duration"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (voice) => voice.duration_formatted || "—"
		},
		{
			accessor: "view_count",
			title: t("dharmaVoice.viewCount"),
			textAlign: "center",
			sortable: true,
			toggleable: true
		},
		{
			accessor: "is_featured",
			title: t("dharmaVoice.isFeatured"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (voice) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: voice.is_featured ? "blue" : "gray",
				children: voice.is_featured ? t("dharmaVoice.featured") : t("dharmaVoice.normal")
			})
		},
		{
			accessor: "status",
			title: t("dharmaVoice.status"),
			sortable: true,
			toggleable: true,
			render: (voice) => /* @__PURE__ */ jsx(Badge, {
				variant: "light",
				color: STATUS_BADGE_COLORS[voice.status] ?? "gray",
				children: voice.status_label || voice.status
			})
		},
		{
			accessor: "created_at",
			title: t("dharmaVoice.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (voice) => voice.created_at || "—"
		},
		{
			accessor: "creator_name",
			title: t("dharmaVoice.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (voice) => voice.creator_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("dharmaVoice.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (voice) => voice.updated_at || "—"
		},
		{
			accessor: "updater_name",
			title: t("dharmaVoice.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (voice) => voice.updater_name || "—"
		},
		{
			accessor: "actions",
			title: t("dharmaVoice.actions"),
			textAlign: "right",
			toggleable: false,
			render: (voice) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.edit"),
						onClick: () => onEdit(voice),
						"aria-label": `${t("actions.edit")}: ${voice.title}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 17
						})
					})
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.delete"),
						onClick: () => onDelete(voice),
						color: "red",
						"aria-label": `${t("actions.delete")}: ${voice.title}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
						})
					})
				})]
			})
		}
	], [
		t,
		onEdit,
		onDelete
	]);
}
// resources/js/features/admin/dharma-voice/hooks/useDharmaVoiceColumns.ts
function useDharmaVoiceColumns({ rowOffset = 0 } = {}) {
	const { t } = useTranslation();
	return useMemo(() => [{
		accessor: "index",
		title: t("dharmaVoice.index"),
		sortable: false,
		toggleable: false,
		width: 72,
		render: (_voice, index) => rowOffset + index + 1
	}, {
		accessor: "title",
		title: t("dharmaVoice.title"),
		sortable: true,
		toggleable: false,
		render: (voice) => voice.title
	}], [t, rowOffset]);
}
// resources/js/features/admin/dharma-voice/components/DharmaVoiceTable.tsx
function DharmaVoiceTable({ voices, categories, mediaTypes, statuses, filters, locale, search, categoryId, type, status, fetching, hasActiveFilters, onSearchChange, onSearch, onCategoryChange, onTypeChange, onStatusChange, onClearFilters, onSortChange, onPageChange, onRecordsPerPageChange, onEdit, onDelete }) {
	const { t } = useTranslation();
	const columns = useDharmaVoiceColumns({ rowOffset: (voices.current_page - 1) * voices.per_page });
	const additionalColumns = useDharmaVoiceAdditionalColumns({
		onEdit,
		onDelete
	});
	const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);
	const sortStatus = {
		columnAccessor: QUERY_TO_SORT_ACCESSOR[filters.sortBy] ?? "updated_at",
		direction: filters.sortDir
	};
	return /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: voices.data,
		idAccessor: "id",
		storeColumnsKey: "admin-dharma-voice-columns-v1",
		minWidth: 780,
		fetching,
		emptyTitle: t("dharmaVoice.noRecordsFound"),
		emptyDescription: t("dharmaVoice.emptyDescription"),
		search: {
			value: search,
			label: t("dharmaVoice.search"),
			placeholder: t("dharmaVoice.placeholderSearch"),
			buttonLabel: t("actions.search"),
			onChange: onSearchChange,
			onSearch
		},
		filters: /* @__PURE__ */ jsxs(Fragment, { children: [
			/* @__PURE__ */ jsx(SelectField, {
				label: t("dharmaVoice.category"),
				placeholder: t("dharmaVoice.allCategories"),
				data: categories.map((category) => ({
					value: String(category.id),
					label: category.dharma_category_name
				})),
				value: categoryId || null,
				clearable: true,
				onChange: (value) => onCategoryChange(value ?? "")
			}),
			/* @__PURE__ */ jsx(SelectField, {
				label: t("dharmaVoice.type"),
				placeholder: t("dharmaVoice.allTypes"),
				data: mediaTypes,
				value: type || null,
				clearable: true,
				onChange: (value) => onTypeChange(value ?? "")
			}),
			/* @__PURE__ */ jsx(SelectField, {
				label: t("dharmaVoice.status"),
				placeholder: t("dharmaVoice.allStatuses"),
				data: statuses,
				value: status || null,
				clearable: true,
				onChange: (value) => onStatusChange(value ?? "")
			})
		] }),
		hasActiveFilters,
		clearFiltersLabel: t("actions.resetFilters"),
		onClearFilters,
		columnVisibility: {
			label: t("actions.columnVisibility"),
			resetLabel: t("actions.resetColumns"),
			columns: additionalColumns
		},
		sortStatus,
		onSortStatusChange: (statusValue) => {
			const sortBy = statusValue.sortKey ?? statusValue.columnAccessor;
			if (typeof sortBy === "string") onSortChange(sortBy, statusValue.direction);
		},
		pagination: {
			page: voices.current_page,
			onPageChange,
			totalRecords: voices.total,
			recordsPerPage: voices.per_page,
			onRecordsPerPageChange,
			recordsPerPageOptions: [...PER_PAGE_OPTIONS],
			recordsPerPageLabel: t("dharmaVoice.perPage"),
			paginationText: ({ from, to, totalRecords }) => `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)} ${t("dharmaVoice.countLabel")}`
		}
	});
}
export { DharmaVoiceForm as i, useDharmaVoice as n, DharmaVoiceStats as r, DharmaVoiceTable as t };

//# sourceMappingURL=components-BBpNyOFe.js.map