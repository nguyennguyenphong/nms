import { router, useForm } from "@inertiajs/react";
import { Grid, SimpleGrid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { t as StatCard } from "./StatCard-BpTXOhTA.js";
import { t as DateField } from "./DateField-B8tJzMPV.js";
import { useEffect, useRef } from "react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignAudienceSection.tsx
function CampaignAudienceSection({ value, errors, targetTypes, subscriptionTypes, subscriptionFrequencies, onChange }) {
	const { t } = useTranslation();
	const isSegment = value.target_type === "segment";
	function updateSegmentField(field, nextValue) {
		onChange("segment_filter", {
			...value.segment_filter,
			[field]: nextValue
		});
	}
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.campaignAudience"),
		description: t("cards.campaignAudienceDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(AppCombobox, {
					required: true,
					label: t("templeNotificationCampaign.targetType"),
					placeholder: t("templeNotificationCampaign.targetTypePlaceholder"),
					data: targetTypes,
					value: value.target_type || null,
					error: errors.target_type,
					onChange: (nextValue) => onChange("target_type", nextValue ?? "none")
				})
			}), isSegment && /* @__PURE__ */ jsxs(Fragment, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						label: t("templeNotificationCampaign.subscriptionType"),
						placeholder: t("templeNotificationCampaign.subscriptionTypePlaceholder"),
						data: subscriptionTypes,
						value: value.segment_filter.subscription_type || null,
						error: errors["segment_filter.subscription_type"] ?? errors.segment_filter,
						onChange: (nextValue) => updateSegmentField("subscription_type", nextValue ?? ""),
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						label: t("templeNotificationCampaign.frequency"),
						placeholder: t("templeNotificationCampaign.frequencyPlaceholder"),
						data: subscriptionFrequencies,
						value: value.segment_filter.frequency || null,
						error: errors["segment_filter.frequency"],
						onChange: (nextValue) => updateSegmentField("frequency", nextValue ?? ""),
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("templeNotificationCampaign.buddhistOnly"),
						checked: value.segment_filter.buddhist_only,
						onChange: (event) => updateSegmentField("buddhist_only", event.currentTarget.checked)
					})
				})
			] })] })
		})
	});
}
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignInformationSection.tsx
function CampaignInformationSection({ value, errors, categories, templates, channels, onChange }) {
	const { t } = useTranslation();
	function handleTemplateChange(nextTemplateId) {
		const templateId = nextTemplateId ?? "";
		onChange("template_id", templateId);
		onChange("channel", templates.find((template) => String(template.id) === templateId)?.channel ?? "");
	}
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.campaignInformation"),
		description: t("cards.campaignInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						autoFocus: true,
						label: t("templeNotificationCampaign.category"),
						placeholder: t("templeNotificationCampaign.categoryPlaceholder"),
						data: categories.map((category) => ({
							value: String(category.id),
							label: category.notification_category_name,
							disabled: !category.is_active
						})),
						value: value.notification_category_id || null,
						error: errors.notification_category_id,
						onChange: (nextValue) => onChange("notification_category_id", nextValue ?? ""),
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						label: t("templeNotificationCampaign.template"),
						placeholder: t("templeNotificationCampaign.templatePlaceholder"),
						data: templates.map((template) => ({
							value: String(template.id),
							label: template.name,
							disabled: !template.is_active
						})),
						value: value.template_id || null,
						error: errors.template_id,
						onChange: handleTemplateChange,
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(TextField, {
						required: true,
						label: t("templeNotificationCampaign.title"),
						placeholder: t("templeNotificationCampaign.titlePlaceholder"),
						value: value.title,
						error: errors.title,
						onChange: (event) => onChange("title", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						disabled: true,
						label: t("templeNotificationCampaign.channel"),
						data: channels,
						value: value.channel || null,
						error: errors.channel,
						onChange: () => void 0
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("templeNotificationCampaign.slug"),
						placeholder: t("templeNotificationCampaign.slugPlaceholder"),
						description: t("input.helptexts.slug"),
						value: value.slug,
						error: errors.slug,
						onChange: (event) => onChange("slug", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("templeNotificationCampaign.description"),
						placeholder: t("input.placeholders.description"),
						value: value.description,
						onChange: (nextValue) => onChange("description", nextValue),
						error: errors.description,
						toolbar: "full",
						minHeight: 360,
						required: true,
						uploadContext: "temple-notification-campaigns"
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignMetricsSection.tsx
function CampaignMetricsSection({ item }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.campaignMetrics"),
		description: t("cards.campaignMetricsDescription"),
		children: /* @__PURE__ */ jsxs(SimpleGrid, {
			cols: {
				base: 2,
				sm: 3,
				lg: 6
			},
			spacing: "sm",
			children: [
				/* @__PURE__ */ jsx(StatCard, {
					label: t("templeNotificationCampaign.recipientCount"),
					value: item.recipient_count,
					color: "blue",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "category",
						size: 18
					})
				}),
				/* @__PURE__ */ jsx(StatCard, {
					label: t("templeNotificationCampaign.sentCount"),
					value: item.sent_count,
					color: "cyan",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "send",
						size: 18
					})
				}),
				/* @__PURE__ */ jsx(StatCard, {
					label: t("templeNotificationCampaign.deliveredCount"),
					value: item.delivered_count,
					color: "green",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "eye",
						size: 18
					})
				}),
				/* @__PURE__ */ jsx(StatCard, {
					label: t("templeNotificationCampaign.failedCount"),
					value: item.failed_count,
					color: "red",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "alertTriangle",
						size: 18
					})
				}),
				/* @__PURE__ */ jsx(StatCard, {
					label: t("templeNotificationCampaign.openedCount"),
					value: item.opened_count,
					color: "indigo",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "eye",
						size: 18
					})
				}),
				/* @__PURE__ */ jsx(StatCard, {
					label: t("templeNotificationCampaign.clickedCount"),
					value: item.clicked_count,
					color: "teal",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "plus",
						size: 18
					})
				})
			]
		})
	});
}
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/components/CampaignScheduleSection.tsx
function CampaignScheduleSection({ value, errors, scheduleTypes, statuses, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.campaignSchedule"),
		description: t("cards.campaignScheduleDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						label: t("templeNotificationCampaign.scheduleType"),
						placeholder: t("templeNotificationCampaign.scheduleTypePlaceholder"),
						data: scheduleTypes,
						value: value.schedule_type || null,
						error: errors.schedule_type,
						onChange: (nextValue) => onChange("schedule_type", nextValue ?? "immediate")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						label: t("templeNotificationCampaign.status"),
						placeholder: t("templeNotificationCampaign.statusPlaceholder"),
						data: statuses,
						value: value.status || null,
						error: errors.status,
						onChange: (nextValue) => onChange("status", nextValue ?? "draft")
					})
				}),
				value.schedule_type === "scheduled" && /* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "datetime",
						required: true,
						label: t("templeNotificationCampaign.scheduledAt"),
						placeholder: t("templeNotificationCampaign.scheduledAtPlaceholder"),
						description: t("templeNotificationCampaign.scheduledAtHelper"),
						value: value.scheduled_at,
						onChange: (nextValue) => onChange("scheduled_at", nextValue ?? ""),
						error: errors.scheduled_at,
						dateTimePickerProps: {
							valueFormat: "DD-MM-YYYY HH:mm",
							timePickerProps: { format: "24h" },
							clearable: true
						}
					})
				}),
				value.schedule_type === "recurring" && /* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						required: true,
						label: t("templeNotificationCampaign.recurrencePattern"),
						placeholder: t("templeNotificationCampaign.recurrencePatternPlaceholder"),
						description: t("templeNotificationCampaign.recurrencePatternHelper"),
						value: value.recurrence_pattern,
						error: errors.recurrence_pattern,
						onChange: (event) => onChange("recurrence_pattern", event.currentTarget.value)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/utils/getTempleNotificationCampaignFormData.ts
function getTempleNotificationCampaignFormData(item) {
	return {
		notification_category_id: item ? String(item.notification_category_id) : "",
		template_id: item ? String(item.template_id) : "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		channel: item?.channel ?? "",
		target_type: item?.target_type ?? "none",
		segment_filter: {
			subscription_type: item?.segment_filter?.subscription_type ?? "",
			frequency: item?.segment_filter?.frequency ?? "",
			buddhist_only: Boolean(item?.segment_filter?.buddhist_only ?? false)
		},
		schedule_type: item?.schedule_type ?? "immediate",
		scheduled_at: item?.scheduled_at ?? "",
		recurrence_pattern: item?.recurrence_pattern ?? "",
		status: item?.status ?? "draft",
		version: item?.version ?? 1
	};
}
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/hooks/useTempleNotificationCampaignForm.ts
function useTempleNotificationCampaignForm({ item, actionUrl }) {
	const form = useForm(getTempleNotificationCampaignFormData(item));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getTempleNotificationCampaignFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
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
// resources/js/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/TempleNotificationCampaignForm.tsx
function TempleNotificationCampaignForm({ item, categories, templates, statuses, channels, targetTypes, scheduleTypes, subscriptionTypes, subscriptionFrequencies, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useTempleNotificationCampaignForm({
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
				item && /* @__PURE__ */ jsx(CampaignMetricsSection, { item }),
				/* @__PURE__ */ jsx(CampaignInformationSection, {
					value: form.data,
					errors: form.errors,
					categories,
					templates,
					channels,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(CampaignAudienceSection, {
					value: form.data,
					errors: form.errors,
					targetTypes,
					subscriptionTypes,
					subscriptionFrequencies,
					onChange: handleFieldChange
				}),
				/* @__PURE__ */ jsx(CampaignScheduleSection, {
					value: form.data,
					errors: form.errors,
					scheduleTypes,
					statuses,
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
export { TempleNotificationCampaignForm as t };

//# sourceMappingURL=TempleNotificationCampaignForm-Doe4SFRJ.js.map