import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { a as SectionCard, o as SelectField } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import "./DateField-TlxVeqrN.js";
import { t as DateField } from "./DateField-B8tJzMPV.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { IconX } from "@tabler/icons-react";
import { useEffect, useMemo, useRef } from "react";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/retreat/components/RetreatForm/components/RetreatInformationSection.tsx
function RetreatInformationSection({ value, errors, categories, retreatStatuses, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.retreatInformation"),
		description: t("cards.retreatInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 8
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						autoFocus: true,
						label: t("input.labels.retreatCategory"),
						placeholder: t("input.placeholders.retreatCategory"),
						data: categories.map((category) => ({
							value: String(category.id),
							label: category.retreat_category_name,
							disabled: !category.is_active
						})),
						value: value.retreat_category_id || null,
						error: errors.retreat_category_id,
						onChange: (nextValue) => onChange("retreat_category_id", nextValue ?? ""),
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						required: true,
						label: t("input.labels.retreatStatus"),
						placeholder: t("input.placeholders.retreatStatus"),
						data: retreatStatuses,
						value: value.status || null,
						error: errors.status,
						onChange: (nextValue) => onChange("status", nextValue ?? "draft")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						required: true,
						label: t("input.labels.retreatName"),
						placeholder: t("input.placeholders.retreatName"),
						minLength: 3,
						maxLength: 255,
						value: value.retreat_name,
						error: errors.retreat_name,
						onChange: (event) => onChange("retreat_name", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.slug"),
						placeholder: t("input.placeholders.slug"),
						maxLength: 255,
						value: value.slug,
						error: errors.slug,
						description: t("input.helptexts.slug"),
						onChange: (event) => onChange("slug", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.description"),
						placeholder: t("input.placeholders.description"),
						value: value.description,
						error: errors.description,
						onChange: (event) => onChange("description", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						required: true,
						label: t("input.labels.content"),
						value: value.content,
						error: errors.content,
						onChange: (html) => onChange("content", html),
						placeholder: t("input.placeholders.content"),
						toolbar: "full",
						minHeight: 450,
						uploadContext: "temple-retreats"
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/retreat/components/RetreatForm/components/RetreatScheduleSection.tsx
function RetreatScheduleSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.retreatSchedule"),
		description: t("cards.retreatScheduleDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "datetime",
						required: true,
						label: t("input.labels.startDate"),
						placeholder: t("input.placeholders.startDate"),
						value: value.start_time || null,
						error: errors?.start_time,
						onChange: (nextValue) => onChange("start_time", nextValue ?? ""),
						dateTimePickerProps: {
							valueFormat: "DD-MM-YYYY HH:mm:ss",
							timePickerProps: {
								format: "24h",
								withSeconds: true
							},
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
						mode: "datetime",
						required: true,
						label: t("input.labels.endDate"),
						placeholder: t("input.placeholders.endDate"),
						value: value.end_time || null,
						error: errors?.end_time,
						onChange: (nextValue) => onChange("end_time", nextValue ?? ""),
						dateTimePickerProps: {
							valueFormat: "DD-MM-YYYY HH:mm:ss",
							timePickerProps: {
								format: "24h",
								withSeconds: true
							},
							clearable: true
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						required: true,
						label: t("input.labels.feeAmount"),
						placeholder: t("input.placeholders.feeAmount"),
						min: 0,
						value: value.fee_amount,
						error: errors?.fee_amount,
						onChange: (nextValue) => onChange("fee_amount", nextValue === "" ? 0 : nextValue)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.maxParticipants"),
						placeholder: t("input.placeholders.maxParticipants"),
						min: 0,
						value: value.max_participants ?? "",
						error: errors?.max_participants,
						onChange: (nextValue) => onChange("max_participants", nextValue === "" ? null : Number(nextValue))
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/retreat/components/RetreatForm/components/RetreatMediaSection.tsx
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
	const previewUrl = objectUrl ?? (typeof mediaValue === "string" && mediaValue.trim() !== "" ? resolveExistingUrl(mediaValue) : null);
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "xs",
		children: [/* @__PURE__ */ jsx(AppDropzone, {
			label,
			description,
			...APP_DROPZONE_PRESETS.image,
			multiple: false,
			maxFiles: 1,
			showFileList: false,
			value: mediaValue instanceof File ? [mediaValue] : [],
			error,
			onChange: (nextValue) => {
				const nextFile = Array.isArray(nextValue) ? nextValue[0] ?? null : nextValue;
				onChange(field, nextFile);
				onChange(removeField, nextFile === null);
			}
		}), previewUrl && /* @__PURE__ */ jsxs(Box, {
			pos: "relative",
			p: "xs",
			style: {
				border: "1px solid var(--mantine-color-default-border)",
				borderRadius: "var(--mantine-radius-md)",
				backgroundColor: "var(--mantine-color-body)"
			},
			children: [/* @__PURE__ */ jsxs(Group, {
				justify: "space-between",
				mb: 6,
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					truncate: true,
					children: mediaValue instanceof File ? mediaValue.name : mediaValue
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					position: "top",
					children: /* @__PURE__ */ jsx(ActionIcon, {
						variant: "light",
						color: "red",
						size: "sm",
						"aria-label": t("actions.delete"),
						onClick: () => {
							onChange(field, null);
							onChange(removeField, true);
						},
						children: /* @__PURE__ */ jsx(IconX, { size: 14 })
					})
				})]
			}), /* @__PURE__ */ jsx(Image, {
				src: previewUrl,
				alt: label,
				radius: "sm",
				mah: 200,
				fit: "contain"
			})]
		})]
	});
}
function RetreatMediaSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.retreatMedia"),
		description: t("cards.retreatMediaDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(MediaFieldWithPreview, {
						field: "thumbnail",
						removeField: "remove_thumbnail",
						mediaValue: value.thumbnail,
						label: t("input.labels.thumbnail"),
						description: t("input.helptexts.thumbnailEvent"),
						error: errors?.thumbnail,
						onChange
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(MediaFieldWithPreview, {
						field: "banner",
						removeField: "remove_banner",
						mediaValue: value.banner,
						label: t("input.labels.banner"),
						description: t("input.helptexts.bannerEvent"),
						error: errors?.banner,
						onChange
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(MediaFieldWithPreview, {
						field: "avatar",
						removeField: "remove_avatar",
						mediaValue: value.avatar,
						label: t("input.labels.avatar"),
						description: t("input.helptexts.thumbnailEvent"),
						error: errors?.avatar,
						onChange
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/retreat/components/RetreatForm/utils/getRetreatFormData.ts
function getRetreatFormData(item) {
	return {
		retreat_category_id: item ? String(item.retreat_category_id) : "",
		retreat_name: item?.retreat_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		content: item?.content ?? "",
		start_time: item?.start_time ?? "",
		end_time: item?.end_time ?? "",
		max_participants: item?.max_participants ?? "",
		current_participants: item?.current_participants ?? 0,
		fee_amount: item?.fee_amount ?? 0,
		status: item?.status ?? "draft",
		thumbnail: item?.thumbnail ?? null,
		banner: item?.banner ?? null,
		avatar: item?.avatar ?? null,
		remove_thumbnail: false,
		remove_banner: false,
		remove_avatar: false,
		version: item?.version ?? 1
	};
}
// resources/js/features/admin/retreat/components/RetreatForm/hooks/useRetreatForm.ts
function useRetreatForm({ item, actionUrl }) {
	const form = useForm(getRetreatFormData(item));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getRetreatFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.id,
		item?.version,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		if (item) {
			form.put(actionUrl, { preserveScroll: true });
			return;
		}
		form.post(actionUrl, { preserveScroll: true });
	}
	return {
		form,
		submit
	};
}
// resources/js/features/admin/retreat/components/RetreatForm/RetreatForm.tsx
function RetreatForm({ item, categories, retreatStatuses, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useRetreatForm({
		item,
		actionUrl
	});
	const handleFieldChange = (field, nextValue) => {
		form.setData((current) => ({
			...current,
			[field]: nextValue
		}));
		if (form.errors[field]) form.clearErrors(field);
	};
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(RetreatInformationSection, {
					value: form.data,
					errors: form.errors,
					categories,
					retreatStatuses,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(RetreatScheduleSection, {
					value: form.data,
					errors: form.errors,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(RetreatMediaSection, {
					value: form.data,
					errors: form.errors,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: indexUrl,
						label: t("actions.backToList")
					},
					save: {
						label: item ? t("actions.update") : t("actions.create"),
						loading: form.processing,
						disabled: form.processing
					},
					delete: item && deleteUrl ? {
						show: true,
						href: deleteUrl,
						label: t("actions.delete")
					} : void 0,
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		})
	});
}
export { RetreatForm as t };

//# sourceMappingURL=RetreatForm-yXwuP1D9.js.map