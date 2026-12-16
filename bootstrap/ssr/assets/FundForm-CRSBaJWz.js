import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import "./DateField-TlxVeqrN.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as DateField } from "./DateField-B8tJzMPV.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as useFundForm } from "./hooks-CSlWSvW1.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/donation-fund/components/FundForm/components/FundConfigurationSection.tsx
function FundConfigurationSection({ data, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.donationFundSettingsTitle"),
		description: t("cards.donationFundSettingsDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsx(SwitchField, {
			label: t("input.labels.active"),
			description: t("input.helptexts.active"),
			checked: data.is_active,
			onChange: (event) => onChange("is_active", event.currentTarget.checked)
		})
	});
}
// resources/js/features/admin/donation-fund/components/FundForm/components/FundFinancialScheduleSection.tsx
function FundFinancialScheduleSection({ data, errors, onChange, onClearError }) {
	const { t } = useTranslation();
	const handleFieldChange = (field, value) => {
		onChange(field, value);
		if (errors[field]) onClearError(field);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.donationFundScheduleTitle"),
		description: t("cards.donationFundScheduleDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(NumberField, {
					label: t("input.labels.goalAmount"),
					placeholder: t("input.placeholders.goalAmount"),
					min: 0,
					thousandSeparator: ",",
					value: data.goal_amount,
					error: errors.goal_amount,
					onChange: (value) => handleFieldChange("goal_amount", value === "" ? "" : String(value))
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(NumberField, {
					label: t("input.labels.raisedAmount"),
					placeholder: t("input.placeholders.raisedAmount"),
					min: 0,
					thousandSeparator: ",",
					value: data.raised_amount,
					error: errors.raised_amount,
					onChange: (value) => handleFieldChange("raised_amount", value === "" ? "" : String(value))
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "date",
					label: t("input.labels.startDate"),
					placeholder: t("input.placeholders.startDate"),
					clearable: true,
					value: data.start_date,
					error: errors.start_date,
					onChange: (value) => handleFieldChange("start_date", value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "date",
					label: t("input.labels.endDate"),
					placeholder: t("input.placeholders.endDate"),
					clearable: true,
					value: data.end_date,
					error: errors.end_date,
					onChange: (value) => handleFieldChange("end_date", value)
				})
			})
		] })
	});
}
// resources/js/features/admin/donation-fund/components/FundForm/components/FundInformationSection.tsx
function FundInformationSection({ data, errors, onChange, onClearError }) {
	const { t } = useTranslation();
	const handleFieldChange = (field, value) => {
		onChange(field, value);
		if (errors[field]) onClearError(field);
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.donationFundFormTitle"),
		description: t("cards.donationFundFormDescription"),
		padding: "md",
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 8
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("input.labels.donationFundName"),
					placeholder: t("input.placeholders.donationFundName"),
					required: true,
					autoFocus: true,
					minLength: 5,
					maxLength: 255,
					value: data.fund_name,
					error: errors.fund_name,
					onChange: (event) => handleFieldChange("fund_name", event.currentTarget.value)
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
					value: data.display_order,
					error: errors.display_order,
					onChange: (value) => handleFieldChange("display_order", value === "" ? "" : String(value))
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("input.labels.slug"),
					placeholder: t("input.placeholders.slug"),
					description: t("input.helptexts.slug"),
					maxLength: 255,
					value: data.slug,
					error: errors.slug,
					onChange: (event) => handleFieldChange("slug", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("input.labels.description"),
					placeholder: t("input.placeholders.description"),
					minRows: 3,
					autosize: true,
					maxLength: 2e3,
					value: data.description,
					error: errors.description,
					onChange: (event) => handleFieldChange("description", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/donation-fund/components/FundForm/FundForm.tsx
function FundForm({ item, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submitForm } = useFundForm(item);
	function handleSubmit(event) {
		event.preventDefault();
		submitForm(actionUrl);
	}
	return /* @__PURE__ */ jsx("form", {
		onSubmit: handleSubmit,
		noValidate: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(FundInformationSection, {
					data: form.data,
					errors: form.errors,
					onChange: form.setData,
					onClearError: (field) => form.clearErrors(field)
				}),
				/* @__PURE__ */ jsx(FundFinancialScheduleSection, {
					data: form.data,
					errors: form.errors,
					onChange: form.setData,
					onClearError: (field) => form.clearErrors(field)
				}),
				/* @__PURE__ */ jsx(FundConfigurationSection, {
					data: form.data,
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
export { FundForm as t };

//# sourceMappingURL=FundForm-CRSBaJWz.js.map