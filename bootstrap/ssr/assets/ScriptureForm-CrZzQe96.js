import { Anchor, Box, Grid, Group, Image, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { useEffect, useMemo } from "react";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { n as useScriptureForm } from "./hooks-zct2jlIr.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/temple-scripture/components/ScriptureForm/components/ScriptureConfigurationSection.tsx
function ScriptureConfigurationSection({ data, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("templeScripture.formSettingsTitle"),
		description: t("templeScripture.formSettingsDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("templeScripture.isPublic"),
					description: t("templeScripture.isPublicHint"),
					checked: data.is_public,
					onChange: (event) => onChange("is_public", event.currentTarget.checked)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("templeScripture.isFeatured"),
					description: t("templeScripture.isFeaturedHint"),
					checked: data.is_featured,
					onChange: (event) => onChange("is_featured", event.currentTarget.checked)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("templeScripture.isDownloaded"),
					description: t("templeScripture.isDownloadedHint"),
					checked: data.is_downloaded,
					onChange: (event) => onChange("is_downloaded", event.currentTarget.checked)
				})
			})
		] })
	});
}
// resources/js/features/admin/temple-scripture/components/ScriptureForm/components/ScriptureInformationSection.tsx
function ScriptureInformationSection({ data, errors, categories, onChange, onClearError }) {
	const { t } = useTranslation();
	const handleFieldChange = (field, value) => {
		onChange(field, value);
		if (errors[field]) onClearError(field);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("templeScripture.formInfoTitle"),
		description: t("templeScripture.formInfoDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(AppCombobox, {
					label: t("templeScripture.category"),
					placeholder: t("templeScripture.categoryPlaceholder"),
					required: true,
					searchable: true,
					clearable: true,
					data: categories.map((category) => {
						const indent = category.level > 1 ? `${"— ".repeat(category.level - 1)}` : "";
						const levelLabel = t("templeScripture.levelBadge", { level: category.level });
						return {
							value: String(category.id),
							label: `${indent}${category.scripture_category_name} (${levelLabel})`,
							disabled: !category.is_active
						};
					}),
					autoFocus: true,
					value: data.category_id || null,
					error: errors.category_id,
					onChange: (value) => handleFieldChange("category_id", value ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeScripture.formTitleLabel"),
					placeholder: t("templeScripture.formTitlePlaceholder"),
					required: true,
					minLength: 5,
					maxLength: 255,
					value: data.title,
					error: errors.title,
					onChange: (event) => handleFieldChange("title", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("input.labels.slug"),
					placeholder: t("input.placeholders.slug"),
					description: t("input.helptexts.slug"),
					maxLength: 255,
					value: data.slug,
					error: errors.slug,
					onChange: (event) => handleFieldChange("slug", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeScripture.author"),
					placeholder: t("templeScripture.authorPlaceholder"),
					maxLength: 255,
					value: data.author,
					error: errors.author,
					onChange: (event) => handleFieldChange("author", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeScripture.translator"),
					placeholder: t("templeScripture.translatorPlaceholder"),
					maxLength: 255,
					value: data.translator,
					error: errors.translator,
					onChange: (event) => handleFieldChange("translator", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("templeScripture.summary"),
					placeholder: t("templeScripture.summaryPlaceholder"),
					required: true,
					minLength: 5,
					minRows: 3,
					autosize: true,
					value: data.summary,
					error: errors.summary,
					onChange: (event) => handleFieldChange("summary", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TinyMCEEditor, {
					label: t("templeScripture.content"),
					placeholder: t("input.placeholders.content"),
					value: data.content,
					error: errors.content,
					toolbar: "full",
					minHeight: 450,
					uploadContext: "temple-scriptures",
					onChange: (value) => handleFieldChange("content", value)
				})
			})
		] })
	});
}
// resources/js/features/admin/temple-scripture/components/ScriptureForm/components/ScriptureMediaSection.tsx
function resolveExistingUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function MediaFieldItem({ field, removeField, value, accept, maxSize, label, description, error, isImage = false, existingFileLabel, onSelect, onRemove }) {
	const { t } = useTranslation();
	const objectUrl = useMemo(() => isImage && value instanceof File ? URL.createObjectURL(value) : null, [isImage, value]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	const existingUrl = typeof value === "string" && value.trim() !== "" ? resolveExistingUrl(value) : null;
	const previewUrl = isImage ? value instanceof File ? objectUrl : existingUrl : null;
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		children: [/* @__PURE__ */ jsx(AppDropzone, {
			value: value instanceof File ? [value] : [],
			onChange: (files) => onSelect(field, removeField, files),
			accept: [...accept],
			maxSize,
			maxFiles: 1,
			maxTotalSize: maxSize,
			multiple: false,
			label,
			description,
			error,
			showFileList: !isImage
		}), (previewUrl || !isImage && existingUrl) && /* @__PURE__ */ jsxs(Box, {
			className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
			children: [previewUrl && /* @__PURE__ */ jsx(Image, {
				src: previewUrl,
				alt: label,
				radius: "md",
				h: 180,
				w: "100%",
				fit: "cover"
			}), /* @__PURE__ */ jsxs(Group, {
				justify: "space-between",
				align: "center",
				mt: previewUrl ? "xs" : 0,
				px: 4,
				children: [isImage ? /* @__PURE__ */ jsx(AppText, {
					variant: "muted",
					truncate: true,
					className: "max-w-[85%]",
					children: value instanceof File ? value.name : value
				}) : /* @__PURE__ */ jsx(Anchor, {
					href: existingUrl,
					target: "_blank",
					size: "xs",
					truncate: true,
					className: "max-w-[85%]",
					children: existingFileLabel
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						size: "sm",
						radius: "xl",
						"aria-label": `${t("actions.delete")} ${label}`,
						onClick: () => onRemove(field, removeField),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "circleX",
							size: 14
						})
					})
				})]
			})]
		})]
	});
}
function ScriptureMediaSection({ data, errors, onChange, onClearError }) {
	const { t } = useTranslation();
	const handleFileSelect = (field, removeField, files) => {
		const nextFile = files[0] ?? null;
		onChange(field, nextFile);
		if (nextFile) onChange(removeField, false);
		if (errors[field]) onClearError(field);
	};
	const handleFileRemove = (field, removeField) => {
		const hadExisting = typeof data[field] === "string";
		onChange(field, null);
		if (hadExisting) onChange(removeField, true);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("templeScripture.formMediaTitle"),
		description: t("templeScripture.formMediaDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(MediaFieldItem, {
						field: "cover_image",
						removeField: "remove_cover_image",
						value: data.cover_image,
						accept: APP_DROPZONE_PRESETS.image.accept,
						maxSize: 5242880,
						label: t("templeScripture.coverImage"),
						description: t("templeScripture.coverImageHint"),
						error: errors.cover_image,
						isImage: true,
						onSelect: handleFileSelect,
						onRemove: handleFileRemove
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(MediaFieldItem, {
						field: "pdf_url",
						removeField: "remove_pdf_url",
						value: data.pdf_url,
						accept: ["application/pdf"],
						maxSize: 52428800,
						label: t("templeScripture.pdfFile"),
						description: t("templeScripture.pdfFileHint"),
						error: errors.pdf_url,
						existingFileLabel: t("templeScripture.viewCurrentPdf"),
						onSelect: handleFileSelect,
						onRemove: handleFileRemove
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(MediaFieldItem, {
						field: "epub_url",
						removeField: "remove_epub_url",
						value: data.epub_url,
						accept: ["application/epub+zip", "application/zip"],
						maxSize: 52428800,
						label: t("templeScripture.epubFile"),
						description: t("templeScripture.epubFileHint"),
						error: errors.epub_url,
						existingFileLabel: t("templeScripture.viewCurrentEpub"),
						onSelect: handleFileSelect,
						onRemove: handleFileRemove
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-scripture/components/ScriptureForm/ScriptureForm.tsx
function ScriptureForm({ item, categories, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submitForm } = useScriptureForm(item);
	function handleSubmit(event) {
		event.preventDefault();
		submitForm(actionUrl);
	}
	return /* @__PURE__ */ jsx("form", {
		onSubmit: handleSubmit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(ScriptureInformationSection, {
					data: form.data,
					errors: form.errors,
					categories,
					onChange: form.setData,
					onClearError: (field) => form.clearErrors(field)
				}),
				/* @__PURE__ */ jsx(ScriptureMediaSection, {
					data: form.data,
					errors: form.errors,
					onChange: form.setData,
					onClearError: (field) => form.clearErrors(field)
				}),
				/* @__PURE__ */ jsx(ScriptureConfigurationSection, {
					data: form.data,
					onChange: form.setData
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
export { ScriptureForm as t };

//# sourceMappingURL=ScriptureForm-CrZzQe96.js.map