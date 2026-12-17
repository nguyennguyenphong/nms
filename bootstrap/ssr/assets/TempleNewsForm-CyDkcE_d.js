import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
import { t as DateField } from "./DateField-g4jhSUNR.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { a as SectionCard, o as SelectField } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { IconX } from "@tabler/icons-react";
import { useEffect, useMemo, useRef } from "react";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { t as SeoFields } from "./SeoFields-DpG2YAXR.js";
import { useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/temple-news/components/TempleNewsForm/components/NewsConfigurationSection.tsx
var FLAG_FIELDS = [
	{
		key: "is_public",
		labelKey: "input.labels.isPublic"
	},
	{
		key: "is_featured",
		labelKey: "input.labels.isFeatured"
	},
	{
		key: "is_breaking",
		labelKey: "input.labels.isBreaking"
	},
	{
		key: "is_repeated",
		labelKey: "input.labels.isRepeatedMonthly"
	},
	{
		key: "allow_comment",
		labelKey: "input.labels.allowComment"
	},
	{
		key: "allow_share",
		labelKey: "input.labels.allowShare"
	},
	{
		key: "allow_download",
		labelKey: "input.labels.allowDownload"
	},
	{
		key: "allow_print",
		labelKey: "input.labels.allowPrint"
	}
];
function NewsConfigurationSection({ value, errors, newsStatuses, newsPriorities, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.configurationTempleNews"),
		description: t("cards.configurationTempleNewsDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						label: t("input.labels.newsStatus"),
						required: true,
						placeholder: t("input.placeholders.newsStatus"),
						data: newsStatuses,
						value: value.status || null,
						error: errors.status,
						onChange: (nextValue) => onChange("status", nextValue ?? ""),
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						label: t("input.labels.priorityLevel"),
						required: true,
						placeholder: t("input.placeholders.priorityLevel"),
						data: newsPriorities,
						value: value.priority_level || null,
						error: errors.priority_level,
						onChange: (nextValue) => onChange("priority_level", nextValue ?? "1")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "datetime",
						label: t("input.labels.publishedAt"),
						placeholder: t("input.placeholders.publishedAt"),
						dateTimePickerProps: { minDate: /* @__PURE__ */ new Date() },
						value: value.published_at,
						error: errors.published_at,
						onChange: (nextValue) => onChange("published_at", nextValue ?? "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.sortOrder"),
						placeholder: t("input.placeholders.sortOrder"),
						min: 1,
						max: 9998,
						value: value.sort_order,
						error: errors.sort_order,
						onChange: (nextValue) => onChange("sort_order", nextValue === "" ? "" : String(nextValue))
					})
				}),
				FLAG_FIELDS.map(({ key, labelKey }) => /* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t(labelKey),
						checked: value[key],
						onChange: (event) => onChange(key, event.currentTarget.checked)
					})
				}, key))
			] })
		})
	});
}
// resources/js/features/admin/temple-news/components/TempleNewsForm/components/NewsInformationSection.tsx
function NewsInformationSection({ value, errors, categories, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.newsInformation"),
		description: t("cards.newsInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						autoFocus: true,
						label: t("input.labels.templeNewsCategoryName"),
						placeholder: t("input.placeholders.templeNewsCategoryName"),
						data: categories.map((category) => ({
							value: String(category.id),
							label: category.news_category_name,
							disabled: !category.is_active
						})),
						value: value.category_id || null,
						error: errors.category_id,
						onChange: (nextValue) => onChange("category_id", nextValue ?? ""),
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.templeNewsTitle"),
						placeholder: t("input.placeholders.templeNewsTitle"),
						required: true,
						maxLength: 500,
						value: value.title,
						error: errors.title,
						onChange: (event) => onChange("title", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.slug"),
						placeholder: t("input.placeholders.slug"),
						description: t("input.helptexts.slug"),
						maxLength: 255,
						value: value.slug,
						error: errors.slug,
						onChange: (event) => onChange("slug", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.videoUrl"),
						placeholder: t("input.placeholders.videoUrl"),
						maxLength: 500,
						value: value.video_url,
						error: errors.video_url,
						onChange: (event) => onChange("video_url", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.description"),
						required: true,
						placeholder: t("input.placeholders.description"),
						maxLength: 2e3,
						value: value.summary,
						error: errors.summary,
						onChange: (event) => onChange("summary", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("input.labels.content"),
						placeholder: t("input.placeholders.content"),
						value: value.content,
						onChange: (nextValue) => onChange("content", nextValue),
						error: errors.content,
						toolbar: "full",
						minHeight: 450,
						required: true,
						uploadContext: "temple-news"
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-news/components/TempleNewsForm/components/NewsMediaSection.tsx
function resolveExistingUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function MediaFieldWithPreview({ field, removeField, mediaValue, label, description, error, onChange }) {
	const { t } = useTranslation();
	const objectUrl = useMemo(() => mediaValue instanceof File ? URL.createObjectURL(mediaValue) : null, [mediaValue]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	const previewUrl = mediaValue instanceof File ? objectUrl : typeof mediaValue === "string" && mediaValue.trim() !== "" ? resolveExistingUrl(mediaValue) : null;
	const handleClear = () => {
		onChange(field, null);
		if (typeof mediaValue === "string") onChange(removeField, true);
	};
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		children: [/* @__PURE__ */ jsx(AppDropzone, {
			value: mediaValue instanceof File ? [mediaValue] : [],
			onChange: (files) => {
				const nextFile = files[0] ?? null;
				onChange(field, nextFile);
				if (nextFile) onChange(removeField, false);
			},
			accept: APP_DROPZONE_PRESETS.image.accept,
			maxSize: 5242880,
			maxFiles: 1,
			maxTotalSize: 5242880,
			multiple: false,
			label,
			description,
			error,
			showFileList: false
		}), previewUrl && /* @__PURE__ */ jsxs(Box, {
			className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
			children: [/* @__PURE__ */ jsx(Image, {
				src: previewUrl,
				alt: label,
				radius: "md",
				h: 180,
				w: "100%",
				fit: "cover"
			}), /* @__PURE__ */ jsxs(Group, {
				justify: "space-between",
				align: "center",
				mt: "xs",
				px: 4,
				children: [/* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					truncate: true,
					className: "max-w-[85%]",
					children: mediaValue instanceof File ? mediaValue.name : mediaValue
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(ActionIcon, {
						variant: "light",
						color: "red",
						size: "sm",
						radius: "xl",
						"aria-label": `${t("actions.delete")} ${label}`,
						onClick: handleClear,
						children: /* @__PURE__ */ jsx(IconX, { size: 14 })
					})
				})]
			})]
		})]
	});
}
function NewsMediaSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.newsMedia"),
		description: t("cards.newsMediaDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(MediaFieldWithPreview, {
					field: "thumbnail",
					removeField: "remove_thumbnail",
					mediaValue: value.thumbnail,
					label: t("input.labels.thumbnail"),
					description: t("input.helptexts.thumbnailNews"),
					error: errors?.thumbnail,
					onChange
				})
			}), /* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(MediaFieldWithPreview, {
					field: "banner",
					removeField: "remove_banner",
					mediaValue: value.banner,
					label: t("input.labels.banner"),
					description: t("input.helptexts.bannerNews"),
					error: errors?.banner,
					onChange
				})
			})] })
		})
	});
}
// resources/js/features/admin/temple-news/components/TempleNewsForm/components/NewsSeoSection.tsx
function NewsSeoSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.seoTitle"),
		description: t("cards.seoDescription"),
		children: /* @__PURE__ */ jsx(SeoFields, {
			value,
			onChange,
			errors
		})
	});
}
// resources/js/features/admin/temple-news/components/TempleNewsForm/utils/getTempleNewsFormData.ts
function getTempleNewsFormData(item) {
	const setting = item?.content_setting;
	const rawKeywords = setting?.meta_keywords ?? "";
	const parsedKeywords = typeof rawKeywords === "string" && rawKeywords.trim() !== "" ? rawKeywords.split(",").map((item) => item.trim()).filter(Boolean) : [];
	return {
		category_id: item?.category_id ? String(item.category_id) : "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		summary: item?.summary ?? "",
		content: item?.content ?? "",
		video_url: item?.video_url ?? "",
		priority_level: item ? String(item.priority_level) : "1",
		status: item?.status ?? "published",
		published_at: item?.published_at_raw ?? "",
		sort_order: setting?.sort_order ? String(setting.sort_order) : "",
		is_public: setting?.is_public ?? true,
		is_featured: setting?.is_featured ?? false,
		is_breaking: setting?.is_breaking ?? false,
		is_repeated: setting?.is_repeated ?? false,
		allow_comment: setting?.allow_comment ?? true,
		allow_share: setting?.allow_share ?? true,
		allow_download: setting?.allow_download ?? false,
		allow_print: setting?.allow_print ?? false,
		thumbnail: item?.thumbnail ?? null,
		banner: item?.banner ?? null,
		remove_thumbnail: false,
		remove_banner: false,
		meta_title: setting?.meta_title ?? "",
		meta_slug: setting?.meta_slug ?? "",
		meta_description: setting?.meta_description ?? "",
		meta_keywords: parsedKeywords,
		canonical_url: setting?.canonical_url ?? "",
		version: item?.version
	};
}
function serializeTempleNewsFormData(data, isUpdate) {
	return {
		category_id: data.category_id ? Number(data.category_id) : null,
		title: data.title.trim(),
		slug: data.slug.trim() !== "" ? data.slug.trim() : null,
		summary: data.summary.trim(),
		content: data.content,
		video_url: data.video_url.trim() !== "" ? data.video_url.trim() : null,
		priority_level: Number(data.priority_level || "1"),
		status: data.status,
		published_at: data.published_at.trim() !== "" ? data.published_at.trim() : null,
		thumbnail: data.thumbnail,
		banner: data.banner,
		remove_thumbnail: data.remove_thumbnail,
		remove_banner: data.remove_banner,
		content_setting: {
			sort_order: data.sort_order.trim() !== "" ? Number(data.sort_order) : null,
			is_public: data.is_public,
			is_featured: data.is_featured,
			is_breaking: data.is_breaking,
			is_repeated: data.is_repeated,
			allow_comment: data.allow_comment,
			allow_share: data.allow_share,
			allow_download: data.allow_download,
			allow_print: data.allow_print,
			meta_title: data.meta_title.trim() !== "" ? data.meta_title.trim() : null,
			meta_slug: data.meta_slug.trim() !== "" ? data.meta_slug.trim() : null,
			meta_description: data.meta_description.trim() !== "" ? data.meta_description.trim() : null,
			meta_keywords: data.meta_keywords,
			canonical_url: data.canonical_url.trim() !== "" ? data.canonical_url.trim() : null
		},
		...isUpdate && data.version !== void 0 ? {
			version: data.version,
			_method: "put"
		} : {}
	};
}
// resources/js/features/admin/temple-news/components/TempleNewsForm/hooks/useTempleNewsForm.ts
function useTempleNewsForm({ item, actionUrl }) {
	const form = useForm(getTempleNewsFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeTempleNewsFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getTempleNewsFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		form.post(actionUrl, {
			preserveScroll: true,
			forceFormData: true
		});
	}
	return {
		form,
		submit
	};
}
// resources/js/features/admin/temple-news/components/TempleNewsForm/TempleNewsForm.tsx
function TempleNewsForm({ item, categories, newsStatuses, newsPriorities, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useTempleNewsForm({
		item,
		actionUrl
	});
	const rawErrors = form.errors;
	const seoErrors = {
		meta_title: form.errors.meta_title ?? rawErrors["content_setting.meta_title"],
		meta_slug: form.errors.meta_slug ?? rawErrors["content_setting.meta_slug"],
		meta_description: form.errors.meta_description ?? rawErrors["content_setting.meta_description"],
		meta_keywords: form.errors.meta_keywords ?? rawErrors["content_setting.meta_keywords"],
		canonical_url: form.errors.canonical_url ?? rawErrors["content_setting.canonical_url"]
	};
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(NewsInformationSection, {
					value: form.data,
					errors: form.errors,
					categories,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(NewsConfigurationSection, {
					value: form.data,
					errors: form.errors,
					newsStatuses,
					newsPriorities,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(NewsMediaSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(NewsSeoSection, {
					value: {
						meta_title: form.data.meta_title,
						meta_slug: form.data.meta_slug,
						meta_description: form.data.meta_description,
						meta_keywords: form.data.meta_keywords,
						canonical_url: form.data.canonical_url
					},
					onChange: (value) => {
						form.setData((current) => ({
							...current,
							...value
						}));
					},
					errors: seoErrors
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
export { TempleNewsForm as t };

//# sourceMappingURL=TempleNewsForm-CyDkcE_d.js.map