import { Group, Progress, Stack, TagsInput } from "@mantine/core";
import { useCallback } from "react";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { i as AppText } from "./FlashNotifications-X0BYLGMT.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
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
export { SeoFields as t };

//# sourceMappingURL=SeoFields-DpG2YAXR.js.map