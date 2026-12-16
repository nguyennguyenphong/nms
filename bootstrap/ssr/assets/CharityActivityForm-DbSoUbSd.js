import { ActionIcon, Box, Grid, Group, Image, Stack, TagsInput, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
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
import { t as DateField } from "./DateField-B8tJzMPV.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SeoFields } from "./SeoFields-DpG2YAXR.js";
import { useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/charity-activity/components/CharityActivityForm/components/ActivityConfigurationSection.tsx
function ActivityConfigurationSection({ value, errors, activityStatuses, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("charityActivity.sectionConfigurationTitle"),
		description: t("charityActivity.sectionConfigurationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SelectField, {
						label: t("charityActivity.status"),
						placeholder: t("charityActivity.statusPlaceholder"),
						data: activityStatuses,
						value: value.status || null,
						onChange: (val) => onChange("status", val ?? ""),
						error: errors.status,
						clearable: true,
						required: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isPublic"),
						checked: value.is_public,
						onChange: (e) => onChange("is_public", e.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isFeatured"),
						checked: value.is_featured,
						onChange: (e) => onChange("is_featured", e.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isBreaking"),
						checked: value.is_breaking,
						onChange: (e) => onChange("is_breaking", e.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isRepeatedMonthly"),
						checked: value.is_repeated,
						onChange: (e) => onChange("is_repeated", e.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowComment"),
						checked: value.allow_comment,
						onChange: (e) => onChange("allow_comment", e.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowShare"),
						checked: value.allow_share,
						onChange: (e) => onChange("allow_share", e.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowDownload"),
						checked: value.allow_download,
						onChange: (e) => onChange("allow_download", e.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowPrint"),
						checked: value.allow_print,
						onChange: (e) => onChange("allow_print", e.currentTarget.checked)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/charity-activity/components/CharityActivityForm/components/ActivityInformationSection.tsx
function ActivityInformationSection({ value, errors, funds, activityTypes, availableTags = [], onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("charityActivity.sectionInformationTitle"),
		description: t("charityActivity.sectionInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						label: t("charityActivity.fund"),
						placeholder: t("charityActivity.fundPlaceholder"),
						data: funds,
						value: value.fund_id || null,
						onChange: (val) => onChange("fund_id", val ?? ""),
						error: errors.fund_id,
						clearable: true,
						searchable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("charityActivity.title"),
						placeholder: t("charityActivity.titlePlaceholder"),
						value: value.title,
						onChange: (e) => onChange("title", e.target.value),
						error: errors.title,
						required: true,
						autoFocus: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.slug"),
						placeholder: t("input.placeholders.slug"),
						description: t("input.helptexts.slug"),
						value: value.slug,
						onChange: (e) => onChange("slug", e.currentTarget.value),
						error: errors.slug
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						label: t("charityActivity.type"),
						placeholder: t("charityActivity.typePlaceholder"),
						data: activityTypes,
						value: value.type || null,
						onChange: (val) => onChange("type", val ?? ""),
						error: errors.type,
						searchable: true,
						clearable: true,
						required: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TagsInput, {
						label: t("charityActivity.tags"),
						placeholder: t("charityActivity.tagsPlaceholder"),
						description: t("charityActivity.tagsHelpText"),
						data: availableTags.map((tag) => tag.name),
						value: value.tags,
						onChange: (tags) => onChange("tags", tags),
						error: errors.tags,
						splitChars: [","],
						required: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.description"),
						placeholder: t("input.placeholders.description"),
						value: value.description,
						onChange: (e) => onChange("description", e.currentTarget.value),
						error: errors.description,
						maxLength: 2e3
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("input.labels.content"),
						placeholder: t("input.placeholders.content"),
						value: value.content,
						onChange: (content) => onChange("content", content),
						error: errors.content,
						toolbar: "full",
						minHeight: 450,
						uploadContext: "charity-activities",
						required: true
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/charity-activity/components/CharityActivityForm/components/ActivityMediaSection.tsx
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
function ActivityMediaSection({ value, errors = {}, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("charityActivity.sectionMediaTitle"),
		description: t("charityActivity.sectionMediaDescription"),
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
					description: t("charityActivity.thumbnailHelpText"),
					error: errors.thumbnail,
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
					description: t("charityActivity.bannerHelpText"),
					error: errors.banner,
					onChange
				})
			})] })
		})
	});
}
// resources/js/features/admin/charity-activity/components/CharityActivityForm/components/ActivityScheduleSection.tsx
function ActivityScheduleSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("charityActivity.sectionScheduleTitle"),
		description: t("charityActivity.sectionScheduleDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "date",
						label: t("input.labels.startDate"),
						placeholder: t("input.placeholders.startDate"),
						value: value.start_date || null,
						onChange: (nextValue) => {
							const nextStart = nextValue ?? "";
							onChange("start_date", nextStart);
							if (nextStart && value.end_date && value.end_date < nextStart) onChange("end_date", "");
						},
						error: errors.start_date,
						clearable: true,
						datePickerProps: {
							valueFormat: "DD-MM-YYYY",
							clearable: true
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "date",
						label: t("input.labels.endDate"),
						placeholder: t("input.placeholders.endDate"),
						value: value.end_date || null,
						onChange: (nextValue) => onChange("end_date", nextValue ?? ""),
						error: errors.end_date,
						clearable: true,
						datePickerProps: {
							valueFormat: "DD-MM-YYYY",
							clearable: true,
							minDate: value.start_date ? new Date(value.start_date) : void 0
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("charityActivity.address"),
						placeholder: t("charityActivity.addressPlaceholder"),
						value: value.address,
						onChange: (e) => onChange("address", e.currentTarget.value),
						error: errors.address,
						maxLength: 255
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("charityActivity.targetAmount"),
						placeholder: t("charityActivity.targetAmountPlaceholder"),
						value: value.target_amount,
						onChange: (val) => onChange("target_amount", val ?? ""),
						error: errors.target_amount,
						min: 0,
						thousandSeparator: ","
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/charity-activity/components/CharityActivityForm/components/ActivitySeoSection.tsx
function ActivitySeoSection({ value, onChange, errors }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("charityActivity.sectionSeoTitle"),
		description: t("charityActivity.sectionSeoDescription"),
		children: /* @__PURE__ */ jsx(SeoFields, {
			value,
			onChange,
			errors
		})
	});
}
// resources/js/features/admin/charity-activity/components/CharityActivityForm/utils/getCharityActivityFormData.ts
function getCharityActivityFormData(item) {
	const rawKeywords = item?.meta_keywords;
	const metaKeywords = Array.isArray(rawKeywords) ? rawKeywords : typeof rawKeywords === "string" && rawKeywords.trim() !== "" ? rawKeywords.split(",").map((k) => k.trim()).filter(Boolean) : [];
	return {
		fund_id: item?.fund_id ? String(item.fund_id) : "",
		type: item?.type ?? "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		content: item?.content ?? "",
		address: item?.address ?? "",
		start_date: item?.start_date ?? "",
		end_date: item?.end_date ?? "",
		target_amount: item?.target_amount ?? "",
		status: item?.status ?? "planned",
		is_public: item?.is_public ?? true,
		is_featured: item?.is_featured ?? false,
		is_breaking: item?.is_breaking ?? false,
		is_repeated: item?.is_repeated ?? false,
		allow_comment: item?.allow_comment ?? true,
		allow_share: item?.allow_share ?? true,
		allow_download: item?.allow_download ?? false,
		allow_print: item?.allow_print ?? false,
		thumbnail: item?.thumbnail ?? null,
		banner: item?.banner ?? null,
		remove_thumbnail: false,
		remove_banner: false,
		meta_title: item?.meta_title ?? "",
		meta_slug: item?.meta_slug ?? "",
		meta_description: item?.meta_description ?? "",
		meta_keywords: metaKeywords,
		canonical_url: item?.canonical_url ?? "",
		tags: item?.tag_names ?? item?.tags?.map((tag) => tag.name) ?? [],
		version: item?.version
	};
}
// resources/js/features/admin/charity-activity/components/CharityActivityForm/hooks/useCharityActivityForm.ts
function serializePayload(data, isUpdate) {
	return {
		fund_id: data.fund_id ? Number(data.fund_id) : null,
		type: data.type,
		title: data.title,
		slug: data.slug || null,
		description: data.description || null,
		content: data.content,
		address: data.address || null,
		start_date: data.start_date || null,
		end_date: data.end_date || null,
		target_amount: data.target_amount !== "" && data.target_amount !== null ? Number(data.target_amount) : null,
		status: data.status,
		tags: data.tags,
		thumbnail: data.thumbnail,
		banner: data.banner,
		remove_thumbnail: data.remove_thumbnail,
		remove_banner: data.remove_banner,
		content_setting: {
			is_public: data.is_public,
			is_featured: data.is_featured,
			is_breaking: data.is_breaking,
			is_repeated: data.is_repeated,
			allow_comment: data.allow_comment,
			allow_share: data.allow_share,
			allow_download: data.allow_download,
			allow_print: data.allow_print,
			meta_title: data.meta_title || null,
			meta_slug: data.meta_slug || null,
			meta_description: data.meta_description || null,
			meta_keywords: data.meta_keywords.join(", "),
			canonical_url: data.canonical_url || null
		},
		...isUpdate ? {
			version: data.version ?? 1,
			_method: "put"
		} : {}
	};
}
function useCharityActivityForm({ item, actionUrl }) {
	const form = useForm(getCharityActivityFormData(item));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getCharityActivityFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		form.transform((data) => serializePayload(data, Boolean(item)));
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
// resources/js/features/admin/charity-activity/components/CharityActivityForm/CharityActivityForm.tsx
function CharityActivityForm({ item, funds, activityTypes, activityStatuses, availableTags, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useCharityActivityForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(ActivityInformationSection, {
					value: form.data,
					errors: form.errors,
					funds,
					activityTypes,
					availableTags,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(ActivityScheduleSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(ActivityConfigurationSection, {
					value: form.data,
					errors: form.errors,
					activityStatuses,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(ActivityMediaSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(ActivitySeoSection, {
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
					errors: {
						...form.errors,
						meta_title: form.errors.meta_title ?? form.errors["content_setting.meta_title"],
						meta_slug: form.errors.meta_slug ?? form.errors["content_setting.meta_slug"],
						meta_description: form.errors.meta_description ?? form.errors["content_setting.meta_description"],
						meta_keywords: form.errors.meta_keywords ?? form.errors["content_setting.meta_keywords"],
						canonical_url: form.errors.canonical_url ?? form.errors["content_setting.canonical_url"]
					}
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
export { CharityActivityForm as t };

//# sourceMappingURL=CharityActivityForm-DbSoUbSd.js.map