import { router, useForm } from "@inertiajs/react";
import { Grid, Stack } from "@mantine/core";
import { useEffect, useRef, useState } from "react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-BEn1M5sQ.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { n as SelectField, o as SectionCard } from "./LanguageSwitcher-wRLP_ofT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-BOWreGpq.js";
// resources/js/features/admin/email-subscriber/components/EmailSubscriberForm/components/EmailSubscriberInformationSection.tsx
function useRemoteSearchOptions(initialOptions, searchUrl, selectedValue, selectedParamKey) {
	const [remoteOptions, setRemoteOptions] = useState(null);
	const [searchText, setSearchText] = useState("");
	const [loading, setLoading] = useState(false);
	const abortRef = useRef(null);
	const hasSearchedRef = useRef(false);
	useEffect(() => {
		if (!searchUrl) return;
		const trimmed = searchText.trim();
		if (trimmed === "" && !hasSearchedRef.current) return;
		hasSearchedRef.current = true;
		const timer = window.setTimeout(async () => {
			abortRef.current?.abort();
			const controller = new AbortController();
			abortRef.current = controller;
			setLoading(true);
			try {
				const url = new URL(searchUrl, window.location.origin);
				if (trimmed !== "") url.searchParams.set("search", trimmed);
				if (selectedValue) url.searchParams.set(selectedParamKey, selectedValue);
				const response = await fetch(url.toString(), {
					headers: { Accept: "application/json" },
					signal: controller.signal
				});
				if (!response.ok) return;
				const fetched = (await response.json()).data ?? [];
				setRemoteOptions((prev) => {
					const selected = selectedValue ? (prev ?? initialOptions).find((option) => option.value === selectedValue) : void 0;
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
		selectedValue,
		selectedParamKey,
		initialOptions
	]);
	return {
		options: remoteOptions ?? initialOptions,
		searchText,
		setSearchText,
		loading
	};
}
function EmailSubscriberInformationSection({ value, errors, users, buddhists, searchUsersUrl, searchBuddhistsUrl, onChange }) {
	const { t } = useTranslation();
	const userSearchState = useRemoteSearchOptions(users, searchUsersUrl, value.user_id, "selectedUserId");
	const buddhistSearchState = useRemoteSearchOptions(buddhists, searchBuddhistsUrl, value.buddhist_id, "selectedBuddhistId");
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.emailSubscriberInformation"),
		description: t("cards.emailSubscriberInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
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
					md: 6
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
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(AppCombobox, {
					label: t("emailSubscriber.buddhistId"),
					placeholder: t("emailSubscriber.buddhistIdPlaceholder"),
					data: buddhistSearchState.options,
					value: value.buddhist_id || null,
					error: errors.buddhist_id,
					searchable: true,
					clearable: true,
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
				children: /* @__PURE__ */ jsx(AppCombobox, {
					label: t("emailSubscriber.userId"),
					placeholder: t("emailSubscriber.userIdPlaceholder"),
					data: userSearchState.options,
					value: value.user_id || null,
					error: errors.user_id,
					searchable: true,
					clearable: true,
					loading: userSearchState.loading,
					searchValue: userSearchState.searchText,
					onSearchChange: userSearchState.setSearchText,
					onChange: (nextValue) => onChange("user_id", nextValue ?? "")
				})
			})
		] })
	});
}
// resources/js/features/admin/email-subscriber/components/EmailSubscriberForm/components/EmailSubscriberSettingsSection.tsx
function EmailSubscriberSettingsSection({ value, errors, subscriptionTypes, subscriptionFrequencies, statuses, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.emailSubscriberSettings"),
		description: t("cards.emailSubscriberSettingsDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					label: t("emailSubscriber.subscriptionType"),
					placeholder: t("emailSubscriber.subscriptionTypePlaceholder"),
					data: subscriptionTypes,
					value: value.subscription_type || null,
					error: errors.subscription_type,
					onChange: (nextValue) => onChange("subscription_type", nextValue ?? "all")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 4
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
					md: 4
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
		] })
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
		subscription_type: item?.subscription_type ?? "all",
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
		subscription_type: data.subscription_type,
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
function EmailSubscriberForm({ item, users, buddhists, subscriptionTypes, subscriptionFrequencies, statuses, actionUrl, cancelUrl, deleteConfirmationUrl, searchUsersUrl, searchBuddhistsUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useEmailSubscriberForm({
		item,
		actionUrl
	});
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
					onChange: form.setData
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

//# sourceMappingURL=EmailSubscriberForm-zd0vCe-O.js.map