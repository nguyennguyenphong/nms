import { ActionIcon, Anchor, Box, Grid, Group, Image, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { i as AppCombobox, n as APP_DROPZONE_PRESETS, r as TinyMCEEditor, t as AppDropzone } from "./AppDropzone-B3bPLxml.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { IconX } from "@tabler/icons-react";
import { useEffect, useMemo } from "react";
import { i as AppTooltip } from "./PageHeader-BxuSy-wg.js";
import { n as useScriptureForm } from "./hooks-CKdsAv6d.js";
import { t as AppActions } from "./AppActions-DlYTWFki.js";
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
function ScriptureMediaSection({ data, errors, onChange, onClearError }) {
	const { t } = useTranslation();
	const coverObjectUrl = useMemo(() => data.cover_image instanceof File ? URL.createObjectURL(data.cover_image) : null, [data.cover_image]);
	useEffect(() => {
		return () => {
			if (coverObjectUrl) URL.revokeObjectURL(coverObjectUrl);
		};
	}, [coverObjectUrl]);
	const coverPreviewUrl = data.cover_image instanceof File ? coverObjectUrl : typeof data.cover_image === "string" && data.cover_image.trim() !== "" ? resolveExistingUrl(data.cover_image) : null;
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
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "sm",
						children: [/* @__PURE__ */ jsx(AppDropzone, {
							value: data.cover_image instanceof File ? [data.cover_image] : [],
							onChange: (files) => handleFileSelect("cover_image", "remove_cover_image", files),
							accept: APP_DROPZONE_PRESETS.image.accept,
							maxSize: 5242880,
							maxFiles: 1,
							maxTotalSize: 5242880,
							multiple: false,
							label: t("templeScripture.coverImage"),
							description: t("templeScripture.coverImageHint"),
							error: errors.cover_image,
							showFileList: false
						}), coverPreviewUrl && /* @__PURE__ */ jsxs(Box, {
							className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
							children: [/* @__PURE__ */ jsx(Image, {
								src: coverPreviewUrl,
								alt: t("templeScripture.coverImage"),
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
									children: data.cover_image instanceof File ? data.cover_image.name : data.cover_image
								}), /* @__PURE__ */ jsx(AppTooltip, {
									label: t("actions.delete"),
									position: "top",
									withArrow: true,
									children: /* @__PURE__ */ jsx(ActionIcon, {
										variant: "light",
										color: "red",
										size: "sm",
										radius: "xl",
										"aria-label": `${t("actions.delete")} ${t("templeScripture.coverImage")}`,
										onClick: () => handleFileRemove("cover_image", "remove_cover_image"),
										children: /* @__PURE__ */ jsx(IconX, { size: 14 })
									})
								})]
							})]
						})]
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "sm",
						children: [/* @__PURE__ */ jsx(AppDropzone, {
							value: data.pdf_url instanceof File ? [data.pdf_url] : [],
							onChange: (files) => handleFileSelect("pdf_url", "remove_pdf_url", files),
							accept: ["application/pdf"],
							maxSize: 52428800,
							maxFiles: 1,
							maxTotalSize: 52428800,
							multiple: false,
							label: t("templeScripture.pdfFile"),
							description: t("templeScripture.pdfFileHint"),
							error: errors.pdf_url
						}), typeof data.pdf_url === "string" && data.pdf_url.trim() !== "" && /* @__PURE__ */ jsx(Box, {
							className: "overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
							children: /* @__PURE__ */ jsxs(Group, {
								justify: "space-between",
								align: "center",
								px: 4,
								children: [/* @__PURE__ */ jsx(Anchor, {
									href: resolveExistingUrl(data.pdf_url),
									target: "_blank",
									size: "xs",
									truncate: true,
									className: "max-w-[85%]",
									children: t("templeScripture.viewCurrentPdf")
								}), /* @__PURE__ */ jsx(AppTooltip, {
									label: t("actions.delete"),
									position: "top",
									withArrow: true,
									children: /* @__PURE__ */ jsx(ActionIcon, {
										variant: "light",
										color: "red",
										size: "sm",
										radius: "xl",
										"aria-label": `${t("actions.delete")} ${t("templeScripture.pdfFile")}`,
										onClick: () => handleFileRemove("pdf_url", "remove_pdf_url"),
										children: /* @__PURE__ */ jsx(IconX, { size: 14 })
									})
								})]
							})
						})]
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "sm",
						children: [/* @__PURE__ */ jsx(AppDropzone, {
							value: data.epub_url instanceof File ? [data.epub_url] : [],
							onChange: (files) => handleFileSelect("epub_url", "remove_epub_url", files),
							accept: ["application/epub+zip", "application/zip"],
							maxSize: 52428800,
							maxFiles: 1,
							maxTotalSize: 52428800,
							multiple: false,
							label: t("templeScripture.epubFile"),
							description: t("templeScripture.epubFileHint"),
							error: errors.epub_url
						}), typeof data.epub_url === "string" && data.epub_url.trim() !== "" && /* @__PURE__ */ jsx(Box, {
							className: "overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
							children: /* @__PURE__ */ jsxs(Group, {
								justify: "space-between",
								align: "center",
								px: 4,
								children: [/* @__PURE__ */ jsx(Anchor, {
									href: resolveExistingUrl(data.epub_url),
									target: "_blank",
									size: "xs",
									truncate: true,
									className: "max-w-[85%]",
									children: t("templeScripture.viewCurrentEpub")
								}), /* @__PURE__ */ jsx(AppTooltip, {
									label: t("actions.delete"),
									position: "top",
									withArrow: true,
									children: /* @__PURE__ */ jsx(ActionIcon, {
										variant: "light",
										color: "red",
										size: "sm",
										radius: "xl",
										"aria-label": `${t("actions.delete")} ${t("templeScripture.epubFile")}`,
										onClick: () => handleFileRemove("epub_url", "remove_epub_url"),
										children: /* @__PURE__ */ jsx(IconX, { size: 14 })
									})
								})]
							})
						})]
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

//# sourceMappingURL=ScriptureForm-D6xOy8DG.js.map