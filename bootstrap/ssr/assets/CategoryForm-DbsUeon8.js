import { Grid, Group, NumberInput, Paper, Stack, Switch, Text, Textarea } from "@mantine/core";
import { router, useForm } from "@inertiajs/react";
import { useEffect } from "react";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as Icon } from "./Icon-B36ncnMu.js";
import { t as AppTooltip } from "./Tooltip-DaJT2qwV.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { r as SectionCard } from "./LanguageSwitcher-BjQO-oJJ.js";
// resources/js/shared/ui/actions/AppActions.tsx
function normalizeAction(prop, defaultShow) {
	if (prop === void 0) return { show: defaultShow };
	if (typeof prop === "boolean") return { show: prop };
	return {
		...prop,
		show: prop.show ?? true
	};
}
function AppActions({ back, save, delete: deleteAction, reference, scrollTop, position = "fixed", extraLeftActions, extraRightActions, className = "" }) {
	const backConfig = normalizeAction(back, true);
	const saveConfig = normalizeAction(save, true);
	const deleteConfig = normalizeAction(deleteAction, false);
	const referenceConfig = normalizeAction(reference, false);
	const scrollTopConfig = normalizeAction(scrollTop, true);
	if (!(backConfig.show || saveConfig.show || deleteConfig.show || referenceConfig.show || scrollTopConfig.show || Boolean(extraLeftActions) || Boolean(extraRightActions))) return null;
	const positionClass = position === "fixed" ? "fixed right-0 z-40 border-x-0 border-b-0" : position === "sticky" ? "sticky bottom-0 z-30" : "";
	const positionStyle = position === "fixed" ? {
		left: "var(--app-shell-navbar-offset, 0px)",
		bottom: "var(--app-shell-footer-offset, 0px)"
	} : void 0;
	const handleNavigateOrClick = (config, fallback) => {
		if (config.onClick) {
			config.onClick();
			return;
		}
		if (config.href) {
			router.visit(config.href);
			return;
		}
		fallback?.();
	};
	const handleScrollToTop = () => {
		if (scrollTopConfig.onClick) {
			scrollTopConfig.onClick();
			return;
		}
		window.scrollTo({
			top: 0,
			behavior: "smooth"
		});
	};
	return /* @__PURE__ */ jsx(Paper, {
		component: "footer",
		role: "region",
		"aria-label": "Thanh tác vụ",
		radius: position === "fixed" ? 0 : "md",
		px: "lg",
		py: "sm",
		shadow: "sm",
		style: positionStyle,
		className: `${positionClass} border-t border-slate-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80 dark:bg-dark-7/95 ${className}`.trim(),
		children: /* @__PURE__ */ jsxs("div", {
			className: "flex flex-wrap items-center justify-between gap-3",
			children: [/* @__PURE__ */ jsxs(Group, {
				gap: "sm",
				wrap: "wrap",
				children: [
					backConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: backConfig.type ?? "button",
						variant: backConfig.variant ?? "default",
						color: backConfig.color,
						disabled: backConfig.disabled,
						loading: backConfig.loading,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "arrowLeft",
							size: 16
						}),
						onClick: () => handleNavigateOrClick(backConfig, () => window.history.back()),
						children: backConfig.label ?? "Quay lại"
					}),
					saveConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: saveConfig.type ?? "submit",
						form: saveConfig.form,
						variant: saveConfig.variant ?? "filled",
						color: saveConfig.color,
						disabled: saveConfig.disabled,
						loading: saveConfig.loading,
						rightSection: /* @__PURE__ */ jsx(Icon, {
							name: "send",
							size: 16
						}),
						onClick: saveConfig.onClick,
						children: saveConfig.label ?? "Lưu thông tin"
					}),
					deleteConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: deleteConfig.type ?? "button",
						variant: deleteConfig.variant ?? "light",
						color: deleteConfig.color ?? "red",
						disabled: deleteConfig.disabled,
						loading: deleteConfig.loading,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						}),
						onClick: () => handleNavigateOrClick(deleteConfig),
						children: deleteConfig.label ?? "Xóa dữ liệu"
					}),
					referenceConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: referenceConfig.type ?? "button",
						variant: referenceConfig.variant ?? "light",
						color: referenceConfig.color ?? "gray",
						disabled: referenceConfig.disabled,
						loading: referenceConfig.loading,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "link",
							size: 16
						}),
						onClick: () => handleNavigateOrClick(referenceConfig),
						children: referenceConfig.label ?? "Tham chiếu"
					}),
					extraLeftActions
				]
			}), /* @__PURE__ */ jsxs(Group, {
				gap: "sm",
				wrap: "wrap",
				children: [extraRightActions, scrollTopConfig.show && /* @__PURE__ */ jsx(AppTooltip, {
					label: scrollTopConfig.label ?? "Lên đầu trang",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppButton, {
						type: "button",
						variant: scrollTopConfig.variant ?? "subtle",
						color: scrollTopConfig.color ?? "gray",
						disabled: scrollTopConfig.disabled,
						"aria-label": scrollTopConfig.label ?? "Lên đầu trang",
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "arrowUp",
							size: 16
						}),
						onClick: handleScrollToTop,
						children: scrollTopConfig.label ?? "Lên đầu trang"
					})
				})]
			})]
		})
	});
}
// resources/js/shared/ui/forms/SwitchField.tsx
function SwitchField(props) {
	return /* @__PURE__ */ jsx(Switch, { ...props });
}
// resources/js/shared/ui/forms/TextareaField.tsx
function TextareaField(props) {
	const { value, maxLength } = props;
	return /* @__PURE__ */ jsx(Textarea, {
		radius: "md",
		size: "sm",
		autosize: true,
		minRows: 5,
		bottomSection: /* @__PURE__ */ jsxs(Text, {
			size: "xs",
			c: "dimmed",
			children: [
				value ? value.length : 0,
				"/",
				maxLength,
				" characters"
			]
		}),
		...props
	});
}
// resources/js/shared/ui/forms/NumberField.tsx
function NumberField(props) {
	return /* @__PURE__ */ jsx(NumberInput, {
		...props,
		radius: "md",
		size: "sm"
	});
}
// resources/js/features/admin/temple-event-category/components/CategoryForm.tsx
function getCategoryFormData(item) {
	return {
		event_category_name: item?.event_category_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		is_active: item?.is_active ?? true,
		display_order: item ? String(item.display_order) : "",
		version: item?.version
	};
}
function CategoryForm({ item, labels, indexUrl, actionUrl, deleteUrl }) {
	const form = useForm(getCategoryFormData(item));
	const { setData, setDefaults } = form;
	useEffect(() => {
		if (!item) return;
		const latestData = getCategoryFormData(item);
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
			form.put(actionUrl);
			return;
		}
		form.post(actionUrl);
	}
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(SectionCard, {
				title: labels.form_section,
				padding: "md",
				children: /* @__PURE__ */ jsx(Stack, {
					gap: "md",
					children: /* @__PURE__ */ jsxs(Grid, { children: [
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 8
							},
							children: /* @__PURE__ */ jsx(TextField, {
								label: labels.name,
								placeholder: labels.name_placeholder,
								required: true,
								autoFocus: true,
								value: form.data.event_category_name,
								error: form.errors.event_category_name,
								onChange: (event) => form.setData("event_category_name", event.currentTarget.value)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 4
							},
							children: /* @__PURE__ */ jsx(NumberField, {
								label: labels.display_order,
								placeholder: labels.display_order_placeholder,
								min: 1,
								max: 9998,
								value: form.data.display_order,
								error: form.errors.display_order,
								onChange: (value) => form.setData("display_order", value === "" ? "" : String(value))
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(TextField, {
								label: labels.slug,
								placeholder: labels.slug_placeholder,
								value: form.data.slug,
								error: form.errors.slug,
								description: labels.slug_help,
								onChange: (event) => form.setData("slug", event.currentTarget.value)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(TextareaField, {
								label: labels.description_label,
								placeholder: labels.description_placeholder,
								value: form.data.description,
								error: form.errors.description,
								maxLength: 2e3,
								onChange: (event) => form.setData("description", event.currentTarget.value)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(SwitchField, {
								label: labels.active_label,
								description: labels.active_help,
								checked: form.data.is_active,
								onChange: (event) => form.setData("is_active", event.currentTarget.checked)
							})
						})
					] })
				})
			}), /* @__PURE__ */ jsx(AppActions, {
				back: {
					href: indexUrl,
					label: labels.back_to_list
				},
				save: {
					loading: form.processing,
					label: labels.save
				},
				delete: item && deleteUrl ? {
					show: true,
					href: deleteUrl,
					label: labels.delete
				} : false
			})]
		})
	});
}
export { CategoryForm as t };

//# sourceMappingURL=CategoryForm-DbsUeon8.js.map