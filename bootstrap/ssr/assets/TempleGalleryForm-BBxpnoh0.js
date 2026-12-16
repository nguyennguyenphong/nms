import { ActionIcon, Badge, Box, Grid, Group, Image, SimpleGrid, Stack, Text } from "@mantine/core";
import { IconX } from "@tabler/icons-react";
import { useEffect, useMemo } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { t as DateField } from "./DateField-B8tJzMPV.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/temple-gallery/components/TempleGalleryForm/components/CoverMediaField.tsx
function resolveMediaUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function CoverMediaField({ field, removeField, mediaValue, label, description, error, onChange, clearError }) {
	const { t } = useTranslation();
	const objectUrl = useMemo(() => mediaValue instanceof File ? URL.createObjectURL(mediaValue) : null, [mediaValue]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	const previewUrl = mediaValue instanceof File ? objectUrl : typeof mediaValue === "string" && mediaValue.trim() !== "" ? resolveMediaUrl(mediaValue) : null;
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		children: [/* @__PURE__ */ jsx(AppDropzone, {
			value: mediaValue instanceof File ? [mediaValue] : [],
			onChange: (files) => {
				const nextFile = files[0] ?? null;
				onChange(field, nextFile);
				if (nextFile) onChange(removeField, false);
				clearError(field);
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
				h: 160,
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
						onClick: () => {
							const wasString = typeof mediaValue === "string";
							onChange(field, null);
							if (wasString) onChange(removeField, true);
						},
						children: /* @__PURE__ */ jsx(IconX, { size: 14 })
					})
				})]
			})]
		})]
	});
}
// resources/js/features/admin/temple-gallery/components/TempleGalleryForm/components/ExistingMediaItems.tsx
function resolveItemUrl(item) {
	if (item.url) return item.url;
	return item.file_path.startsWith("/") ? item.file_path : `/${item.file_path}`;
}
function ExistingMediaItems({ photos = [], videos = [], removedIds, onToggleRemove }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(Fragment, { children: [photos.length > 0 && /* @__PURE__ */ jsxs(Stack, {
		gap: "xs",
		children: [/* @__PURE__ */ jsxs(Text, {
			size: "sm",
			fw: 500,
			children: [
				t("templeGallery.existingPhotos"),
				" (",
				photos.length,
				")"
			]
		}), /* @__PURE__ */ jsx(SimpleGrid, {
			cols: {
				base: 2,
				sm: 4,
				md: 6
			},
			spacing: "xs",
			children: photos.map((photo) => {
				const removed = removedIds.includes(photo.id);
				return /* @__PURE__ */ jsxs(Box, {
					className: `relative overflow-hidden rounded-lg border p-1 ${removed ? "border-red-400 opacity-50" : "border-slate-200 dark:border-slate-700"}`,
					children: [/* @__PURE__ */ jsx(Image, {
						src: resolveItemUrl(photo),
						alt: photo.title || "Photo",
						h: 90,
						radius: "sm",
						fit: "cover"
					}), /* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						align: "center",
						mt: 4,
						children: [removed ? /* @__PURE__ */ jsx(Badge, {
							size: "xs",
							color: "red",
							variant: "light",
							children: t("templeGallery.markedForRemoval")
						}) : /* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							truncate: true,
							className: "max-w-[70%]",
							children: photo.title || `#${photo.id}`
						}), /* @__PURE__ */ jsx(ActionIcon, {
							size: "xs",
							variant: "light",
							color: removed ? "gray" : "red",
							"aria-label": t("actions.delete"),
							onClick: () => onToggleRemove(photo.id),
							children: /* @__PURE__ */ jsx(IconX, { size: 12 })
						})]
					})]
				}, photo.id);
			})
		})]
	}), videos.length > 0 && /* @__PURE__ */ jsxs(Stack, {
		gap: "xs",
		children: [/* @__PURE__ */ jsxs(Text, {
			size: "sm",
			fw: 500,
			children: [
				t("templeGallery.existingVideos"),
				" (",
				videos.length,
				")"
			]
		}), /* @__PURE__ */ jsx(Stack, {
			gap: "xs",
			children: videos.map((video) => {
				const removed = removedIds.includes(video.id);
				return /* @__PURE__ */ jsxs(Group, {
					justify: "space-between",
					className: `rounded-lg border p-2 ${removed ? "border-red-400 opacity-50" : "border-slate-200 dark:border-slate-700"}`,
					children: [/* @__PURE__ */ jsx(Text, {
						size: "sm",
						truncate: true,
						children: video.title || video.file_path
					}), /* @__PURE__ */ jsxs(Group, {
						gap: "xs",
						children: [removed && /* @__PURE__ */ jsx(Badge, {
							size: "xs",
							color: "red",
							variant: "light",
							children: t("templeGallery.markedForRemoval")
						}), /* @__PURE__ */ jsx(ActionIcon, {
							size: "sm",
							variant: "light",
							color: removed ? "gray" : "red",
							"aria-label": t("actions.delete"),
							onClick: () => onToggleRemove(video.id),
							children: /* @__PURE__ */ jsx(IconX, { size: 14 })
						})]
					})]
				}, video.id);
			})
		})]
	})] });
}
// resources/js/features/admin/temple-gallery/components/TempleGalleryForm/components/GalleryConfigurationSection.tsx
function GalleryConfigurationSection({ value, errors, publicationStatuses, onChange, clearError }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.galleryConfiguration"),
		description: t("cards.galleryConfigurationDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						label: t("input.labels.publicationStatus"),
						placeholder: t("input.placeholders.publicationStatus"),
						required: true,
						data: publicationStatuses,
						value: value.status || null,
						error: errors.status,
						onChange: (nextValue) => {
							onChange("status", nextValue ?? "published");
							clearError("status");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.displayOrder"),
						placeholder: t("input.placeholders.displayOrder"),
						min: 1,
						max: 9998,
						value: value.display_order,
						error: errors.display_order,
						onChange: (nextValue) => {
							onChange("display_order", nextValue === "" ? "" : String(nextValue));
							clearError("display_order");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("input.labels.isFeatured"),
						checked: value.is_featured,
						error: errors.is_featured,
						onChange: (event) => {
							onChange("is_featured", event.currentTarget.checked);
						}
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-gallery/components/TempleGalleryForm/components/GalleryInformationSection.tsx
function GalleryInformationSection({ value, errors, categories, onChange, clearError }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.galleryInformation"),
		description: t("cards.galleryInformationDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						label: t("input.labels.galleryCategory"),
						placeholder: t("input.placeholders.galleryCategory"),
						required: true,
						data: [...categories].sort((a, b) => {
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
									color: cat.depth_level === 1 ? "blue" : cat.depth_level === 2 ? "teal" : "violet",
									children: levelLabel
								})
							};
						}),
						value: value.gallery_category_id || null,
						error: errors.gallery_category_id,
						onChange: (nextValue) => {
							onChange("gallery_category_id", nextValue ?? "");
							clearError("gallery_category_id");
						},
						searchable: true,
						clearable: true,
						autoFocus: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 8
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.galleryTitle"),
						placeholder: t("input.placeholders.galleryTitle"),
						autoFocus: true,
						required: true,
						minLength: 5,
						maxLength: 255,
						value: value.title,
						error: errors.title,
						onChange: (event) => {
							onChange("title", event.currentTarget.value);
							clearError("title");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "date",
						label: t("input.labels.eventDate"),
						placeholder: t("input.placeholders.eventDate"),
						value: value.event_date || null,
						error: errors.event_date,
						clearable: true,
						datePickerProps: { valueFormat: "DD-MM-YYYY" },
						onChange: (nextValue) => {
							onChange("event_date", nextValue ? String(nextValue) : "");
							clearError("event_date");
						}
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
						onChange: (event) => {
							onChange("slug", event.currentTarget.value);
							clearError("slug");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.location"),
						placeholder: t("input.placeholders.location"),
						maxLength: 255,
						value: value.location,
						error: errors.location,
						onChange: (event) => {
							onChange("location", event.currentTarget.value);
							clearError("location");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.photographer"),
						placeholder: t("input.placeholders.photographer"),
						maxLength: 100,
						value: value.photographer,
						error: errors.photographer,
						onChange: (event) => {
							onChange("photographer", event.currentTarget.value);
							clearError("photographer");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.description"),
						placeholder: t("input.placeholders.description"),
						required: true,
						maxLength: 2e3,
						value: value.description,
						error: errors.description,
						onChange: (event) => {
							onChange("description", event.currentTarget.value);
							clearError("description");
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("input.labels.content"),
						placeholder: t("input.placeholders.content"),
						value: value.content,
						error: errors.content,
						onChange: (nextContent) => {
							onChange("content", nextContent);
							clearError("content");
						}
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-gallery/components/TempleGalleryForm/components/GalleryMediaSection.tsx
function GalleryMediaSection({ value, existingPhotos, existingVideos, errors, onChange, clearError }) {
	const { t } = useTranslation();
	function toggleRemoveExisting(itemId) {
		onChange("removed_item_ids", value.removed_item_ids.includes(itemId) ? value.removed_item_ids.filter((id) => id !== itemId) : [...value.removed_item_ids, itemId]);
	}
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.galleryMedia"),
		description: t("cards.galleryMediaDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(Grid, { children: [/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(CoverMediaField, {
						field: "thumbnail",
						removeField: "remove_thumbnail",
						mediaValue: value.thumbnail,
						label: t("input.labels.thumbnail"),
						description: t("input.helptexts.thumbnailEvent"),
						error: errors.thumbnail,
						onChange,
						clearError
					})
				}), /* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(CoverMediaField, {
						field: "banner",
						removeField: "remove_banner",
						mediaValue: value.banner,
						label: t("input.labels.banner"),
						description: t("input.helptexts.bannerEvent"),
						error: errors.banner,
						onChange,
						clearError
					})
				})] }),
				/* @__PURE__ */ jsx(AppDropzone, {
					value: value.photos,
					onChange: (files) => {
						onChange("photos", files);
						clearError("photos");
					},
					accept: APP_DROPZONE_PRESETS.image.accept,
					maxSize: 0xa00000,
					maxFiles: 50,
					maxTotalSize: 524288e3,
					multiple: true,
					withAsterisk: true,
					label: t("input.labels.galleryPhotos"),
					description: t("input.helptexts.galleryPhotos"),
					error: errors.photos
				}),
				/* @__PURE__ */ jsx(ExistingMediaItems, {
					photos: existingPhotos,
					removedIds: value.removed_item_ids,
					onToggleRemove: toggleRemoveExisting
				}),
				/* @__PURE__ */ jsx(AppDropzone, {
					value: value.videos,
					onChange: (files) => {
						onChange("videos", files);
						clearError("videos");
					},
					accept: APP_DROPZONE_PRESETS.video.accept,
					maxSize: 0x6400000,
					maxFiles: 2,
					maxTotalSize: 0xc800000,
					multiple: true,
					label: t("input.labels.galleryVideos"),
					description: t("input.helptexts.galleryVideos"),
					error: errors.videos
				}),
				/* @__PURE__ */ jsx(ExistingMediaItems, {
					videos: existingVideos,
					removedIds: value.removed_item_ids,
					onToggleRemove: toggleRemoveExisting
				})
			]
		})
	});
}
// resources/js/features/admin/temple-gallery/components/TempleGalleryForm/hooks/useTempleGalleryForm.ts
function getInitialValues(item) {
	return {
		gallery_category_id: item?.gallery_category_id ? String(item.gallery_category_id) : "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		content: item?.content ?? "",
		event_date: item?.event_date ?? "",
		location: item?.location ?? "",
		photographer: item?.photographer ?? "",
		status: item?.status ?? "published",
		is_featured: item?.is_featured ?? false,
		display_order: item ? String(item.display_order) : "",
		thumbnail: item?.thumbnail ?? null,
		banner: item?.banner ?? null,
		remove_thumbnail: false,
		remove_banner: false,
		photos: [],
		videos: [],
		removed_item_ids: [],
		version: item?.version
	};
}
function useTempleGalleryForm({ item, actionUrl }) {
	const form = useForm(getInitialValues(item));
	form.transform((data) => {
		const trimmedTitle = data.title.trim();
		const trimmedSlug = data.slug.trim();
		const trimmedDescription = data.description.trim();
		const trimmedLocation = data.location.trim();
		const trimmedPhotographer = data.photographer.trim();
		const parsedOrder = data.display_order.trim() !== "" ? Number(data.display_order) : null;
		return {
			...item ? {
				_method: "put",
				version: data.version ?? item.version
			} : {},
			gallery_category_id: data.gallery_category_id ? Number(data.gallery_category_id) : "",
			title: trimmedTitle,
			slug: trimmedSlug !== "" ? trimmedSlug : null,
			description: trimmedDescription !== "" ? trimmedDescription : null,
			content: data.content || null,
			event_date: data.event_date || null,
			location: trimmedLocation !== "" ? trimmedLocation : null,
			photographer: trimmedPhotographer !== "" ? trimmedPhotographer : null,
			status: data.status,
			is_featured: data.is_featured,
			display_order: parsedOrder,
			thumbnail: data.thumbnail instanceof File ? data.thumbnail : null,
			banner: data.banner instanceof File ? data.banner : null,
			remove_thumbnail: data.remove_thumbnail,
			remove_banner: data.remove_banner,
			photos: data.photos,
			videos: data.videos,
			removed_item_ids: data.removed_item_ids
		};
	});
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
// resources/js/features/admin/temple-gallery/components/TempleGalleryForm/TempleGalleryForm.tsx
function TempleGalleryForm({ item, categories, publicationStatuses, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useTempleGalleryForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(GalleryInformationSection, {
					value: form.data,
					errors: form.errors,
					categories,
					onChange: form.setData,
					clearError: (key) => form.clearErrors(key)
				}),
				/* @__PURE__ */ jsx(GalleryMediaSection, {
					value: form.data,
					existingPhotos: item?.photos ?? [],
					existingVideos: item?.videos ?? [],
					errors: form.errors,
					onChange: form.setData,
					clearError: (key) => form.clearErrors(key)
				}),
				/* @__PURE__ */ jsx(GalleryConfigurationSection, {
					value: form.data,
					errors: form.errors,
					publicationStatuses,
					onChange: form.setData,
					clearError: (key) => form.clearErrors(key)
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
export { TempleGalleryForm as t };

//# sourceMappingURL=TempleGalleryForm-BBxpnoh0.js.map