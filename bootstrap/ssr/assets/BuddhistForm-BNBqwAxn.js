import { router, useForm } from "@inertiajs/react";
import { Anchor, Grid, Group, Stack, TagsInput } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { a as AppText, n as SelectField, o as SectionCard, s as Icon } from "./LanguageSwitcher-wRLP_ofT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { useEffect, useRef, useState } from "react";
import { t as AppCombobox } from "./AppCombobox-BEn1M5sQ.js";
import { t as DateField } from "./DateField-B8tJzMPV.js";
import "./DateField-TlxVeqrN.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as AppActions } from "./AppActions-BOWreGpq.js";
// resources/js/features/admin/buddhist/components/BuddhistForm/components/BuddhistContactSkillsSection.tsx
function BuddhistContactSkillsSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.buddhistContactSkills"),
		description: t("cards.buddhistContactSkillsDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.city"),
					placeholder: t("buddhist.cityPlaceholder"),
					maxLength: 100,
					value: value.city,
					error: errors.city,
					onChange: (event) => onChange("city", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.ward"),
					placeholder: t("buddhist.wardPlaceholder"),
					maxLength: 100,
					value: value.ward,
					error: errors.ward,
					onChange: (event) => onChange("ward", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("buddhist.address"),
					placeholder: t("buddhist.addressPlaceholder"),
					maxLength: 2e3,
					rows: 2,
					value: value.address,
					error: errors.address,
					onChange: (event) => onChange("address", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.occupation"),
					placeholder: t("buddhist.occupationPlaceholder"),
					maxLength: 255,
					value: value.occupation,
					error: errors.occupation,
					onChange: (event) => onChange("occupation", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.educationLevel"),
					placeholder: t("buddhist.educationLevelPlaceholder"),
					maxLength: 100,
					value: value.education_level,
					error: errors.education_level,
					onChange: (event) => onChange("education_level", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TagsInput, {
					label: t("buddhist.volunteerSkills"),
					placeholder: t("buddhist.volunteerSkillsPlaceholder"),
					value: value.volunteer_skills,
					error: errors.volunteer_skills,
					clearable: true,
					onChange: (nextValue) => onChange("volunteer_skills", nextValue)
				})
			})
		] })
	});
}
// resources/js/features/admin/buddhist/components/BuddhistForm/components/BuddhistInformationSection.tsx
function BuddhistInformationSection({ value, errors, users, genders, buddhistId, searchUsersUrl, onChange }) {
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
				if (value.user_id) url.searchParams.set("selectedUserId", value.user_id);
				if (buddhistId) url.searchParams.set("excludeBuddhistId", String(buddhistId));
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
		buddhistId,
		users,
		value.user_id
	]);
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.buddhistInformation"),
		description: t("cards.buddhistInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					autoFocus: true,
					required: true,
					label: t("buddhist.fullName"),
					placeholder: t("buddhist.fullNamePlaceholder"),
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
					label: t("buddhist.dharmaName"),
					placeholder: t("buddhist.dharmaNamePlaceholder"),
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
				children: /* @__PURE__ */ jsx(AppCombobox, {
					required: true,
					label: t("buddhist.userId"),
					placeholder: t("buddhist.userIdPlaceholder"),
					data: userOptions,
					value: value.user_id || null,
					error: errors.user_id,
					searchable: true,
					clearable: true,
					loading: loadingUsers,
					searchValue: userSearch,
					onSearchChange: setUserSearch,
					onChange: (nextValue) => onChange("user_id", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 3
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					label: t("buddhist.gender"),
					placeholder: t("buddhist.genderPlaceholder"),
					data: genders,
					value: value.gender || null,
					error: errors.gender,
					clearable: true,
					onChange: (nextValue) => onChange("gender", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 3
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "date",
					clearable: true,
					label: t("buddhist.dateOfBirth"),
					placeholder: t("buddhist.dateOfBirthPlaceholder"),
					value: value.date_of_birth || null,
					error: errors.date_of_birth,
					datePickerProps: { maxDate: /* @__PURE__ */ new Date() },
					onChange: (nextValue) => onChange("date_of_birth", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("buddhist.memberStatus"),
					description: t("buddhist.memberStatusDescription"),
					checked: value.member_status,
					error: errors.member_status,
					onChange: (event) => onChange("member_status", event.currentTarget.checked)
				})
			})
		] })
	});
}
// resources/js/features/admin/buddhist/components/BuddhistForm/components/BuddhistRefugeSection.tsx
function BuddhistRefugeSection({ value, errors, exportRefugeCardUrl, onChange }) {
	const { t } = useTranslation();
	const [exporting, setExporting] = useState(false);
	const canExportRefugeCard = Boolean(exportRefugeCardUrl) && value.has_taken_refuge && Boolean(value.refuge_date);
	function handleExportRefugeCard() {
		if (!exportRefugeCardUrl || !canExportRefugeCard) return;
		router.post(exportRefugeCardUrl, {}, {
			preserveScroll: true,
			onStart: () => setExporting(true),
			onFinish: () => setExporting(false)
		});
	}
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.buddhistRefuge"),
		description: t("cards.buddhistRefugeDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("buddhist.hasTakenRefuge"),
						description: t("buddhist.hasTakenRefugeDescription"),
						checked: value.has_taken_refuge,
						error: errors.has_taken_refuge,
						onChange: (event) => onChange("has_taken_refuge", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "date",
						required: value.has_taken_refuge,
						clearable: true,
						label: t("buddhist.refugeDate"),
						placeholder: t("buddhist.refugeDatePlaceholder"),
						value: value.refuge_date || null,
						error: errors.refuge_date,
						datePickerProps: { maxDate: /* @__PURE__ */ new Date() },
						onChange: (nextValue) => onChange("refuge_date", nextValue ?? "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("buddhist.refugeMaster"),
						placeholder: t("buddhist.refugeMasterPlaceholder"),
						maxLength: 255,
						value: value.refuge_master,
						error: errors.refuge_master,
						onChange: (event) => onChange("refuge_master", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("buddhist.refugeCertificateNumber"),
						placeholder: t("buddhist.refugeCertificateNumberPlaceholder"),
						maxLength: 50,
						value: value.refuge_certificate_number,
						error: errors.refuge_certificate_number,
						onChange: (event) => onChange("refuge_certificate_number", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("buddhist.urlQualification"),
						placeholder: t("buddhist.urlQualificationPlaceholder"),
						maxLength: 255,
						value: value.url_qualification,
						error: errors.url_qualification,
						onChange: (event) => onChange("url_qualification", event.currentTarget.value)
					})
				})
			] }), (canExportRefugeCard || value.url_qualification) && /* @__PURE__ */ jsxs(Group, {
				justify: "space-between",
				align: "center",
				wrap: "wrap",
				gap: "sm",
				children: [/* @__PURE__ */ jsxs(Stack, {
					gap: 4,
					children: [canExportRefugeCard && /* @__PURE__ */ jsx(AppText, {
						size: "xs",
						c: "dimmed",
						children: t("buddhist.exportRefugeCardHint")
					}), value.url_qualification && /* @__PURE__ */ jsx(Anchor, {
						href: value.url_qualification,
						target: "_blank",
						rel: "noopener noreferrer",
						size: "sm",
						children: t("buddhist.viewRefugeCard")
					})]
				}), canExportRefugeCard && /* @__PURE__ */ jsx(AppButton, {
					variant: "light",
					loading: exporting,
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "file",
						size: 16
					}),
					onClick: handleExportRefugeCard,
					children: t("buddhist.exportRefugeCard")
				})]
			})]
		})
	});
}
// resources/js/features/admin/buddhist/components/BuddhistForm/utils/getBuddhistFormData.ts
function getBuddhistFormData(item) {
	return {
		user_id: item?.user_id ? String(item.user_id) : "",
		dharma_name: item?.dharma_name ?? "",
		full_name: item?.full_name ?? "",
		date_of_birth: item?.date_of_birth ?? "",
		gender: item?.gender ?? "",
		address: item?.address ?? "",
		city: item?.city ?? "",
		ward: item?.ward ?? "",
		has_taken_refuge: item?.has_taken_refuge ?? false,
		refuge_date: item?.refuge_date ?? "",
		refuge_master: item?.refuge_master ?? "",
		refuge_certificate_number: item?.refuge_certificate_number ?? "",
		occupation: item?.occupation ?? "",
		education_level: item?.education_level ?? "",
		volunteer_skills: item?.volunteer_skills ?? [],
		url_qualification: item?.url_qualification ?? "",
		member_status: item?.member_status ?? true
	};
}
function serializeBuddhistFormData(data, isUpdate) {
	const payload = {
		user_id: data.user_id ? Number(data.user_id) : null,
		dharma_name: data.dharma_name || null,
		full_name: data.full_name,
		date_of_birth: data.date_of_birth || null,
		gender: data.gender || null,
		address: data.address || null,
		city: data.city || null,
		ward: data.ward || null,
		has_taken_refuge: data.has_taken_refuge ? 1 : 0,
		refuge_date: data.refuge_date || null,
		refuge_master: data.refuge_master || null,
		refuge_certificate_number: data.refuge_certificate_number || null,
		occupation: data.occupation || null,
		education_level: data.education_level || null,
		volunteer_skills: data.volunteer_skills,
		url_qualification: data.url_qualification || null,
		member_status: data.member_status ? 1 : 0
	};
	if (isUpdate) payload._method = "put";
	return payload;
}
// resources/js/features/admin/buddhist/components/BuddhistForm/hooks/useBuddhistForm.ts
function useBuddhistForm({ item, actionUrl }) {
	const form = useForm(getBuddhistFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeBuddhistFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getBuddhistFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.updated_at,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		form.post(actionUrl, { preserveScroll: true });
	}
	return {
		form,
		submit
	};
}
// resources/js/features/admin/buddhist/components/BuddhistForm/BuddhistForm.tsx
function BuddhistForm({ item, users, genders, actionUrl, cancelUrl, exportRefugeCardUrl, deleteConfirmationUrl, searchUsersUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useBuddhistForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(BuddhistInformationSection, {
					value: form.data,
					errors: form.errors,
					users,
					genders,
					buddhistId: item?.id,
					searchUsersUrl,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(BuddhistRefugeSection, {
					value: form.data,
					errors: form.errors,
					exportRefugeCardUrl,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(BuddhistContactSkillsSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						label: t("actions.cancel"),
						onClick: () => router.visit(cancelUrl)
					},
					delete: deleteConfirmationUrl ? {
						label: t("actions.delete"),
						onClick: () => router.visit(deleteConfirmationUrl)
					} : false,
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
export { BuddhistForm as t };

//# sourceMappingURL=BuddhistForm-BNBqwAxn.js.map