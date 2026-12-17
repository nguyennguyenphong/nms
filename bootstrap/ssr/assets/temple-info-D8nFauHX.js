import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import "./DateField-ttZV8yRr.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { t as DateField } from "./DateField-g4jhSUNR.js";
import { IconX } from "@tabler/icons-react";
import { useEffect, useMemo, useRef } from "react";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { i as AppTooltip, n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/temple-info/components/TempleInfoForm/components/TempleContactSection.tsx
function TempleContactSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeContact"),
		description: t("cards.templeContactDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					label: t("templeInfo.phone"),
					placeholder: t("templeInfo.phonePlaceholder"),
					maxLength: 15,
					value: value.phone,
					error: errors.phone,
					onChange: (event) => onChange("phone", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					type: "email",
					label: t("templeInfo.email"),
					placeholder: t("templeInfo.emailPlaceholder"),
					maxLength: 100,
					value: value.email,
					error: errors.email,
					onChange: (event) => onChange("email", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					label: t("templeInfo.contactPerson"),
					placeholder: t("templeInfo.contactPersonPlaceholder"),
					maxLength: 255,
					value: value.contact_person,
					error: errors.contact_person,
					onChange: (event) => onChange("contact_person", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.facebookUrl"),
					placeholder: t("templeInfo.facebookUrlPlaceholder"),
					maxLength: 255,
					value: value.facebook_url,
					error: errors.facebook_url,
					onChange: (event) => onChange("facebook_url", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.youtubeUrl"),
					placeholder: t("templeInfo.youtubeUrlPlaceholder"),
					maxLength: 255,
					value: value.youtube_url,
					error: errors.youtube_url,
					onChange: (event) => onChange("youtube_url", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.tiktokUrl"),
					placeholder: t("templeInfo.tiktokUrlPlaceholder"),
					maxLength: 255,
					value: value.tiktok_url,
					error: errors.tiktok_url,
					onChange: (event) => onChange("tiktok_url", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.zaloUrl"),
					placeholder: t("templeInfo.zaloUrlPlaceholder"),
					maxLength: 255,
					value: value.zalo_url,
					error: errors.zalo_url,
					onChange: (event) => onChange("zalo_url", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/temple-info/components/TempleInfoForm/components/TempleInformationSection.tsx
function TempleInformationSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeInformation"),
		description: t("cards.templeInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(TextField, {
						autoFocus: true,
						required: true,
						label: t("templeInfo.name"),
						placeholder: t("templeInfo.namePlaceholder"),
						maxLength: 255,
						value: value.name,
						error: errors.name,
						onChange: (event) => onChange("name", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(TextField, {
						required: true,
						label: t("templeInfo.slogan"),
						placeholder: t("templeInfo.sloganPlaceholder"),
						maxLength: 200,
						value: value.slogan,
						error: errors.slogan,
						onChange: (event) => onChange("slogan", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						required: true,
						label: t("templeInfo.address"),
						placeholder: t("templeInfo.addressPlaceholder"),
						maxLength: 500,
						value: value.address,
						error: errors.address,
						onChange: (event) => onChange("address", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "year",
						required: true,
						clearable: true,
						label: t("templeInfo.foundingYear"),
						placeholder: t("templeInfo.foundingYearPlaceholder"),
						value: value.founding_year || null,
						error: errors.founding_year,
						yearPickerProps: { maxDate: /* @__PURE__ */ new Date() },
						onChange: (nextValue) => onChange("founding_year", nextValue ?? "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "time",
						required: true,
						clearable: true,
						label: t("templeInfo.openHours"),
						value: value.open_hours || null,
						error: errors.open_hours,
						onChange: (nextValue) => onChange("open_hours", nextValue ?? "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "time",
						required: true,
						clearable: true,
						label: t("templeInfo.closeHours"),
						value: value.close_hours || null,
						error: errors.close_hours,
						onChange: (nextValue) => onChange("close_hours", nextValue ?? "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("templeInfo.description"),
						placeholder: t("templeInfo.descriptionPlaceholder"),
						maxLength: 2e3,
						rows: 3,
						value: value.description,
						error: errors.description,
						onChange: (event) => onChange("description", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						required: true,
						label: t("templeInfo.history"),
						description: t("templeInfo.historyHint"),
						placeholder: t("templeInfo.historyPlaceholder"),
						value: value.history,
						onChange: (nextValue) => onChange("history", nextValue),
						error: errors.history,
						toolbar: "full",
						numberImage: 2,
						minHeight: 420,
						uploadContext: "temple-info"
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-info/components/TempleInfoForm/components/TempleMediaMapSection.tsx
function resolveExistingUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function TempleMediaMapSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	const objectUrl = useMemo(() => value.logo instanceof File ? URL.createObjectURL(value.logo) : null, [value.logo]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	const previewUrl = value.logo instanceof File ? objectUrl : typeof value.logo === "string" && value.logo.trim() !== "" ? resolveExistingUrl(value.logo) : null;
	const handleClearLogo = () => {
		if (typeof value.logo === "string") onChange("remove_logo", true);
		onChange("logo", null);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeMediaMap"),
		description: t("cards.templeMediaMapDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [/* @__PURE__ */ jsx(Grid.Col, {
			span: 12,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "sm",
				children: [/* @__PURE__ */ jsx(AppDropzone, {
					value: value.logo instanceof File ? [value.logo] : [],
					onChange: (files) => {
						const nextFile = files[0] ?? null;
						onChange("logo", nextFile);
						if (nextFile) onChange("remove_logo", false);
					},
					accept: APP_DROPZONE_PRESETS.image.accept,
					maxSize: 2097152,
					maxFiles: 1,
					maxTotalSize: 2097152,
					multiple: false,
					withAsterisk: true,
					label: t("templeInfo.logo"),
					description: t("templeInfo.logoDescription"),
					error: errors.logo,
					showFileList: false
				}), previewUrl && /* @__PURE__ */ jsxs(Box, {
					className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
					children: [/* @__PURE__ */ jsx(Image, {
						src: previewUrl,
						alt: t("templeInfo.logo"),
						radius: "md",
						h: 160,
						w: "100%",
						fit: "contain"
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
							children: value.logo instanceof File ? value.logo.name : value.logo
						}), /* @__PURE__ */ jsx(AppTooltip, {
							label: t("actions.delete"),
							position: "top",
							withArrow: true,
							children: /* @__PURE__ */ jsx(ActionIcon, {
								variant: "light",
								color: "red",
								size: "sm",
								radius: "xl",
								"aria-label": `${t("actions.delete")} ${t("templeInfo.logo")}`,
								onClick: handleClearLogo,
								children: /* @__PURE__ */ jsx(IconX, { size: 14 })
							})
						})]
					})]
				})]
			})
		}), /* @__PURE__ */ jsx(Grid.Col, {
			span: 12,
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						required: true,
						label: t("templeInfo.mapEmbedded"),
						placeholder: t("templeInfo.mapEmbeddedPlaceholder"),
						rows: 4,
						value: value.map_embedded,
						error: errors.map_embedded,
						onChange: (event) => onChange("map_embedded", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("templeInfo.mapLatitude"),
						placeholder: t("templeInfo.mapLatitudePlaceholder"),
						min: -90,
						max: 90,
						decimalScale: 15,
						value: value.map_latitude,
						error: errors.map_latitude,
						onChange: (nextValue) => onChange("map_latitude", typeof nextValue === "number" ? nextValue : "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("templeInfo.mapLongitude"),
						placeholder: t("templeInfo.mapLongitudePlaceholder"),
						min: -180,
						max: 180,
						decimalScale: 15,
						value: value.map_longitude,
						error: errors.map_longitude,
						onChange: (nextValue) => onChange("map_longitude", typeof nextValue === "number" ? nextValue : "")
					})
				})
			] })
		})] })
	});
}
// resources/js/features/admin/temple-info/components/TempleInfoForm/components/TempleOrientationBankSection.tsx
function TempleOrientationBankSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeOrientationBank"),
		description: t("cards.templeOrientationBankDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.futureDirectionTitle"),
					placeholder: t("templeInfo.futureDirectionTitlePlaceholder"),
					maxLength: 255,
					value: value.future_direction_title,
					error: errors.future_direction_title,
					onChange: (event) => onChange("future_direction_title", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.orientationSlogan"),
					placeholder: t("templeInfo.orientationSloganPlaceholder"),
					maxLength: 255,
					value: value.orientation_slogan,
					error: errors.orientation_slogan,
					onChange: (event) => onChange("orientation_slogan", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("templeInfo.orientationContent"),
					placeholder: t("templeInfo.orientationContentPlaceholder"),
					rows: 3,
					value: value.orientation_content,
					error: errors.orientation_content,
					onChange: (event) => onChange("orientation_content", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.bankName"),
					placeholder: t("templeInfo.bankNamePlaceholder"),
					maxLength: 255,
					value: value.bank_name,
					error: errors.bank_name,
					onChange: (event) => onChange("bank_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.bankAccountNumber"),
					placeholder: t("templeInfo.bankAccountNumberPlaceholder"),
					maxLength: 50,
					value: value.bank_account_number,
					error: errors.bank_account_number,
					onChange: (event) => onChange("bank_account_number", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.bankAccountName"),
					placeholder: t("templeInfo.bankAccountNamePlaceholder"),
					maxLength: 255,
					value: value.bank_account_name,
					error: errors.bank_account_name,
					onChange: (event) => onChange("bank_account_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeInfo.taxCode"),
					placeholder: t("templeInfo.taxCodePlaceholder"),
					maxLength: 50,
					value: value.tax_code,
					error: errors.tax_code,
					onChange: (event) => onChange("tax_code", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/temple-info/components/TempleInfoForm/utils/getTempleInfoFormData.ts
function formatTimeInput(value) {
	if (!value) return "";
	return value.slice(0, 5);
}
function formatFoundingYearInput(year) {
	if (!year) return "";
	return `${String(year).padStart(4, "0")}-01-01`;
}
function parseFoundingYearOutput(value) {
	if (!value) return null;
	const parsed = Number.parseInt(value.slice(0, 4), 10);
	return Number.isNaN(parsed) ? null : parsed;
}
function getTempleInfoFormData(item) {
	return {
		name: item?.name ?? "",
		address: item?.address ?? "",
		founding_year: formatFoundingYearInput(item?.founding_year),
		slogan: item?.slogan ?? "",
		open_hours: formatTimeInput(item?.open_hours),
		close_hours: formatTimeInput(item?.close_hours),
		description: item?.description ?? "",
		history: item?.history ?? "",
		phone: item?.phone ?? "",
		email: item?.email ?? "",
		contact_person: item?.contact_person ?? "",
		facebook_url: item?.facebook_url ?? "",
		youtube_url: item?.youtube_url ?? "",
		tiktok_url: item?.tiktok_url ?? "",
		zalo_url: item?.zalo_url ?? "",
		logo: item?.logo ?? null,
		remove_logo: false,
		map_embedded: item?.map_embedded ?? "<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.5355964225587!2d105.18647127530568!3d9.014807889210685!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31a15044de510473%3A0x43d77db0e45ef4de!2zQ2jDuWEgTG9uZyBLaMOhbmg!5e0!3m2!1svi!2s!4v1797316062240!5m2!1svi!2s\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"strict-origin-when-cross-origin\"></iframe>",
		map_latitude: item?.map_latitude ?? 9.015035709845924,
		map_longitude: item?.map_longitude ?? 105.18906765351588,
		future_direction_title: item?.future_direction_title ?? "",
		orientation_slogan: item?.orientation_slogan ?? "",
		orientation_content: item?.orientation_content ?? "",
		bank_account_name: item?.bank_account_name ?? "",
		bank_account_number: item?.bank_account_number ?? "",
		bank_name: item?.bank_name ?? "",
		tax_code: item?.tax_code ?? "",
		version: item?.version ?? 1
	};
}
function serializeTempleInfoFormData(data, isUpdate) {
	const payload = {
		name: data.name,
		address: data.address,
		founding_year: parseFoundingYearOutput(data.founding_year),
		slogan: data.slogan,
		open_hours: data.open_hours,
		close_hours: data.close_hours,
		description: data.description,
		history: data.history,
		phone: data.phone,
		email: data.email,
		contact_person: data.contact_person,
		facebook_url: data.facebook_url || null,
		youtube_url: data.youtube_url || null,
		tiktok_url: data.tiktok_url || null,
		zalo_url: data.zalo_url || null,
		logo: data.logo instanceof File ? data.logo : null,
		remove_logo: data.remove_logo ? 1 : 0,
		map_embedded: data.map_embedded,
		map_latitude: data.map_latitude === "" ? null : data.map_latitude,
		map_longitude: data.map_longitude === "" ? null : data.map_longitude,
		future_direction_title: data.future_direction_title,
		orientation_slogan: data.orientation_slogan,
		orientation_content: data.orientation_content,
		bank_account_name: data.bank_account_name,
		bank_account_number: data.bank_account_number,
		bank_name: data.bank_name,
		tax_code: data.tax_code
	};
	if (isUpdate) {
		payload._method = "put";
		payload.version = data.version;
	}
	return payload;
}
// resources/js/features/admin/temple-info/components/TempleInfoForm/hooks/useTempleInfoForm.ts
function useTempleInfoForm({ item, actionUrl }) {
	const form = useForm(getTempleInfoFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeTempleInfoFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getTempleInfoFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		item?.logo,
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
// resources/js/features/admin/temple-info/components/TempleInfoForm/TempleInfoForm.tsx
function TempleInfoForm({ item, actionUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useTempleInfoForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(TempleInformationSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(TempleContactSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(TempleMediaMapSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(TempleOrientationBankSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: false,
					delete: false,
					save: {
						loading: form.processing,
						label: t("actions.save")
					},
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		})
	});
}
// resources/js/pages/admin/temple-info/index.tsx
function TempleInfoIndex({ item, urls }) {
	const { t } = useTranslation();
	const actionUrl = item && urls.update ? urls.update : urls.store;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.templeInformation"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeInfoTitle"),
				description: t("pageHeader.templeInfoDescription"),
				breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeInfo") }]
			}), /* @__PURE__ */ jsx(TempleInfoForm, {
				item,
				actionUrl
			})]
		})
	});
}
export { TempleInfoIndex as default };

//# sourceMappingURL=temple-info-D8nFauHX.js.map