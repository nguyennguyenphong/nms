import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from "@mantine/core";
import { useEffect, useMemo, useRef, useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { IconX } from "@tabler/icons-react";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { t as DateField } from "./DateField-g4jhSUNR.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import "./DateField-ttZV8yRr.js";
import { useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/temple-abbot/components/AbbotForm/components/AbbotInformationSection.tsx
function AbbotInformationSection({ value, errors, monastics, searchMonasticsUrl, onChange }) {
	const { t } = useTranslation();
	const [remoteMonastics, setRemoteMonastics] = useState(null);
	const [monasticSearch, setMonasticSearch] = useState("");
	const [loadingMonastics, setLoadingMonastics] = useState(false);
	const abortRef = useRef(null);
	const hasSearchedRef = useRef(false);
	const monasticOptions = remoteMonastics ?? monastics;
	useEffect(() => {
		if (!searchMonasticsUrl) return;
		const trimmed = monasticSearch.trim();
		if (trimmed === "" && !hasSearchedRef.current) return;
		hasSearchedRef.current = true;
		const timer = window.setTimeout(async () => {
			abortRef.current?.abort();
			const controller = new AbortController();
			abortRef.current = controller;
			setLoadingMonastics(true);
			try {
				const url = new URL(searchMonasticsUrl, window.location.origin);
				if (trimmed !== "") url.searchParams.set("search", trimmed);
				const response = await fetch(url.toString(), {
					headers: { Accept: "application/json" },
					signal: controller.signal
				});
				if (!response.ok) return;
				const fetched = (await response.json()).data ?? [];
				setRemoteMonastics((prev) => {
					const source = prev ?? monastics;
					const selected = value.monastic_id ? source.find((option) => option.value === value.monastic_id) : void 0;
					if (selected && !fetched.some((option) => option.value === selected.value)) return [selected, ...fetched];
					return fetched;
				});
			} catch (error) {
				if (error.name !== "AbortError") console.error("Failed to search monastics:", error);
			} finally {
				if (abortRef.current === controller) setLoadingMonastics(false);
			}
		}, 300);
		return () => {
			window.clearTimeout(timer);
		};
	}, [
		monasticSearch,
		searchMonasticsUrl,
		value.monastic_id,
		monastics
	]);
	const handleMonasticChange = (nextValue) => {
		const nextId = nextValue ?? "";
		onChange("monastic_id", nextId);
		if (!nextId) {
			onChange("dharma_name", "");
			onChange("full_name", "");
			onChange("han_nom_name", "");
			onChange("lineage_sect", "");
			onChange("teacher_name", "");
			onChange("education", "");
			onChange("ordination_year", "");
			onChange("date_of_death", "");
			onChange("note", "");
			onChange("avatar", null);
			onChange("remove_avatar", false);
			return;
		}
		const prefill = monasticOptions.find((option) => option.value === nextId)?.prefill;
		if (!prefill) return;
		onChange("dharma_name", prefill.dharma_name || "");
		onChange("full_name", prefill.full_name || "");
		onChange("han_nom_name", prefill.han_nom_name || "");
		onChange("lineage_sect", prefill.lineage_sect || "");
		onChange("teacher_name", prefill.teacher_name || "");
		onChange("education", prefill.education || "");
		onChange("ordination_year", prefill.ordination_year ? `${String(prefill.ordination_year).padStart(4, "0")}-01-01` : "");
		onChange("date_of_death", prefill.date_of_death ? `${String(prefill.date_of_death).padStart(4, "0")}-01-01` : "");
		onChange("note", prefill.note || "");
		onChange("avatar", prefill.avatar ?? null);
		onChange("remove_avatar", false);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeAbbotInformation"),
		description: t("cards.templeAbbotInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(AppCombobox, {
					label: t("templeAbbot.monastic"),
					placeholder: t("templeAbbot.monasticPlaceholder"),
					data: monasticOptions,
					value: value.monastic_id || null,
					error: errors.monastic_id,
					onChange: handleMonasticChange,
					searchable: true,
					clearable: true,
					searchValue: monasticSearch,
					onSearchChange: setMonasticSearch,
					filterOptions: !searchMonasticsUrl,
					loading: loadingMonastics
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					autoFocus: true,
					required: true,
					label: t("templeAbbot.dharmaName"),
					placeholder: t("templeAbbot.dharmaNamePlaceholder"),
					maxLength: 255,
					value: value.dharma_name,
					error: errors.dharma_name,
					onChange: (event) => onChange("dharma_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					label: t("templeAbbot.fullName"),
					placeholder: t("templeAbbot.fullNamePlaceholder"),
					maxLength: 255,
					value: value.full_name,
					error: errors.full_name,
					onChange: (event) => onChange("full_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeAbbot.hanNomName"),
					placeholder: t("templeAbbot.hanNomNamePlaceholder"),
					maxLength: 150,
					value: value.han_nom_name,
					error: errors.han_nom_name,
					onChange: (event) => onChange("han_nom_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeAbbot.homeTown"),
					placeholder: t("templeAbbot.homeTownPlaceholder"),
					maxLength: 255,
					value: value.home_town,
					error: errors.home_town,
					onChange: (event) => onChange("home_town", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeAbbot.education"),
					placeholder: t("templeAbbot.educationPlaceholder"),
					maxLength: 255,
					value: value.education,
					error: errors.education,
					onChange: (event) => onChange("education", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/temple-abbot/components/AbbotForm/components/AbbotMediaContentSection.tsx
function resolveExistingUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function AbbotMediaContentSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	const objectUrl = useMemo(() => value.avatar instanceof File ? URL.createObjectURL(value.avatar) : null, [value.avatar]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	const previewUrl = value.avatar instanceof File ? objectUrl : typeof value.avatar === "string" && value.avatar.trim() !== "" ? resolveExistingUrl(value.avatar) : null;
	const handleClearAvatar = () => {
		if (typeof value.avatar === "string") onChange("remove_avatar", true);
		onChange("avatar", null);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeAbbotMediaContent"),
		description: t("cards.templeAbbotMediaContentDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [/* @__PURE__ */ jsx(Grid.Col, {
			span: 12,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "sm",
				children: [/* @__PURE__ */ jsx(AppDropzone, {
					value: value.avatar instanceof File ? [value.avatar] : [],
					onChange: (files) => {
						const nextFile = files[0] ?? null;
						onChange("avatar", nextFile);
						if (nextFile) onChange("remove_avatar", false);
					},
					accept: APP_DROPZONE_PRESETS.image.accept,
					maxSize: 2097152,
					maxFiles: 1,
					maxTotalSize: 2097152,
					multiple: false,
					label: t("templeAbbot.avatar"),
					description: t("templeAbbot.avatarDescription"),
					error: errors.avatar,
					showFileList: false
				}), previewUrl && /* @__PURE__ */ jsxs(Box, {
					className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
					children: [/* @__PURE__ */ jsx(Image, {
						src: previewUrl,
						alt: t("templeAbbot.avatar"),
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
							children: value.avatar instanceof File ? value.avatar.name : value.avatar
						}), /* @__PURE__ */ jsx(AppTooltip, {
							label: t("actions.delete"),
							position: "top",
							withArrow: true,
							children: /* @__PURE__ */ jsx(ActionIcon, {
								variant: "light",
								color: "red",
								size: "sm",
								radius: "xl",
								"aria-label": `${t("actions.delete")} ${t("templeAbbot.avatar")}`,
								onClick: handleClearAvatar,
								children: /* @__PURE__ */ jsx(IconX, { size: 14 })
							})
						})]
					})]
				})]
			})
		}), /* @__PURE__ */ jsx(Grid.Col, {
			span: 12,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [/* @__PURE__ */ jsx(TinyMCEEditor, {
					label: t("templeAbbot.achievements"),
					placeholder: t("templeAbbot.achievementsPlaceholder"),
					value: value.achievements,
					onChange: (nextValue) => onChange("achievements", nextValue),
					error: errors.achievements,
					toolbar: "standard",
					minHeight: 260,
					uploadContext: "temple-abbots"
				}), /* @__PURE__ */ jsx(TinyMCEEditor, {
					label: t("templeAbbot.note"),
					placeholder: t("templeAbbot.notePlaceholder"),
					value: value.note,
					onChange: (nextValue) => onChange("note", nextValue),
					error: errors.note,
					toolbar: "full",
					minHeight: 320,
					uploadContext: "temple-abbots"
				})]
			})
		})] })
	});
}
// resources/js/features/admin/temple-abbot/components/AbbotForm/components/AbbotSettingsSection.tsx
function AbbotSettingsSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeAbbotSettings"),
		description: t("cards.templeAbbotSettingsDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(Grid, { children: /* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(NumberField, {
					label: t("templeAbbot.displayOrder"),
					min: 1,
					max: 9998,
					allowDecimal: false,
					value: value.display_order,
					error: errors.display_order,
					onChange: (nextValue) => onChange("display_order", typeof nextValue === "number" ? nextValue : "")
				})
			}) }), /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("templeAbbot.isCurrent"),
						description: t("templeAbbot.isCurrentDescription"),
						checked: value.is_current,
						error: errors.is_current,
						onChange: (event) => onChange("is_current", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("templeAbbot.isPublished"),
						description: t("templeAbbot.isPublishedDescription"),
						checked: value.is_published,
						error: errors.is_published,
						onChange: (event) => onChange("is_published", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("templeAbbot.status"),
						description: t("templeAbbot.statusDescription"),
						checked: value.status,
						error: errors.status,
						onChange: (event) => onChange("status", event.currentTarget.checked)
					})
				})
			] })]
		})
	});
}
// resources/js/features/admin/temple-abbot/components/AbbotForm/components/AbbotTenureSection.tsx
function AbbotTenureSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	const minYearDate = new Date(1800, 0, 1);
	const maxYearDate = /* @__PURE__ */ new Date();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeAbbotTenure"),
		description: t("cards.templeAbbotTenureDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "year",
					required: true,
					clearable: true,
					label: t("templeAbbot.dateOfBirth"),
					placeholder: t("templeAbbot.dateOfBirthPlaceholder"),
					value: value.date_of_birth || null,
					error: errors.date_of_birth,
					yearPickerProps: {
						minDate: minYearDate,
						maxDate: maxYearDate
					},
					onChange: (nextValue) => onChange("date_of_birth", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "year",
					clearable: true,
					label: t("templeAbbot.ordinationYear"),
					placeholder: t("templeAbbot.ordinationYearPlaceholder"),
					value: value.ordination_year || null,
					error: errors.ordination_year,
					yearPickerProps: {
						minDate: minYearDate,
						maxDate: maxYearDate
					},
					onChange: (nextValue) => onChange("ordination_year", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "year",
					clearable: true,
					label: t("templeAbbot.dateOfDeath"),
					placeholder: t("templeAbbot.dateOfDeathPlaceholder"),
					value: value.date_of_death || null,
					error: errors.date_of_death,
					yearPickerProps: {
						minDate: minYearDate,
						maxDate: maxYearDate
					},
					onChange: (nextValue) => onChange("date_of_death", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeAbbot.tenure"),
					placeholder: t("templeAbbot.tenurePlaceholder"),
					maxLength: 255,
					value: value.tenure,
					error: errors.tenure,
					onChange: (event) => onChange("tenure", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "year",
					clearable: true,
					label: t("templeAbbot.tenureStartYear"),
					placeholder: t("templeAbbot.tenureStartYearPlaceholder"),
					value: value.tenure_start_year || null,
					error: errors.tenure_start_year,
					yearPickerProps: {
						minDate: minYearDate,
						maxDate: maxYearDate
					},
					onChange: (nextValue) => onChange("tenure_start_year", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "year",
					clearable: true,
					label: t("templeAbbot.tenureEndYear"),
					placeholder: t("templeAbbot.tenureEndYearPlaceholder"),
					value: value.tenure_end_year || null,
					error: errors.tenure_end_year,
					yearPickerProps: {
						minDate: minYearDate,
						maxDate: maxYearDate
					},
					onChange: (nextValue) => onChange("tenure_end_year", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeAbbot.lineageSect"),
					placeholder: t("templeAbbot.lineageSectPlaceholder"),
					maxLength: 150,
					value: value.lineage_sect,
					error: errors.lineage_sect,
					onChange: (event) => onChange("lineage_sect", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("templeAbbot.teacherName"),
					placeholder: t("templeAbbot.teacherNamePlaceholder"),
					maxLength: 255,
					value: value.teacher_name,
					error: errors.teacher_name,
					onChange: (event) => onChange("teacher_name", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/temple-abbot/components/AbbotForm/utils/getAbbotFormData.ts
function formatYearInput(year) {
	if (!year) return "";
	return `${String(year).padStart(4, "0")}-01-01`;
}
function parseYearOutput(value) {
	if (!value) return null;
	const parsed = Number.parseInt(value.slice(0, 4), 10);
	return Number.isNaN(parsed) ? null : parsed;
}
function getAbbotFormData(item) {
	return {
		dharma_name: item?.dharma_name ?? "",
		full_name: item?.full_name ?? "",
		han_nom_name: item?.han_nom_name ?? "",
		monastic_id: item?.monastic_id ? String(item.monastic_id) : "",
		home_town: item?.home_town ?? "",
		education: item?.education ?? "",
		date_of_birth: formatYearInput(item?.date_of_birth),
		ordination_year: formatYearInput(item?.ordination_year),
		date_of_death: formatYearInput(item?.date_of_death),
		tenure: item?.tenure ?? "",
		tenure_start_year: formatYearInput(item?.tenure_start_year),
		tenure_end_year: formatYearInput(item?.tenure_end_year),
		lineage_sect: item?.lineage_sect ?? "",
		teacher_name: item?.teacher_name ?? "",
		avatar: item?.avatar_abbot ?? item?.avatar ?? null,
		remove_avatar: false,
		achievements: item?.achievements ?? "",
		note: item?.note ?? "",
		display_order: item?.display_order ?? 1,
		is_current: item?.is_current ?? false,
		is_published: item?.is_published ?? true,
		status: item?.status ?? true,
		version: item?.version ?? 1
	};
}
function serializeAbbotFormData(data, isUpdate) {
	const payload = {
		dharma_name: data.dharma_name,
		full_name: data.full_name,
		han_nom_name: data.han_nom_name || null,
		monastic_id: data.monastic_id ? Number(data.monastic_id) : null,
		home_town: data.home_town || null,
		education: data.education || null,
		date_of_birth: parseYearOutput(data.date_of_birth),
		ordination_year: parseYearOutput(data.ordination_year),
		date_of_death: parseYearOutput(data.date_of_death),
		tenure: data.tenure,
		tenure_start_year: parseYearOutput(data.tenure_start_year),
		tenure_end_year: parseYearOutput(data.tenure_end_year),
		lineage_sect: data.lineage_sect || null,
		teacher_name: data.teacher_name || null,
		avatar: data.avatar instanceof File ? data.avatar : typeof data.avatar === "string" && data.avatar.trim() !== "" && !data.remove_avatar ? data.avatar : null,
		remove_avatar: data.remove_avatar ? 1 : 0,
		achievements: data.achievements || null,
		note: data.note || null,
		display_order: data.display_order === "" ? null : data.display_order,
		is_current: data.is_current ? 1 : 0,
		is_published: data.is_published ? 1 : 0,
		status: data.status ? 1 : 0
	};
	if (isUpdate) {
		payload._method = "put";
		payload.version = data.version;
	}
	return payload;
}
// resources/js/features/admin/temple-abbot/components/AbbotForm/hooks/useAbbotForm.ts
function useAbbotForm({ item, actionUrl }) {
	const form = useForm(getAbbotFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeAbbotFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getAbbotFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		item?.avatar_abbot,
		item?.avatar,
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
// resources/js/features/admin/temple-abbot/components/AbbotForm/AbbotForm.tsx
function AbbotForm({ item, monastics, indexUrl, actionUrl, deleteUrl, searchMonasticsUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useAbbotForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(AbbotInformationSection, {
					value: form.data,
					errors: form.errors,
					monastics,
					searchMonasticsUrl,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AbbotTenureSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AbbotMediaContentSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AbbotSettingsSection, {
					value: form.data,
					errors: form.errors,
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
export { AbbotForm as t };

//# sourceMappingURL=AbbotForm-CuAhhVIj.js.map