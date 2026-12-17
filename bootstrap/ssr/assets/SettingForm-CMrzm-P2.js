import { router, useForm } from "@inertiajs/react";
import { ActionIcon, Button, ColorInput, Grid, Group, Paper, PasswordInput, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, o as SelectField, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/setting/components/SettingForm/components/SettingInformationSection.tsx
function SettingInformationSection({ item, groupOptions, typeOptions, value, errors, onChange }) {
	const { t } = useTranslation();
	const isSelectType = value.type === "select";
	const isValueRequired = !(value.is_encrypted && Boolean(item?.has_secret));
	const validSelectOptions = value.options.filter((opt) => opt.value.trim() !== "");
	const handleAddOption = () => {
		onChange("options", [...value.options, {
			value: "",
			label: ""
		}]);
	};
	const handleUpdateOption = (index, field, nextVal) => {
		onChange("options", value.options.map((opt, idx) => idx === index ? {
			...opt,
			[field]: nextVal
		} : opt));
	};
	const handleRemoveOption = (index) => {
		const removed = value.options[index];
		onChange("options", value.options.filter((_, idx) => idx !== index));
		if (removed && value.value === removed.value) onChange("value", "");
	};
	const renderValueInput = () => {
		if (value.is_encrypted && !isSelectType) return /* @__PURE__ */ jsx(PasswordInput, {
			required: isValueRequired,
			radius: "md",
			size: "sm",
			label: t("setting.value"),
			placeholder: item?.has_secret ? t("setting.encryptedValuePlaceholder") : t("setting.valuePlaceholder"),
			value: value.value,
			error: errors.value,
			onChange: (event) => onChange("value", event.currentTarget.value)
		});
		if (isSelectType) return /* @__PURE__ */ jsx(SelectField, {
			required: isValueRequired,
			searchable: true,
			label: t("setting.value"),
			placeholder: t("setting.selectValuePlaceholder"),
			data: validSelectOptions.map((opt) => ({
				value: opt.value,
				label: opt.label.trim() || opt.value
			})),
			value: value.value || null,
			error: errors.value,
			onChange: (nextValue) => onChange("value", nextValue ?? "")
		});
		if (value.type === "color") return /* @__PURE__ */ jsx(ColorInput, {
			required: isValueRequired,
			radius: "md",
			size: "sm",
			format: "hex",
			label: t("setting.value"),
			placeholder: "#1f2937",
			swatches: [
				"#1f2937",
				"#111827",
				"#7c2d12",
				"#228be6",
				"#0ca678",
				"#f59f00",
				"#e03131",
				"#ffffff"
			],
			value: value.value,
			error: errors.value,
			onChange: (nextColor) => onChange("value", nextColor)
		});
		if (value.type === "boolean") return /* @__PURE__ */ jsx(SwitchField, {
			label: t("setting.value"),
			checked: value.value === "1" || value.value.toLowerCase() === "true",
			error: errors.value,
			onChange: (event) => onChange("value", event.currentTarget.checked ? "1" : "0")
		});
		if (value.type === "textarea" || value.type === "json") return /* @__PURE__ */ jsx(TextareaField, {
			required: isValueRequired,
			label: t("setting.value"),
			placeholder: t("setting.valuePlaceholder"),
			value: value.value,
			error: errors.value,
			rows: 4,
			onChange: (event) => onChange("value", event.currentTarget.value)
		});
		return /* @__PURE__ */ jsx(TextField, {
			required: isValueRequired,
			label: t("setting.value"),
			placeholder: t("setting.valuePlaceholder"),
			value: value.value,
			error: errors.value,
			inputMode: value.type === "integer" ? "numeric" : value.type === "float" ? "decimal" : void 0,
			onChange: (event) => onChange("value", event.currentTarget.value)
		});
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.settingInformation"),
		description: t("cards.settingInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					autoFocus: !item,
					label: t("setting.keyName"),
					placeholder: t("setting.keyNamePlaceholder"),
					value: value.key_name,
					error: errors.key_name,
					onChange: (event) => onChange("key_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					label: t("setting.groupName"),
					placeholder: t("setting.groupNamePlaceholder"),
					data: groupOptions,
					value: value.group_name || null,
					error: errors.group_name,
					onChange: (nextValue) => onChange("group_name", nextValue ?? "general")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					required: true,
					label: t("setting.type"),
					placeholder: t("setting.typePlaceholder"),
					data: typeOptions,
					value: value.type || null,
					error: errors.type,
					onChange: (nextValue) => {
						const nextType = nextValue ?? "text";
						onChange("type", nextType);
						if (nextType === "boolean" && value.value === "") onChange("value", "0");
						if (nextType === "select") {
							if (value.is_encrypted) onChange("is_encrypted", false);
							if (value.options.length === 0) onChange("options", [{
								value: "",
								label: ""
							}]);
						}
					}
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("setting.isEncrypted"),
					disabled: isSelectType,
					checked: isSelectType ? false : value.is_encrypted,
					error: errors.is_encrypted,
					onChange: (event) => onChange("is_encrypted", event.currentTarget.checked)
				})
			}),
			isSelectType ? /* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(Paper, {
					withBorder: true,
					p: "md",
					radius: "md",
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "sm",
						children: [
							/* @__PURE__ */ jsxs(Group, {
								justify: "space-between",
								align: "center",
								children: [/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
									fw: 600,
									size: "sm",
									children: t("setting.optionsTitle")
								}), /* @__PURE__ */ jsx(Text, {
									size: "xs",
									c: "dimmed",
									children: t("setting.optionsDescription")
								})] }), /* @__PURE__ */ jsx(Button, {
									type: "button",
									size: "xs",
									variant: "light",
									leftSection: /* @__PURE__ */ jsx(Icon, {
										name: "plus",
										size: 14
									}),
									onClick: handleAddOption,
									children: t("setting.addOption")
								})]
							}),
							errors.options ? /* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "red",
								children: errors.options
							}) : null,
							value.options.map((option, index) => /* @__PURE__ */ jsxs(Grid, {
								align: "flex-end",
								children: [
									/* @__PURE__ */ jsx(Grid.Col, {
										span: {
											base: 12,
											sm: 5
										},
										children: /* @__PURE__ */ jsx(TextField, {
											required: true,
											label: index === 0 ? t("setting.optionLabel") : void 0,
											placeholder: t("setting.optionLabelPlaceholder"),
											value: option.label,
											onChange: (event) => handleUpdateOption(index, "label", event.currentTarget.value)
										})
									}),
									/* @__PURE__ */ jsx(Grid.Col, {
										span: {
											base: 10,
											sm: 6
										},
										children: /* @__PURE__ */ jsx(TextField, {
											required: true,
											label: index === 0 ? t("setting.optionValue") : void 0,
											placeholder: t("setting.optionValuePlaceholder"),
											value: option.value,
											onChange: (event) => handleUpdateOption(index, "value", event.currentTarget.value)
										})
									}),
									/* @__PURE__ */ jsx(Grid.Col, {
										span: {
											base: 2,
											sm: 1
										},
										children: /* @__PURE__ */ jsx(ActionIcon, {
											type: "button",
											color: "red",
											variant: "subtle",
											size: "lg",
											"aria-label": t("setting.removeOption"),
											disabled: value.options.length <= 1,
											onClick: () => handleRemoveOption(index),
											children: /* @__PURE__ */ jsx(Icon, {
												name: "trash",
												size: 16
											})
										})
									})
								]
							}, index))
						]
					})
				})
			}) : null,
			item?.has_secret && value.is_encrypted ? /* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "orange",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "infoCircle",
						size: 18
					}),
					title: t("setting.secretNoticeTitle"),
					children: t("setting.secretNotice")
				})
			}) : null,
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: renderValueInput()
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("setting.description"),
					placeholder: t("setting.descriptionPlaceholder"),
					value: value.description,
					error: errors.description,
					rows: 3,
					onChange: (event) => onChange("description", event.currentTarget.value)
				})
			})
		] })
	});
}
// resources/js/features/admin/setting/components/SettingForm/utils/getSettingFormData.ts
function getSettingFormData(item) {
	return {
		key_name: item?.key_name ?? "",
		group_name: item?.group_name ?? "general",
		type: item?.type ?? "text",
		options: Array.isArray(item?.options) ? item.options : [],
		value: item?.is_encrypted ? "" : item?.value ?? "",
		description: item?.description ?? "",
		is_encrypted: item?.is_encrypted ?? false
	};
}
// resources/js/features/admin/setting/components/SettingForm/hooks/useSettingForm.ts
function useSettingForm({ item, actionUrl }) {
	const isUpdate = Boolean(item);
	const form = useForm(getSettingFormData(item));
	const submit = (event) => {
		event.preventDefault();
		if (isUpdate) form.put(actionUrl, { preserveScroll: true });
		else form.post(actionUrl, { preserveScroll: true });
	};
	return {
		form,
		submit,
		isUpdate
	};
}
// resources/js/features/admin/setting/components/SettingForm/SettingForm.tsx
function SettingForm({ item, groupOptions, typeOptions, actionUrl, cancelUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useSettingForm({
		item,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(SettingInformationSection, {
				item,
				groupOptions,
				typeOptions,
				value: form.data,
				errors: form.errors,
				onChange: form.setData
			}), /* @__PURE__ */ jsx(AppActions, {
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
			})]
		})
	});
}
export { SettingForm as default };

//# sourceMappingURL=SettingForm-CMrzm-P2.js.map