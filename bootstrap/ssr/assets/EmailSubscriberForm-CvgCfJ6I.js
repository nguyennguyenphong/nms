import { router, useForm } from "@inertiajs/react";
import { Grid, MultiSelect, Stack } from "@mantine/core";
import { useEffect, useRef, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-BEn1M5sQ.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { n as SelectField, o as SectionCard, s as Icon } from "./LanguageSwitcher-wRLP_ofT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { t as AppActions } from "./AppActions-BOWreGpq.js";
// resources/js/features/admin/email-subscriber/components/EmailSubscriberForm/components/EmailSubscriberInformationSection.tsx
function useRemoteSearchOptions(initialOptions, searchUrl, selectedValue, selectedParamKey) {
	const [remoteOptions, setRemoteOptions] = useState(null);
	const [searchText, setSearchText] = useState("");
	const [loading, setLoading] = useState(false);
	const abortRef = useRef(null);
	const cacheRef = useRef(/* @__PURE__ */ new Map());
	const selectedValueRef = useRef(selectedValue);
	const initialOptionsRef = useRef(initialOptions);
	useEffect(() => {
		selectedValueRef.current = selectedValue;
	}, [selectedValue]);
	useEffect(() => {
		initialOptionsRef.current = initialOptions;
		cacheRef.current.set("", initialOptions);
	}, [initialOptions]);
	const handleSearchChange = (nextSearch) => {
		setSearchText(nextSearch);
		const trimmed = nextSearch.trim();
		if (trimmed === "") {
			abortRef.current?.abort();
			setLoading(false);
			setRemoteOptions(null);
			return;
		}
		const cached = cacheRef.current.get(trimmed.toLocaleLowerCase());
		if (cached) {
			abortRef.current?.abort();
			setLoading(false);
			setRemoteOptions(cached);
		}
	};
	useEffect(() => {
		if (!searchUrl) return;
		const trimmed = searchText.trim();
		const cacheKey = trimmed.toLocaleLowerCase();
		if (trimmed === "" || cacheRef.current.has(cacheKey)) return;
		const timer = window.setTimeout(async () => {
			abortRef.current?.abort();
			const controller = new AbortController();
			abortRef.current = controller;
			setLoading(true);
			try {
				const url = new URL(searchUrl, window.location.origin);
				url.searchParams.set("search", trimmed);
				if (selectedValueRef.current) url.searchParams.set(selectedParamKey, selectedValueRef.current);
				const response = await fetch(url.toString(), {
					headers: { Accept: "application/json" },
					signal: controller.signal
				});
				if (!response.ok) return;
				const fetched = (await response.json()).data ?? [];
				cacheRef.current.set(cacheKey, fetched);
				setRemoteOptions((prev) => {
					const currentSelected = selectedValueRef.current;
					const source = prev ?? initialOptionsRef.current;
					const selected = currentSelected ? source.find((option) => option.value === currentSelected) : void 0;
					if (selected && !fetched.some((option) => option.value === selected.value)) return [selected, ...fetched];
					return fetched;
				});
			} catch (error) {
				if (error.name !== "AbortError") console.error("Failed to search options:", error);
			} finally {
				if (abortRef.current === controller) setLoading(false);
			}
		}, 300);
		return () => {
			window.clearTimeout(timer);
		};
	}, [
		searchText,
		searchUrl,
		selectedParamKey
	]);
	return {
		options: remoteOptions ?? initialOptions,
		searchText,
		setSearchText: handleSearchChange,
		loading
	};
}
function EmailSubscriberInformationSection({ value, errors, users, buddhists, searchUsersUrl, searchBuddhistsUrl, onChange, onBatchChange }) {
	const { t } = useTranslation();
	const userSearchState = useRemoteSearchOptions(users, searchUsersUrl, value.user_id, "selectedUserId");
	const buddhistSearchState = useRemoteSearchOptions(buddhists, searchBuddhistsUrl, value.buddhist_id, "selectedBuddhistId");
	const selectedUserWithBuddhist = value.user_id ? userSearchState.options.find((option) => option.value === value.user_id && option.buddhist_id) : void 0;
	const buddhistOptions = selectedUserWithBuddhist?.buddhist_id && selectedUserWithBuddhist.buddhist_label && !buddhistSearchState.options.some((option) => option.value === selectedUserWithBuddhist.buddhist_id) ? [{
		value: selectedUserWithBuddhist.buddhist_id,
		label: selectedUserWithBuddhist.buddhist_label
	}, ...buddhistSearchState.options] : buddhistSearchState.options;
	const applyPatch = (patch) => {
		if (onBatchChange) {
			onBatchChange(patch);
			return;
		}
		Object.entries(patch).forEach(([field, fieldValue]) => {
			onChange(field, fieldValue);
		});
	};
	const handleUserChange = (nextValue) => {
		const nextUserId = nextValue ?? "";
		if (!nextUserId) {
			applyPatch({
				user_id: "",
				buddhist_id: "",
				email: "",
				phone: "",
				name: ""
			});
			return;
		}
		const matchedUser = userSearchState.options.find((option) => option.value === nextUserId);
		if (!matchedUser) {
			applyPatch({ user_id: nextUserId });
			return;
		}
		applyPatch({
			user_id: nextUserId,
			buddhist_id: matchedUser.buddhist_id ?? "",
			email: matchedUser.email ?? "",
			phone: matchedUser.phone ?? "",
			name: matchedUser.name ?? ""
		});
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.emailSubscriberInformation"),
		description: t("cards.emailSubscriberInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(AppCombobox, {
					label: t("emailSubscriber.userId"),
					placeholder: t("emailSubscriber.userIdPlaceholder"),
					data: userSearchState.options,
					value: value.user_id || null,
					error: errors.user_id,
					searchable: true,
					clearable: true,
					filterOptions: false,
					loading: userSearchState.loading,
					searchValue: userSearchState.searchText,
					onSearchChange: userSearchState.setSearchText,
					onChange: handleUserChange
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(AppCombobox, {
					label: t("emailSubscriber.buddhistId"),
					placeholder: t("emailSubscriber.buddhistIdPlaceholder"),
					data: buddhistOptions,
					value: value.buddhist_id || null,
					error: errors.buddhist_id,
					searchable: true,
					clearable: true,
					filterOptions: false,
					loading: buddhistSearchState.loading,
					searchValue: buddhistSearchState.searchText,
					onSearchChange: buddhistSearchState.setSearchText,
					onChange: (nextValue) => onChange("buddhist_id", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(TextField, {
					autoFocus: true,
					required: true,
					type: "email",
					label: t("emailSubscriber.email"),
					placeholder: t("emailSubscriber.emailPlaceholder"),
					maxLength: 255,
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
					label: t("emailSubscriber.name"),
					placeholder: t("emailSubscriber.namePlaceholder"),
					maxLength: 255,
					value: value.name,
					error: errors.name,
					onChange: (event) => onChange("name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("emailSubscriber.phone"),
					placeholder: t("emailSubscriber.phonePlaceholder"),
					maxLength: 20,
					value: value.phone,
					error: errors.phone,
					onChange: (event) => onChange("phone", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/shared/ui/forms/MultiSelectField.tsx
function MultiSelectField(props) {
	return /* @__PURE__ */ jsx(MultiSelect, {
		radius: "md",
		size: "sm",
		...props
	});
}
// resources/js/features/admin/email-subscriber/components/EmailSubscriberForm/components/EmailSubscriberSettingsSection.tsx
function EmailSubscriberSettingsSection({ value, errors, subscriptionTypes, subscriptionFrequencies, statuses, onChange }) {
	const { t } = useTranslation();
	const handleSubscriptionTypesChange = (nextValues) => {
		if (nextValues.length === 0) {
			onChange("subscription_type", ["all"]);
			return;
		}
		const hadAll = value.subscription_type.includes("all");
		const hasAll = nextValues.includes("all");
		if (hasAll && !hadAll) {
			onChange("subscription_type", ["all"]);
			return;
		}
		if (hasAll && nextValues.length > 1) {
			onChange("subscription_type", nextValues.filter((item) => item !== "all"));
			return;
		}
		onChange("subscription_type", nextValues);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.emailSubscriberSettings"),
		description: t("cards.emailSubscriberSettingsDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(FeedbackAlert, {
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "infoCircle",
					size: 18
				}),
				title: t("emailSubscriber.frequencyNoticeTitle"),
				children: t("emailSubscriber.frequencyNotice")
			}), /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 12
					},
					children: /* @__PURE__ */ jsx(MultiSelectField, {
						required: true,
						label: t("emailSubscriber.subscriptionType"),
						placeholder: t("emailSubscriber.subscriptionTypePlaceholder"),
						data: subscriptionTypes,
						value: value.subscription_type,
						error: errors.subscription_type,
						searchable: true,
						clearable: true,
						onChange: handleSubscriptionTypesChange
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						required: true,
						label: t("emailSubscriber.frequency"),
						placeholder: t("emailSubscriber.frequencyPlaceholder"),
						data: subscriptionFrequencies,
						value: value.frequency || null,
						error: errors.frequency,
						onChange: (nextValue) => onChange("frequency", nextValue ?? "weekly")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						required: true,
						label: t("emailSubscriber.status"),
						placeholder: t("emailSubscriber.statusPlaceholder"),
						data: statuses,
						value: value.status || null,
						error: errors.status,
						onChange: (nextValue) => onChange("status", nextValue ?? "active")
					})
				})
			] })]
		})
	});
}
// resources/js/features/admin/email-subscriber/components/EmailSubscriberForm/utils/getEmailSubscriberFormData.ts
function getEmailSubscriberFormData(item) {
	return {
		email: item?.email ?? "",
		name: item?.name ?? "",
		phone: item?.phone ?? "",
		buddhist_id: item?.buddhist_id ? String(item.buddhist_id) : "",
		user_id: item?.user_id ? String(item.user_id) : "",
		subscription_type: (item?.subscription_type || "all").split(",").map((value) => value.trim()).filter(Boolean),
		frequency: item?.frequency ?? "weekly",
		status: item?.status ?? "active"
	};
}
function serializeEmailSubscriberFormData(data, isUpdate) {
	const payload = {
		email: data.email,
		name: data.name || null,
		phone: data.phone || null,
		buddhist_id: data.buddhist_id ? Number(data.buddhist_id) : null,
		user_id: data.user_id ? Number(data.user_id) : null,
		subscription_type: data.subscription_type.length > 0 ? data.subscription_type : ["all"],
		frequency: data.frequency,
		status: data.status
	};
	if (isUpdate) payload._method = "put";
	return payload;
}
// resources/js/features/admin/email-subscriber/components/EmailSubscriberForm/hooks/useEmailSubscriberForm.ts
function useEmailSubscriberForm({ item, actionUrl }) {
	const form = useForm(getEmailSubscriberFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeEmailSubscriberFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getEmailSubscriberFormData(currentItem);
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
// resources/js/features/admin/email-subscriber/components/EmailSubscriberForm/EmailSubscriberForm.tsx
function EmailSubscriberForm({ item, users, buddhists, subscriptionTypes, subscriptionFrequencies, statuses, actionUrl, cancelUrl, sendDigestUrl, deleteConfirmationUrl, searchUsersUrl, searchBuddhistsUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useEmailSubscriberForm({
		item,
		actionUrl
	});
	const [sendingDigest, setSendingDigest] = useState(false);
	const handleSendDigest = () => {
		if (!sendDigestUrl || sendingDigest) return;
		router.post(sendDigestUrl, {}, {
			preserveScroll: true,
			onStart: () => setSendingDigest(true),
			onFinish: () => setSendingDigest(false)
		});
	};
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(EmailSubscriberInformationSection, {
					value: form.data,
					errors: form.errors,
					users,
					buddhists,
					searchUsersUrl,
					searchBuddhistsUrl,
					onChange: form.setData,
					onBatchChange: (patch) => form.setData((prev) => ({
						...prev,
						...patch
					}))
				}),
				/* @__PURE__ */ jsx(EmailSubscriberSettingsSection, {
					value: form.data,
					errors: form.errors,
					subscriptionTypes,
					subscriptionFrequencies,
					statuses,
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
					extraRightActions: sendDigestUrl ? /* @__PURE__ */ jsx(AppButton, {
						type: "button",
						variant: "light",
						color: "teal",
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "mail",
							size: 16
						}),
						loading: sendingDigest,
						disabled: item?.status === "unsubscribed",
						onClick: handleSendDigest,
						children: t("emailSubscriber.sendDigest")
					}) : void 0,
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
export { EmailSubscriberForm as t };

//# sourceMappingURL=EmailSubscriberForm-CvgCfJ6I.js.map