import { router, useForm } from "@inertiajs/react";
import { Grid, Stack, TagsInput } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { a as SectionCard, o as SelectField, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { useEffect, useRef } from "react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/components/TemplateContentSection.tsx
function TemplateContentSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	const isDevelopingChannel = value.channel === "sms" || value.channel === "in_app";
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templateContent"),
		description: t("cards.templateContentDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				isDevelopingChannel && /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "yellow",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "alertTriangle",
						size: 18
					}),
					children: t("templeNotificationTemplate.featureInDevelopment")
				}),
				value.channel === "email" && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(TextField, {
					required: true,
					label: t("templeNotificationTemplate.subject"),
					placeholder: t("templeNotificationTemplate.subjectPlaceholder"),
					value: value.subject,
					error: errors.subject,
					onChange: (event) => onChange("subject", event.currentTarget.value)
				}), /* @__PURE__ */ jsx(TinyMCEEditor, {
					required: true,
					label: t("templeNotificationTemplate.emailContent"),
					value: value.email_content,
					onChange: (nextValue) => onChange("email_content", nextValue),
					error: errors.email_content,
					toolbar: "full",
					minHeight: 360,
					uploadContext: "temple-notification-templates"
				})] }),
				value.channel === "sms" && /* @__PURE__ */ jsx(TextareaField, {
					disabled: true,
					label: t("templeNotificationTemplate.smsContent"),
					placeholder: t("templeNotificationTemplate.smsContentPlaceholder"),
					value: value.sms_content,
					error: errors.sms_content,
					rows: 5,
					onChange: (event) => onChange("sms_content", event.currentTarget.value)
				}),
				value.channel === "push" && /* @__PURE__ */ jsx(TextareaField, {
					required: true,
					label: t("templeNotificationTemplate.pushContent"),
					placeholder: t("templeNotificationTemplate.pushContentPlaceholder"),
					value: value.push_content,
					error: errors.push_content,
					rows: 5,
					onChange: (event) => onChange("push_content", event.currentTarget.value)
				}),
				value.channel === "in_app" && /* @__PURE__ */ jsx(TextareaField, {
					disabled: true,
					label: t("templeNotificationTemplate.inAppContent"),
					placeholder: t("templeNotificationTemplate.inAppContentPlaceholder"),
					value: value.in_app_content,
					error: errors.in_app_content,
					rows: 5,
					onChange: (event) => onChange("in_app_content", event.currentTarget.value)
				})
			]
		})
	});
}
// resources/js/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/components/TemplateInformationSection.tsx
function TemplateInformationSection({ value, errors, channels, usedChannels, onChange }) {
	const { t } = useTranslation();
	const channelOptions = channels.map((option) => ({
		value: option.value,
		label: option.label,
		disabled: usedChannels.includes(option.value) && option.value !== value.channel
	}));
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templateInformation"),
		description: t("cards.templateInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(TextField, {
						required: true,
						autoFocus: true,
						label: t("templeNotificationTemplate.name"),
						placeholder: t("templeNotificationTemplate.namePlaceholder"),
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
					children: /* @__PURE__ */ jsx(SelectField, {
						required: true,
						label: t("templeNotificationTemplate.channel"),
						placeholder: t("templeNotificationTemplate.channelPlaceholder"),
						data: channelOptions,
						value: value.channel || null,
						error: errors.channel,
						onChange: (nextValue) => onChange("channel", nextValue ?? "email")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("templeNotificationTemplate.slug"),
						placeholder: t("templeNotificationTemplate.slugPlaceholder"),
						description: t("input.helptexts.slug"),
						value: value.slug,
						error: errors.slug,
						onChange: (event) => onChange("slug", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("templeNotificationTemplate.description"),
						placeholder: t("templeNotificationTemplate.descriptionPlaceholder"),
						value: value.description,
						error: errors.description,
						onChange: (event) => onChange("description", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("templeNotificationTemplate.active"),
						checked: value.is_active,
						onChange: (event) => onChange("is_active", event.currentTarget.checked)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/components/TemplateVariablesSection.tsx
function TemplateVariablesSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	const variableError = errors.variables ?? Object.entries(errors).find(([key]) => key.startsWith("variables."))?.[1];
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templateVariables"),
		description: t("cards.templateVariablesDescription"),
		children: /* @__PURE__ */ jsx(TagsInput, {
			label: t("templeNotificationTemplate.variables"),
			placeholder: t("templeNotificationTemplate.variablesPlaceholder"),
			description: t("templeNotificationTemplate.variablesHelper"),
			value: value.variables,
			error: variableError,
			onChange: (nextVariables) => onChange("variables", nextVariables),
			splitChars: [",", " "],
			clearable: true
		})
	});
}
// resources/js/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/utils/getTempleNotificationTemplateFormData.ts
function getTempleNotificationTemplateFormData(item) {
	return {
		name: item?.name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		channel: item?.channel ?? "email",
		subject: item?.subject ?? "",
		email_content: item?.email_content ?? "",
		sms_content: item?.sms_content ?? "",
		push_content: item?.push_content ?? "",
		in_app_content: item?.in_app_content ?? "",
		variables: item?.variables ?? [],
		is_active: item?.is_active ?? true
	};
}
// resources/js/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/hooks/useTempleNotificationTemplateForm.ts
function useTempleNotificationTemplateForm({ item, actionUrl }) {
	const form = useForm(getTempleNotificationTemplateFormData(item));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getTempleNotificationTemplateFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.updated_at,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		if (item) {
			form.put(actionUrl, { preserveScroll: true });
			return;
		}
		form.post(actionUrl, { preserveScroll: true });
	}
	return {
		form,
		submit
	};
}
// resources/js/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/TempleNotificationTemplateForm.tsx
function TempleNotificationTemplateForm({ item, channels, usedChannels, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useTempleNotificationTemplateForm({
		item,
		actionUrl
	});
	const handleFieldChange = (field, value) => {
		form.setData((prev) => ({
			...prev,
			[field]: value
		}));
	};
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(TemplateInformationSection, {
					value: form.data,
					errors: form.errors,
					channels,
					usedChannels,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(TemplateContentSection, {
					value: form.data,
					errors: form.errors,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(TemplateVariablesSection, {
					value: form.data,
					errors: form.errors,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: indexUrl,
						label: t("actions.cancel")
					},
					save: {
						label: item ? t("actions.update") : t("actions.create"),
						loading: form.processing
					},
					delete: {
						show: Boolean(item && deleteUrl),
						label: t("actions.delete"),
						onClick: () => {
							if (deleteUrl) router.visit(deleteUrl);
						}
					},
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		})
	});
}
export { TempleNotificationTemplateForm as t };

//# sourceMappingURL=TempleNotificationTemplateForm-CnTY2rwn.js.map