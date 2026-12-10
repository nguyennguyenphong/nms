import { ActionIcon, Box, Grid, Group, Image, Input, Popover, Progress, Stack, TagsInput, Text, TextInput } from "@mantine/core";
import { t as AppActions } from "./AppActions-DlYTWFki.js";
import { a as AppText, n as SelectField, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
import { i as AppCombobox, n as APP_DROPZONE_PRESETS, r as TinyMCEEditor, t as AppDropzone } from "./AppDropzone-B3bPLxml.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import { useForm, usePage } from "@inertiajs/react";
import { DatePickerInput, DateTimePicker, QuarterPickerInput, TimePicker, WeekPickerInput, YearPickerInput } from "@mantine/dates";
import { n as getDateLocaleConfig } from "../ssr.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
import { IconX } from "@tabler/icons-react";
import { i as AppTooltip } from "./PageHeader-BxuSy-wg.js";
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventInformationSection.tsx
function EventInformationSection({ value, errors, categories, eventTypes, availableTags = [], onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.eventInformation"),
		description: t("cards.eventInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						autoFocus: true,
						label: t("input.labels.eventCategory"),
						placeholder: t("input.placeholders.eventCategory"),
						data: categories.map((category) => ({
							value: String(category.id),
							label: category.event_category_name,
							disabled: !category.is_active
						})),
						value: value.event_category_id || null,
						error: errors.event_category_id,
						onChange: (nextValue) => onChange("event_category_id", nextValue ?? ""),
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.eventName"),
						placeholder: t("input.placeholders.eventName"),
						required: true,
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
						value: value.slug,
						error: errors.slug,
						onChange: (event) => onChange("slug", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						label: t("input.labels.eventType"),
						placeholder: t("input.placeholders.eventType"),
						data: eventTypes,
						value: value.event_type || null,
						error: errors.event_type,
						onChange: (nextValue) => onChange("event_type", nextValue ?? ""),
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TagsInput, {
						label: t("templeEvent.tags"),
						placeholder: t("templeEvent.tagsPlaceholder"),
						description: t("templeEvent.tagsHelpText"),
						data: availableTags.map((tag) => tag.name),
						value: value.tags,
						error: errors.tags,
						onChange: (nextTags) => onChange("tags", nextTags),
						splitChars: [","],
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.description"),
						required: true,
						placeholder: t("input.placeholders.description"),
						value: value.description,
						error: errors.description,
						maxLength: 2e3,
						onChange: (event) => onChange("description", event.currentTarget.value)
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
						uploadContext: "temple-events"
					})
				})
			] })
		})
	});
}
// resources/js/shared/ui/forms/DateField/DateField.tsx
function DateField(props) {
	const { mode, label, description, error, required, withAsterisk, disabled, readOnly, clearable, placeholder, locale, value, defaultValue, onChange, className, style, name } = props;
	const pageProps = usePage().props;
	const effectiveLocale = locale ?? pageProps.locale ?? "vi";
	const localeConfig = getDateLocaleConfig(effectiveLocale);
	const [prevDefaultValue, setPrevDefaultValue] = useState(defaultValue);
	const [internalValue, setInternalValue] = useState(defaultValue ?? null);
	const [timePickerOpened, setTimePickerOpened] = useState(false);
	if (value === void 0 && defaultValue !== prevDefaultValue) {
		setPrevDefaultValue(defaultValue);
		setInternalValue(defaultValue ?? null);
	}
	const currentValue = value !== void 0 ? value : internalValue;
	const handleChange = (nextValue) => {
		if (value === void 0) setInternalValue(nextValue);
		onChange?.(nextValue);
	};
	const commonProps = {
		label,
		description,
		error,
		required,
		withAsterisk,
		disabled,
		readOnly,
		clearable,
		placeholder,
		locale: localeConfig.dayjsLocale,
		className,
		style
	};
	switch (mode) {
		case "time": {
			if (props.mode !== "time") return null;
			const { timePickerProps } = props;
			return /* @__PURE__ */ jsx(Input.Wrapper, {
				label,
				description,
				error,
				required,
				withAsterisk,
				className,
				style,
				children: /* @__PURE__ */ jsxs(Popover, {
					opened: timePickerOpened,
					onChange: setTimePickerOpened,
					position: "bottom-start",
					shadow: "md",
					withinPortal: true,
					disabled: disabled || readOnly,
					children: [/* @__PURE__ */ jsx(Popover.Target, { children: /* @__PURE__ */ jsx(TextInput, {
						name,
						value: currentValue ?? "",
						placeholder: placeholder ?? localeConfig.timePlaceholder,
						disabled,
						readOnly: true,
						rightSection: /* @__PURE__ */ jsx(Input.ClearButton, {
							onClick: () => handleChange(null),
							style: { display: clearable && currentValue ? void 0 : "none" }
						}),
						onClick: () => setTimePickerOpened(true)
					}) }), /* @__PURE__ */ jsx(Popover.Dropdown, { children: /* @__PURE__ */ jsx(TimePicker, {
						...timePickerProps,
						value: currentValue ?? "",
						onChange: (nextValue) => {
							handleChange(nextValue);
						},
						withSeconds: timePickerProps?.withSeconds
					}) })]
				})
			});
		}
		case "datetime": {
			const { dateTimePickerProps } = props;
			return /* @__PURE__ */ jsx(DateTimePicker, {
				valueFormat: localeConfig.dateTimeFormat,
				...dateTimePickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "year": {
			const { yearPickerProps } = props;
			return /* @__PURE__ */ jsx(YearPickerInput, {
				...yearPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "week": {
			const { weekPickerProps } = props;
			return /* @__PURE__ */ jsx(WeekPickerInput, {
				...weekPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "quarter": {
			const { quarterPickerProps } = props;
			return /* @__PURE__ */ jsx(QuarterPickerInput, {
				...quarterPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		default: {
			const datePickerProps = props.mode === "date" || props.mode === void 0 ? props.datePickerProps : void 0;
			return /* @__PURE__ */ jsx(DatePickerInput, {
				valueFormat: localeConfig.dateFormat,
				...datePickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
	}
}
DateField.displayName = "DateField";
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventScheduleSection.tsx
function EventScheduleSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	const handleCoordinateChange = (field, nextValue, fallback) => {
		const parsedValue = Number(nextValue);
		onChange(field, Number.isFinite(parsedValue) ? parsedValue : fallback);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.eventSchedule"),
		description: t("cards.eventScheduleDescription"),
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
						label: t("input.labels.startDate"),
						placeholder: t("input.placeholders.startDate"),
						value: value.start_date,
						onChange: (nextValue) => onChange("start_date", nextValue ?? ""),
						error: errors.start_date,
						required: true,
						dateTimePickerProps: {
							valueFormat: "DD-MM-YYYY HH:mm",
							timePickerProps: { format: "24h" },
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
						label: t("input.labels.endDate"),
						placeholder: t("input.placeholders.endDate"),
						value: value.end_date,
						onChange: (nextValue) => onChange("end_date", nextValue ?? ""),
						error: errors.end_date,
						required: true,
						dateTimePickerProps: {
							valueFormat: "DD-MM-YYYY HH:mm",
							timePickerProps: { format: "24h" },
							clearable: true
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.location"),
						required: true,
						placeholder: t("input.placeholders.location"),
						value: value.location,
						error: errors.location,
						maxLength: 3e3,
						onChange: (event) => onChange("location", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.mapLatitude"),
						placeholder: t("input.placeholders.mapLatitude"),
						value: value.map_latitude,
						onChange: (nextValue) => handleCoordinateChange("map_latitude", nextValue, 9.015078095064544)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.mapLongitude"),
						placeholder: t("input.placeholders.mapLongitude"),
						value: value.map_longitude,
						onChange: (nextValue) => handleCoordinateChange("map_longitude", nextValue, 105.1891105688582)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventContactSection.tsx
function EventContactSection({ value, errors, required = false, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.contactTempleEvent"),
		description: t("cards.contactTempleEventDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.contactPerson"),
						placeholder: t("input.placeholders.contactPerson"),
						required,
						value: value.contact_person,
						error: errors.contact_person,
						onChange: (event) => onChange("contact_person", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.contactPhone"),
						placeholder: t("input.placeholders.contactPhone"),
						required,
						value: value.contact_phone,
						error: errors.contact_phone,
						onChange: (event) => onChange("contact_phone", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.contactEmail"),
						placeholder: t("input.placeholders.contactEmail"),
						required,
						value: value.contact_email,
						error: errors.contact_email,
						onChange: (event) => onChange("contact_email", event.currentTarget.value)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventConfigurationSection.tsx
function EventConfigurationSection({ value, errors, eventStatuses, onChange }) {
	const { t } = useTranslation();
	const handleMaxParticipantsChange = (nextValue) => {
		const parsed = typeof nextValue === "number" ? nextValue : Number(nextValue);
		onChange("max_participants", Number.isFinite(parsed) ? parsed : 0);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.configurationTempleEvent"),
		description: t("cards.configurationTempleEventDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						label: t("input.labels.eventStatus"),
						required: true,
						placeholder: t("input.placeholders.eventStatus"),
						data: eventStatuses,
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
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.maxParticipants"),
						placeholder: t("input.placeholders.maxParticipants"),
						min: 0,
						max: 1e5,
						value: value.max_participants,
						onChange: handleMaxParticipantsChange
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.requiresRegistration"),
						checked: value.requires_registration,
						onChange: (event) => onChange("requires_registration", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.requiresApproval"),
						checked: value.requires_approval,
						onChange: (event) => onChange("requires_approval", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isPublic"),
						checked: value.is_public,
						onChange: (event) => onChange("is_public", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isFeatured"),
						checked: value.is_featured,
						onChange: (event) => onChange("is_featured", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isBreaking"),
						checked: value.is_breaking,
						onChange: (event) => onChange("is_breaking", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isRepeatedMonthly"),
						checked: value.is_repeated,
						onChange: (event) => onChange("is_repeated", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowComment"),
						checked: value.allow_comment,
						onChange: (event) => onChange("allow_comment", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowShare"),
						checked: value.allow_share,
						onChange: (event) => onChange("allow_share", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowDownload"),
						checked: value.allow_download,
						onChange: (event) => onChange("allow_download", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowPrint"),
						checked: value.allow_print,
						onChange: (event) => onChange("allow_print", event.currentTarget.checked)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventMediaSection.tsx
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
function EventMediaSection({ value, errors = {}, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.eventMedia"),
		description: t("cards.eventMediaDescription"),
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
					description: t("input.helptexts.thumbnailEvent"),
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
					description: t("input.helptexts.bannerEvent"),
					error: errors.banner,
					onChange
				})
			})] })
		})
	});
}
// resources/js/shared/ui/forms/SeoFields/SeoFields.utils.ts
var SEO_LIMITS = {
	title: {
		min: 30,
		max: 60
	},
	description: {
		min: 120,
		max: 160
	}
};
function getSeoLengthStatus(value, min, max) {
	if (value.length < min) return "short";
	if (value.length > max) return "long";
	return "optimal";
}
// resources/js/shared/ui/forms/SeoFields/SeoFields.tsx
function SeoFields({ value, onChange, disabled = false, readOnly = false, errors = {}, showCharacterCount = true }) {
	const { t } = useTranslation();
	const updateField = useCallback((field, fieldValue) => {
		onChange({
			...value,
			[field]: fieldValue
		});
	}, [value, onChange]);
	const titleStatus = getSeoLengthStatus(value.meta_title, SEO_LIMITS.title.min, SEO_LIMITS.title.max);
	const descriptionStatus = getSeoLengthStatus(value.meta_description, SEO_LIMITS.description.min, SEO_LIMITS.description.max);
	const getStatusColor = (status) => {
		switch (status) {
			case "optimal": return "green";
			case "long": return "red";
			default: return "yellow";
		}
	};
	const getStatusLabel = (status) => {
		switch (status) {
			case "optimal": return t("validation.lengthOptimal");
			case "long": return t("validation.lengthTooLong");
			default: return t("validation.lengthTooShort");
		}
	};
	const titleProgress = Math.min(value.meta_title.length / SEO_LIMITS.title.max * 100, 100);
	const descriptionProgress = Math.min(value.meta_description.length / SEO_LIMITS.description.max * 100, 100);
	return /* @__PURE__ */ jsx(Fragment, { children: /* @__PURE__ */ jsxs(Stack, {
		gap: "md",
		children: [
			/* @__PURE__ */ jsx(TextField, {
				label: t("input.labels.metaTitle"),
				description: t("input.helptexts.metaTitle"),
				placeholder: t("input.placeholders.metaTitle"),
				value: value.meta_title,
				onChange: (event) => updateField("meta_title", event.currentTarget.value),
				error: errors.meta_title,
				disabled,
				readOnly,
				maxLength: 70
			}),
			showCharacterCount && /* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				children: [/* @__PURE__ */ jsx(Progress, {
					value: titleProgress,
					color: getStatusColor(titleStatus),
					size: "xs"
				}), /* @__PURE__ */ jsxs(Group, {
					justify: "space-between",
					children: [/* @__PURE__ */ jsx(AppText, {
						size: "xs",
						c: "dimmed",
						children: getStatusLabel(titleStatus)
					}), /* @__PURE__ */ jsxs(AppText, {
						size: "xs",
						c: "dimmed",
						children: [
							value.meta_title.length,
							"/",
							SEO_LIMITS.title.max,
							" ",
							t("validation.characters")
						]
					})]
				})]
			}),
			/* @__PURE__ */ jsx(TextField, {
				label: t("input.labels.metaSlug"),
				description: t("input.helptexts.metaSlug"),
				placeholder: t("input.placeholders.metaSlug"),
				value: value.meta_slug,
				onChange: (event) => updateField("meta_slug", event.currentTarget.value),
				error: errors.meta_slug,
				disabled,
				readOnly
			}),
			/* @__PURE__ */ jsx(TextareaField, {
				label: t("input.labels.metaDescription"),
				description: t("input.helptexts.metaDescription"),
				placeholder: t("input.placeholders.metaDescription"),
				value: value.meta_description,
				onChange: (event) => updateField("meta_description", event.currentTarget.value),
				error: errors.meta_description,
				disabled,
				readOnly,
				minRows: 4,
				maxRows: 8,
				autosize: true
			}),
			showCharacterCount && /* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				children: [/* @__PURE__ */ jsx(Progress, {
					value: descriptionProgress,
					color: getStatusColor(descriptionStatus),
					size: "xs"
				}), /* @__PURE__ */ jsxs(Group, {
					justify: "space-between",
					children: [/* @__PURE__ */ jsx(AppText, {
						size: "xs",
						c: "dimmed",
						children: getStatusLabel(descriptionStatus)
					}), /* @__PURE__ */ jsxs(AppText, {
						size: "xs",
						c: "dimmed",
						children: [
							value.meta_description.length,
							"/",
							SEO_LIMITS.description.max,
							" ",
							t("validation.characters")
						]
					})]
				})]
			}),
			/* @__PURE__ */ jsx(TagsInput, {
				label: t("input.labels.metaKeywords"),
				description: t("input.helptexts.metaKeywords"),
				placeholder: t("input.placeholders.metaKeywords"),
				value: value.meta_keywords,
				onChange: (keywords) => updateField("meta_keywords", keywords),
				error: errors.meta_keywords,
				disabled,
				readOnly,
				clearable: true,
				splitChars: [","]
			}),
			/* @__PURE__ */ jsx(TextField, {
				label: t("input.labels.canonicalUrl"),
				description: t("input.helptexts.canonicalUrl"),
				placeholder: t("input.placeholders.canonicalUrl"),
				value: value.canonical_url,
				onChange: (event) => updateField("canonical_url", event.currentTarget.value),
				error: errors.canonical_url,
				disabled,
				readOnly
			})
		]
	}) });
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventSeoSection.tsx
function EventSeoSection({ value, errors, onChange }) {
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
// resources/js/features/admin/temple-event/components/TempleEventForm/utils/getTempleEventFormData.ts
function getTempleEventFormData(item, defaultContact) {
	return {
		event_category_id: item?.event_category_id ? String(item.event_category_id) : "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		event_type: item?.event_type ?? "",
		description: item?.description ?? "",
		content: item?.content ?? "",
		start_date: item?.start_date ?? "",
		end_date: item?.end_date ?? "",
		location: item?.location ?? "",
		map_latitude: item?.map_latitude ?? 9.015078095064544,
		map_longitude: item?.map_longitude ?? 105.1891105688582,
		contact_person: item?.contact_person ?? defaultContact?.contact_person ?? "",
		contact_phone: item?.contact_phone ?? defaultContact?.contact_phone ?? "",
		contact_email: item?.contact_email ?? defaultContact?.contact_email ?? "",
		status: item?.status ?? "published",
		max_participants: item?.max_participants ?? 0,
		requires_registration: item?.requires_registration ?? false,
		requires_approval: item?.requires_approval ?? false,
		is_public: item?.is_public ?? false,
		is_featured: item?.is_featured ?? false,
		is_breaking: item?.is_breaking ?? false,
		is_repeated: item?.is_repeated ?? false,
		allow_comment: item?.allow_comment ?? false,
		allow_share: item?.allow_share ?? false,
		allow_download: item?.allow_download ?? false,
		allow_print: item?.allow_print ?? false,
		thumbnail: item?.thumbnail ?? null,
		banner: item?.banner ?? null,
		remove_thumbnail: false,
		remove_banner: false,
		meta_title: item?.meta_title ?? "",
		meta_slug: item?.meta_slug ?? "",
		meta_description: item?.meta_description ?? "",
		meta_keywords: item?.meta_keywords ?? [],
		canonical_url: item?.canonical_url ?? "",
		tags: item?.tag_names ?? item?.tags?.map((tag) => tag.name) ?? [],
		version: item?.version
	};
}
// resources/js/features/admin/temple-event/components/TempleEventForm/hooks/useTempleEventForm.ts
function useTempleEventForm({ item, defaultContact, actionUrl }) {
	const form = useForm(getTempleEventFormData(item, defaultContact));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getTempleEventFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		if (item) {
			form.transform((data) => ({
				...data,
				_method: "put"
			}));
			form.post(actionUrl, {
				preserveScroll: true,
				forceFormData: true
			});
			return;
		}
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
// resources/js/features/admin/temple-event/components/TempleEventForm/TempleEventForm.tsx
function TempleEventForm({ item, categories, eventTypes, eventStatuses, availableTags, defaultContact, contactRequired, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const isContactRequired = contactRequired ?? (!item && !defaultContact?.contact_person?.trim() && !defaultContact?.contact_phone?.trim() && !defaultContact?.contact_email?.trim());
	const { form, submit } = useTempleEventForm({
		item,
		defaultContact,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(EventInformationSection, {
					value: form.data,
					errors: form.errors,
					categories,
					eventTypes,
					availableTags,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventScheduleSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventContactSection, {
					value: form.data,
					errors: form.errors,
					required: isContactRequired,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventConfigurationSection, {
					value: form.data,
					errors: form.errors,
					eventStatuses,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventMediaSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventSeoSection, {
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
					errors: form.errors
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
export { TempleEventForm as t };

//# sourceMappingURL=TempleEventForm-7G8iKaqW.js.map