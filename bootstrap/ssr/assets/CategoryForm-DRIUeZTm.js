import { ActionIcon, Badge, Box, Grid, Group, Image, Stack, Text } from "@mantine/core";
import { IconX } from "@tabler/icons-react";
import { useEffect, useMemo } from "react";
import { a as useCategoryForm } from "./hooks-hDCGo4Qh.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/temple-gallery-category/components/CategoryForm.tsx
function resolveCoverUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function CategoryForm({ item, parentCategories, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const form = useCategoryForm(item);
	const objectUrl = useMemo(() => form.data.cover_image instanceof File ? URL.createObjectURL(form.data.cover_image) : null, [form.data.cover_image]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	const previewUrl = form.data.cover_image instanceof File ? objectUrl : typeof form.data.cover_image === "string" && form.data.cover_image.trim() !== "" ? resolveCoverUrl(form.data.cover_image) : null;
	function submit(event) {
		event.preventDefault();
		form.post(actionUrl, {
			preserveScroll: true,
			forceFormData: true
		});
	}
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(SectionCard, {
				title: t("cards.templeGalleryCategoryFormTitle"),
				description: t("cards.templeGalleryCategoryFormDescription"),
				padding: "md",
				children: /* @__PURE__ */ jsxs(Grid, { children: [
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 8
						},
						children: /* @__PURE__ */ jsx(TextField, {
							label: t("input.labels.templeGalleryCategoryName"),
							placeholder: t("input.placeholders.templeGalleryCategoryName"),
							required: true,
							autoFocus: true,
							minLength: 5,
							maxLength: 255,
							value: form.data.gallery_category_name,
							error: form.errors.gallery_category_name,
							onChange: (event) => {
								form.setData("gallery_category_name", event.currentTarget.value);
								if (form.errors.gallery_category_name) form.clearErrors("gallery_category_name");
							}
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: {
							base: 12,
							md: 4
						},
						children: /* @__PURE__ */ jsx(NumberField, {
							label: t("input.labels.displayOrder"),
							placeholder: t("input.placeholders.displayOrder"),
							min: 1,
							max: 9998,
							value: form.data.display_order,
							error: form.errors.display_order,
							onChange: (value) => {
								form.setData("display_order", value === "" ? "" : String(value));
								if (form.errors.display_order) form.clearErrors("display_order");
							}
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(AppCombobox, {
							label: t("input.labels.parentGalleryCategory"),
							placeholder: t("input.placeholders.parentGalleryCategory"),
							data: [...parentCategories].sort((a, b) => {
								const aRootId = a.parent_id ?? a.id;
								const bRootId = b.parent_id ?? b.id;
								if (aRootId !== bRootId) return aRootId - bRootId;
								return a.depth_level - b.depth_level || a.id - b.id;
							}).map((cat) => {
								const levelLabel = t("templeGalleryCategory.levelBadge", { level: cat.depth_level });
								const label = cat.depth_level > 1 && cat.parent_name ? `[${levelLabel}] ${cat.parent_name} › ${cat.gallery_category_name}` : `[${levelLabel}] ${cat.gallery_category_name}`;
								return {
									value: String(cat.id),
									label,
									description: cat.parent_name ? `${t("templeGalleryCategory.parentCategory")}: ${cat.parent_name}` : void 0,
									rightSection: /* @__PURE__ */ jsx(Badge, {
										size: "xs",
										variant: "light",
										color: cat.depth_level === 1 ? "blue" : "teal",
										children: levelLabel
									})
								};
							}),
							value: form.data.parent_id || null,
							error: form.errors.parent_id,
							onChange: (nextValue) => {
								form.setData("parent_id", nextValue ?? "");
								if (form.errors.parent_id) form.clearErrors("parent_id");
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
						children: /* @__PURE__ */ jsx(TextareaField, {
							label: t("input.labels.description"),
							placeholder: t("input.placeholders.description"),
							value: form.data.description,
							error: form.errors.description,
							maxLength: 2e3,
							onChange: (event) => {
								form.setData("description", event.currentTarget.value);
								if (form.errors.description) form.clearErrors("description");
							}
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsxs(Stack, {
							gap: "sm",
							children: [/* @__PURE__ */ jsx(AppDropzone, {
								value: form.data.cover_image instanceof File ? [form.data.cover_image] : [],
								onChange: (files) => {
									const nextFile = files[0] ?? null;
									form.setData("cover_image", nextFile);
									if (nextFile) form.setData("remove_cover_image", false);
								},
								accept: APP_DROPZONE_PRESETS.image.accept,
								maxSize: 5242880,
								maxFiles: 1,
								maxTotalSize: 5242880,
								multiple: false,
								label: t("input.labels.coverImage"),
								description: t("input.helptexts.coverImage"),
								error: form.errors.cover_image,
								showFileList: false
							}), previewUrl && /* @__PURE__ */ jsxs(Box, {
								className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
								children: [/* @__PURE__ */ jsx(Image, {
									src: previewUrl,
									alt: t("input.labels.coverImage"),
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
										children: form.data.cover_image instanceof File ? form.data.cover_image.name : form.data.cover_image
									}), /* @__PURE__ */ jsx(AppTooltip, {
										label: t("actions.delete"),
										position: "top",
										withArrow: true,
										children: /* @__PURE__ */ jsx(ActionIcon, {
											variant: "light",
											color: "red",
											size: "sm",
											radius: "xl",
											"aria-label": `${t("actions.delete")} ${t("input.labels.coverImage")}`,
											onClick: () => {
												const wasString = typeof form.data.cover_image === "string";
												form.setData("cover_image", null);
												if (wasString) form.setData("remove_cover_image", true);
											},
											children: /* @__PURE__ */ jsx(IconX, { size: 14 })
										})
									})]
								})]
							})]
						})
					}),
					/* @__PURE__ */ jsx(Grid.Col, {
						span: 12,
						children: /* @__PURE__ */ jsx(SwitchField, {
							label: t("input.labels.active"),
							description: t("input.helptexts.active"),
							checked: form.data.is_active,
							error: form.errors.is_active,
							onChange: (event) => {
								form.setData("is_active", event.currentTarget.checked);
								if (form.errors.is_active) form.clearErrors("is_active");
							}
						})
					})
				] })
			}), /* @__PURE__ */ jsx(AppActions, {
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
			})]
		})
	});
}
export { CategoryForm as t };

//# sourceMappingURL=CategoryForm-DRIUeZTm.js.map