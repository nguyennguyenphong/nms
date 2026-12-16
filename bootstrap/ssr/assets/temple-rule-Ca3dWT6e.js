import { Grid, Stack } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as NumberField } from "./NumberField-Dm6bOQUf.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TinyMCEEditor } from "./TinyMCEEditor-6xdTY2IJ.js";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { useForm } from "@inertiajs/react";
import { useEffect, useRef } from "react";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/temple-rule/components/TempleRuleForm/components/RuleOverviewSection.tsx
function RuleOverviewSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeRuleOverview"),
		description: t("cards.templeRuleOverviewDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 8
					},
					children: /* @__PURE__ */ jsx(TextField, {
						autoFocus: true,
						required: true,
						label: t("templeRule.motto"),
						placeholder: t("templeRule.mottoPlaceholder"),
						maxLength: 255,
						value: value.motto,
						error: errors.motto,
						onChange: (event) => onChange("motto", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("templeRule.displayOrder"),
						placeholder: t("templeRule.displayOrderPlaceholder"),
						min: 0,
						max: 9998,
						allowDecimal: false,
						value: value.display_order,
						error: errors.display_order,
						onChange: (nextValue) => onChange("display_order", typeof nextValue === "number" ? nextValue : "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("templeRule.isActive"),
						description: t("templeRule.isActiveDescription"),
						checked: value.is_active,
						error: errors.is_active,
						onChange: (event) => onChange("is_active", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("templeRule.description"),
						placeholder: t("templeRule.descriptionPlaceholder"),
						maxLength: 65535,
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
						label: t("templeRule.preamble"),
						placeholder: t("templeRule.preamblePlaceholder"),
						value: value.preamble,
						onChange: (nextValue) => onChange("preamble", nextValue),
						error: errors.preamble,
						toolbar: "full",
						minHeight: 280,
						uploadContext: "temple-rule"
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-rule/components/TempleRuleForm/components/RuleRegulationsSection.tsx
function RuleRegulationsSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeRuleRegulations"),
		description: t("cards.templeRuleRegulationsDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						required: true,
						label: t("templeRule.generalRegulations"),
						placeholder: t("templeRule.generalRegulationsPlaceholder"),
						value: value.general_regulations,
						onChange: (nextValue) => onChange("general_regulations", nextValue),
						error: errors.general_regulations,
						toolbar: "full",
						minHeight: 340,
						uploadContext: "temple-rule"
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("templeRule.retreatantRules"),
						placeholder: t("templeRule.retreatantRulesPlaceholder"),
						value: value.retreatant_rules,
						onChange: (nextValue) => onChange("retreatant_rules", nextValue),
						error: errors.retreatant_rules,
						toolbar: "full",
						minHeight: 300,
						uploadContext: "temple-rule"
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("templeRule.prohibitedItems"),
						placeholder: t("templeRule.prohibitedItemsPlaceholder"),
						value: value.prohibited_items,
						onChange: (nextValue) => onChange("prohibited_items", nextValue),
						error: errors.prohibited_items,
						toolbar: "full",
						minHeight: 260,
						uploadContext: "temple-rule"
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-rule/components/TempleRuleForm/components/RuleScheduleNoteSection.tsx
function RuleScheduleNoteSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.templeRuleScheduleNote"),
		description: t("cards.templeRuleScheduleNoteDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TinyMCEEditor, {
					required: true,
					label: t("templeRule.scheduleContent"),
					placeholder: t("templeRule.scheduleContentPlaceholder"),
					value: value.schedule_content,
					onChange: (nextValue) => onChange("schedule_content", nextValue),
					error: errors.schedule_content,
					toolbar: "full",
					minHeight: 320,
					uploadContext: "temple-rule"
				})
			}), /* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("templeRule.note"),
					placeholder: t("templeRule.notePlaceholder"),
					maxLength: 255,
					value: value.note,
					error: errors.note,
					onChange: (event) => onChange("note", event.currentTarget.value)
				})
			})] })
		})
	});
}
// resources/js/features/admin/temple-rule/components/TempleRuleForm/utils/getTempleRuleFormData.ts
function getTempleRuleFormData(item) {
	return {
		motto: item?.motto ?? "",
		description: item?.description ?? "",
		preamble: item?.preamble ?? "",
		general_regulations: item?.general_regulations ?? "",
		retreatant_rules: item?.retreatant_rules ?? "",
		schedule_content: item?.schedule_content ?? "",
		prohibited_items: item?.prohibited_items ?? "",
		note: item?.note ?? "",
		is_active: item?.is_active ?? true,
		display_order: item?.display_order ?? 0,
		version: item?.version ?? 1
	};
}
function serializeTempleRuleFormData(data, isUpdate) {
	const payload = {
		motto: data.motto,
		description: data.description || null,
		preamble: data.preamble,
		general_regulations: data.general_regulations,
		retreatant_rules: data.retreatant_rules || null,
		schedule_content: data.schedule_content,
		prohibited_items: data.prohibited_items || null,
		note: data.note || null,
		is_active: data.is_active ? 1 : 0,
		display_order: data.display_order === "" ? 0 : data.display_order
	};
	if (isUpdate) {
		payload._method = "put";
		payload.version = data.version;
	}
	return payload;
}
// resources/js/features/admin/temple-rule/components/TempleRuleForm/hooks/useTempleRuleForm.ts
function useTempleRuleForm({ item, actionUrl }) {
	const form = useForm(getTempleRuleFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeTempleRuleFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getTempleRuleFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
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
// resources/js/features/admin/temple-rule/components/TempleRuleForm/TempleRuleForm.tsx
function TempleRuleForm({ item, actionUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useTempleRuleForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(RuleOverviewSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(RuleRegulationsSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(RuleScheduleNoteSection, {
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
// resources/js/pages/admin/temple-rule/index.tsx
function TempleRuleIndex({ item, urls }) {
	const { t } = useTranslation();
	const actionUrl = item && urls.update ? urls.update : urls.store;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.templeRules"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.templeRuleTitle"),
				description: t("pageHeader.templeRuleDescription"),
				breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }, { label: t("pageHeader.breadcrumbs.templeRule") }]
			}), /* @__PURE__ */ jsx(TempleRuleForm, {
				item,
				actionUrl
			})]
		})
	});
}
export { TempleRuleIndex as default };

//# sourceMappingURL=temple-rule-Ca3dWT6e.js.map