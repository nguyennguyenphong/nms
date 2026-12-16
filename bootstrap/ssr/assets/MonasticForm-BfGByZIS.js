import { ActionIcon, Box, Grid, Group, Image, Stack, Text } from "@mantine/core";
import { useEffect, useMemo, useRef, useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as SectionCard, o as SelectField } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import "./DateField-TlxVeqrN.js";
import { IconX } from "@tabler/icons-react";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-rUZNBBTT.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { t as DateField } from "./DateField-B8tJzMPV.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { useForm } from "@inertiajs/react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/monastic/components/MonasticForm/components/MonasticInformationSection.tsx
function MonasticInformationSection({ value, errors, users, genders, monasticId, searchUsersUrl, onChange }) {
	const { t } = useTranslation();
	const [remoteUsers, setRemoteUsers] = useState(null);
	const [userSearch, setUserSearch] = useState("");
	const [loadingUsers, setLoadingUsers] = useState(false);
	const abortRef = useRef(null);
	const hasSearchedRef = useRef(false);
	const userOptions = remoteUsers ?? users;
	useEffect(() => {
		if (!searchUsersUrl) return;
		const trimmed = userSearch.trim();
		if (trimmed === "" && !hasSearchedRef.current) return;
		hasSearchedRef.current = true;
		const timer = window.setTimeout(async () => {
			abortRef.current?.abort();
			const controller = new AbortController();
			abortRef.current = controller;
			setLoadingUsers(true);
			try {
				const url = new URL(searchUsersUrl, window.location.origin);
				if (trimmed !== "") url.searchParams.set("search", trimmed);
				if (monasticId) url.searchParams.set("excludeMonasticId", String(monasticId));
				const response = await fetch(url.toString(), {
					headers: { Accept: "application/json" },
					signal: controller.signal
				});
				if (!response.ok) return;
				const fetched = (await response.json()).data ?? [];
				setRemoteUsers((prev) => {
					const source = prev ?? users;
					const selected = value.user_id ? source.find((option) => option.value === value.user_id) : void 0;
					if (selected && !fetched.some((option) => option.value === selected.value)) return [selected, ...fetched];
					return fetched;
				});
			} catch (error) {
				if (error.name !== "AbortError") console.error("Failed to search users:", error);
			} finally {
				if (abortRef.current === controller) setLoadingUsers(false);
			}
		}, 300);
		return () => {
			window.clearTimeout(timer);
		};
	}, [
		userSearch,
		searchUsersUrl,
		monasticId,
		value.user_id,
		users
	]);
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.monasticInformation"),
		description: t("cards.monasticInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					autoFocus: true,
					required: true,
					label: t("monastic.dharmaName"),
					placeholder: t("monastic.dharmaNamePlaceholder"),
					maxLength: 100,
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
					label: t("monastic.fullName"),
					placeholder: t("monastic.fullNamePlaceholder"),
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
					label: t("monastic.hanNomName"),
					placeholder: t("monastic.hanNomNamePlaceholder"),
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
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					label: t("monastic.gender"),
					placeholder: t("monastic.genderPlaceholder"),
					data: genders,
					value: value.gender || null,
					error: errors.gender,
					onChange: (nextValue) => onChange("gender", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(AppCombobox, {
					required: true,
					label: t("monastic.userAccount"),
					placeholder: t("monastic.userAccountPlaceholder"),
					data: userOptions,
					value: value.user_id || null,
					error: errors.user_id,
					onChange: (nextValue) => onChange("user_id", nextValue ?? ""),
					searchable: true,
					searchValue: userSearch,
					onSearchChange: setUserSearch,
					filterOptions: !searchUsersUrl,
					loading: loadingUsers
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("monastic.rankTitle"),
					placeholder: t("monastic.rankTitlePlaceholder"),
					maxLength: 150,
					value: value.rank_title,
					error: errors.rank_title,
					onChange: (event) => onChange("rank_title", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("monastic.roleAtTemple"),
					placeholder: t("monastic.roleAtTemplePlaceholder"),
					maxLength: 150,
					value: value.role_at_temple,
					error: errors.role_at_temple,
					onChange: (event) => onChange("role_at_temple", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/monastic/components/MonasticForm/components/MonasticLineageSection.tsx
function MonasticLineageSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.monasticLineage"),
		description: t("cards.monasticLineageDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("monastic.lineageSect"),
					placeholder: t("monastic.lineageSectPlaceholder"),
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
					label: t("monastic.teacherName"),
					placeholder: t("monastic.teacherNamePlaceholder"),
					maxLength: 255,
					value: value.teacher_name,
					error: errors.teacher_name,
					onChange: (event) => onChange("teacher_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("monastic.educationLevel"),
					placeholder: t("monastic.educationLevelPlaceholder"),
					maxLength: 500,
					value: value.education_level,
					error: errors.education_level,
					onChange: (event) => onChange("education_level", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "date",
					clearable: true,
					label: t("monastic.ordinationDate"),
					placeholder: t("monastic.ordinationDatePlaceholder"),
					value: value.ordination_date || null,
					error: errors.ordination_date,
					datePickerProps: { maxDate: /* @__PURE__ */ new Date() },
					onChange: (nextValue) => onChange("ordination_date", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "date",
					clearable: true,
					label: t("monastic.preceptDate"),
					placeholder: t("monastic.preceptDatePlaceholder"),
					value: value.precept_date || null,
					error: errors.precept_date,
					datePickerProps: { maxDate: /* @__PURE__ */ new Date() },
					onChange: (nextValue) => onChange("precept_date", nextValue ?? "")
				})
			})
		] })
	});
}
// resources/js/features/admin/monastic/components/MonasticForm/components/MonasticMediaBioSection.tsx
function resolveExistingUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function MonasticMediaBioSection({ value, errors, onChange }) {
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
		title: t("cards.monasticMediaBio"),
		description: t("cards.monasticMediaBioDescription"),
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
					label: t("monastic.avatar"),
					description: t("monastic.avatarDescription"),
					error: errors.avatar,
					showFileList: false
				}), previewUrl && /* @__PURE__ */ jsxs(Box, {
					className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
					children: [/* @__PURE__ */ jsx(Image, {
						src: previewUrl,
						alt: t("monastic.avatar"),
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
								"aria-label": `${t("actions.delete")} ${t("monastic.avatar")}`,
								onClick: handleClearAvatar,
								children: /* @__PURE__ */ jsx(IconX, { size: 14 })
							})
						})]
					})]
				})]
			})
		}), /* @__PURE__ */ jsx(Grid.Col, {
			span: 12,
			children: /* @__PURE__ */ jsx(TinyMCEEditor, {
				label: t("monastic.biography"),
				placeholder: t("monastic.biographyPlaceholder"),
				value: value.biography,
				onChange: (nextValue) => onChange("biography", nextValue),
				error: errors.biography,
				toolbar: "full",
				minHeight: 380,
				uploadContext: "monastics"
			})
		})] })
	});
}
// resources/js/features/admin/monastic/components/MonasticForm/components/MonasticSettingsSection.tsx
function MonasticSettingsSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.monasticSettings"),
		description: t("cards.monasticSettingsDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(Grid, { children: /* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(NumberField, {
					required: true,
					label: t("monastic.displayOrder"),
					min: 1,
					allowDecimal: false,
					value: value.display_order,
					error: errors.display_order,
					onChange: (nextValue) => onChange("display_order", typeof nextValue === "number" ? nextValue : "")
				})
			}) }), /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("monastic.isCurrent"),
						description: t("monastic.isCurrentDescription"),
						checked: value.is_current,
						error: errors.is_current,
						onChange: (event) => onChange("is_current", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("monastic.isPublished"),
						description: t("monastic.isPublishedDescription"),
						checked: value.is_published,
						error: errors.is_published,
						onChange: (event) => onChange("is_published", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("monastic.isDeceased"),
						description: t("monastic.isDeceasedDescription"),
						checked: value.is_deceased,
						error: errors.is_deceased,
						onChange: (event) => {
							const checked = event.currentTarget.checked;
							onChange("is_deceased", checked);
							if (!checked) onChange("date_of_death", "");
						}
					})
				}),
				value.is_deceased && /* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "year",
						clearable: true,
						label: t("monastic.dateOfDeath"),
						placeholder: t("monastic.dateOfDeathPlaceholder"),
						value: value.date_of_death || null,
						error: errors.date_of_death,
						yearPickerProps: { maxDate: /* @__PURE__ */ new Date() },
						onChange: (nextValue) => onChange("date_of_death", nextValue ?? "")
					})
				})
			] })]
		})
	});
}
// resources/js/features/admin/monastic/components/MonasticForm/utils/getMonasticFormData.ts
function formatDateInput(value) {
	if (!value) return "";
	return value.slice(0, 10);
}
function formatYearInput(year) {
	if (!year) return "";
	return `${String(year).padStart(4, "0")}-01-01`;
}
function parseYearOutput(value) {
	if (!value) return null;
	const parsed = Number.parseInt(value.slice(0, 4), 10);
	return Number.isNaN(parsed) ? null : parsed;
}
function getMonasticFormData(item) {
	return {
		user_id: item?.user_id ? String(item.user_id) : "",
		dharma_name: item?.dharma_name ?? "",
		full_name: item?.full_name ?? "",
		han_nom_name: item?.han_nom_name ?? "",
		lineage_sect: item?.lineage_sect ?? "",
		teacher_name: item?.teacher_name ?? "",
		gender: item?.gender ?? "male",
		role_at_temple: item?.role_at_temple ?? "",
		rank_title: item?.rank_title ?? "",
		education_level: item?.education_level ?? "",
		ordination_date: formatDateInput(item?.ordination_date),
		precept_date: formatDateInput(item?.precept_date),
		display_order: item?.display_order ?? 1,
		is_current: item?.is_current ?? true,
		is_published: item?.is_published ?? true,
		is_deceased: item?.is_deceased ?? false,
		date_of_death: formatYearInput(item?.date_of_death),
		avatar: item?.avatar ?? null,
		remove_avatar: false,
		biography: item?.biography ?? "",
		version: item?.version ?? 1
	};
}
function serializeMonasticFormData(data, isUpdate) {
	const payload = {
		user_id: data.user_id ? Number(data.user_id) : null,
		dharma_name: data.dharma_name,
		full_name: data.full_name || null,
		han_nom_name: data.han_nom_name || null,
		lineage_sect: data.lineage_sect || null,
		teacher_name: data.teacher_name || null,
		gender: data.gender,
		role_at_temple: data.role_at_temple || null,
		rank_title: data.rank_title || null,
		education_level: data.education_level || null,
		ordination_date: data.ordination_date || null,
		precept_date: data.precept_date || null,
		display_order: data.display_order === "" ? 1 : data.display_order,
		is_current: data.is_current ? 1 : 0,
		is_published: data.is_published ? 1 : 0,
		is_deceased: data.is_deceased ? 1 : 0,
		date_of_death: data.is_deceased ? parseYearOutput(data.date_of_death) : null,
		avatar: data.avatar instanceof File ? data.avatar : null,
		remove_avatar: data.remove_avatar ? 1 : 0,
		biography: data.biography || null
	};
	if (isUpdate) {
		payload._method = "put";
		payload.version = data.version;
	}
	return payload;
}
// resources/js/features/admin/monastic/components/MonasticForm/hooks/useMonasticForm.ts
function useMonasticForm({ item, actionUrl }) {
	const form = useForm(getMonasticFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeMonasticFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getMonasticFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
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
// resources/js/features/admin/monastic/components/MonasticForm/MonasticForm.tsx
function MonasticForm({ item, users, genders, indexUrl, actionUrl, deleteUrl, searchUsersUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useMonasticForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(MonasticInformationSection, {
					value: form.data,
					errors: form.errors,
					users,
					genders,
					monasticId: item?.id,
					searchUsersUrl,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(MonasticLineageSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(MonasticMediaBioSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(MonasticSettingsSection, {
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
export { MonasticForm as t };

//# sourceMappingURL=MonasticForm-BfGByZIS.js.map