import { NumberInput, SimpleGrid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppCombobox } from "./AppCombobox-BEn1M5sQ.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { s as SectionCard } from "./LanguageSwitcher-gf3Hrzpy.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as useDonationForm } from "./hooks-BNOtOWbM.js";
import { t as AppActions } from "./AppActions-D7K_LulK.js";
// resources/js/features/admin/donation/components/DonationForm/components/DonationAssociationSection.tsx
function DonationAssociationSection({ data, errors, events, charityActivities, statuses, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("donation.formAssociationTitle"),
		description: t("donation.formAssociationDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.relatedEvent"),
						placeholder: t("donation.relatedEventPlaceholder"),
						data: events,
						value: data.related_event_id || null,
						error: errors.related_event_id,
						onChange: (value) => onChange("related_event_id", value ?? ""),
						clearable: true,
						searchable: true
					}), /* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.charityActivity"),
						placeholder: t("donation.charityActivityPlaceholder"),
						data: charityActivities,
						value: data.charity_activity_id || null,
						error: errors.charity_activity_id,
						onChange: (value) => onChange("charity_activity_id", value ?? ""),
						clearable: true,
						searchable: true
					})]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.status"),
						data: statuses,
						value: data.status || null,
						error: errors.status,
						onChange: (value) => onChange("status", value ?? "pending"),
						searchable: true
					}), /* @__PURE__ */ jsx(TextField, {
						label: t("donation.receiptUrl"),
						placeholder: t("donation.receiptUrlPlaceholder"),
						value: data.receipt_url,
						error: errors.receipt_url,
						onChange: (e) => onChange("receipt_url", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsx(SwitchField, {
					label: t("donation.receiptIssued"),
					description: t("donation.receiptIssuedHint"),
					checked: data.receipt_issued,
					onChange: (e) => onChange("receipt_issued", e.currentTarget.checked)
				})
			]
		})
	});
}
// resources/js/features/admin/donation/components/DonationForm/components/DonationDonorSection.tsx
function DonationDonorSection({ data, errors, buddhists, onChange }) {
	const { t } = useTranslation();
	const handleBuddhistChange = (value) => {
		const nextId = value ?? "";
		onChange("buddhist_id", nextId);
		if (!nextId) return;
		const matched = buddhists.find((b) => b.value === nextId);
		if (matched) {
			onChange("donor_name", matched.name);
			if (matched.phone) onChange("donor_phone", matched.phone);
			if (matched.email) onChange("donor_email", matched.email);
		}
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("donation.formDonorTitle"),
		description: t("donation.formDonorDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.buddhist"),
						placeholder: t("donation.buddhistPlaceholder"),
						data: buddhists,
						value: data.buddhist_id || null,
						error: errors.buddhist_id,
						onChange: handleBuddhistChange,
						clearable: true,
						searchable: true
					}), /* @__PURE__ */ jsx(TextField, {
						label: t("donation.donorName"),
						placeholder: t("donation.donorNamePlaceholder"),
						required: true,
						value: data.donor_name,
						error: errors.donor_name,
						onChange: (e) => onChange("donor_name", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(TextField, {
						label: t("donation.donorPhone"),
						placeholder: t("donation.donorPhonePlaceholder"),
						value: data.donor_phone,
						error: errors.donor_phone,
						onChange: (e) => onChange("donor_phone", e.currentTarget.value)
					}), /* @__PURE__ */ jsx(TextField, {
						label: t("donation.donorEmail"),
						placeholder: t("donation.donorEmailPlaceholder"),
						value: data.donor_email,
						error: errors.donor_email,
						onChange: (e) => onChange("donor_email", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsx(SwitchField, {
					label: t("donation.isAnonymous"),
					description: t("donation.isAnonymousHint"),
					checked: data.is_anonymous,
					onChange: (e) => onChange("is_anonymous", e.currentTarget.checked)
				})
			]
		})
	});
}
// resources/js/features/admin/donation/components/DonationForm/components/DonationTransactionSection.tsx
function DonationTransactionSection({ data, errors, funds, paymentMethods, onChange }) {
	const { t } = useTranslation();
	const isNonMonetary = data.payment_method === "in_kind" || data.payment_method === "other";
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("donation.formTransactionTitle"),
		description: t("donation.formTransactionDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.fund"),
						placeholder: t("donation.fundPlaceholder"),
						required: true,
						data: funds.map((fund) => ({
							value: String(fund.id),
							label: fund.fund_name,
							disabled: !fund.is_active
						})),
						value: data.fund_id || null,
						error: errors.fund_id,
						onChange: (value) => onChange("fund_id", value ?? ""),
						searchable: true,
						clearable: true
					}), /* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.paymentMethod"),
						data: paymentMethods,
						value: data.payment_method || null,
						error: errors.payment_method,
						onChange: (value) => onChange("payment_method", value ?? "cash"),
						searchable: true
					})]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(NumberInput, {
						label: isNonMonetary ? t("donation.estimatedValue") : t("donation.amount"),
						placeholder: isNonMonetary ? t("donation.estimatedValuePlaceholder") : t("donation.amountPlaceholder"),
						description: isNonMonetary ? t("donation.estimatedValueHint") : void 0,
						required: !isNonMonetary,
						min: isNonMonetary ? 0 : 1e3,
						step: 1e4,
						thousandSeparator: ",",
						value: data.amount === "" ? "" : Number(data.amount),
						error: errors.amount,
						onChange: (val) => onChange("amount", val === "" || val === null ? "" : String(val))
					}), /* @__PURE__ */ jsx(TextField, {
						label: isNonMonetary ? t("donation.inKindItem") : t("donation.paymentReference"),
						placeholder: isNonMonetary ? t("donation.inKindItemPlaceholder") : t("donation.paymentReferencePlaceholder"),
						required: isNonMonetary && Number(data.amount || 0) <= 0,
						value: data.payment_reference,
						error: errors.payment_reference,
						onChange: (e) => onChange("payment_reference", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsx(TextareaField, {
					label: t("donation.dedicationNote"),
					placeholder: t("donation.dedicationNotePlaceholder"),
					rows: 3,
					value: data.dedication_note,
					error: errors.dedication_note,
					onChange: (e) => onChange("dedication_note", e.currentTarget.value)
				})
			]
		})
	});
}
// resources/js/features/admin/donation/components/DonationForm/DonationForm.tsx
function DonationForm({ item, funds, buddhists, events, charityActivities, statuses, paymentMethods, indexUrl, actionUrl, deleteUrl, exportPdfUrl }) {
	const { t } = useTranslation();
	const activeFund = funds.find((fund) => fund.is_active);
	const defaultFundId = activeFund ? String(activeFund.id) : "";
	const { form, submitForm } = useDonationForm(item, defaultFundId);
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
				/* @__PURE__ */ jsx(DonationDonorSection, {
					data: form.data,
					errors: form.errors,
					buddhists,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(DonationTransactionSection, {
					data: form.data,
					errors: form.errors,
					funds,
					paymentMethods,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(DonationAssociationSection, {
					data: form.data,
					errors: form.errors,
					events,
					charityActivities,
					statuses,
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
					exportPdf: item && exportPdfUrl ? {
						show: true,
						href: exportPdfUrl,
						label: t("donation.exportPdf")
					} : false,
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		})
	});
}
export { DonationForm as t };

//# sourceMappingURL=DonationForm-IinXPTXE.js.map