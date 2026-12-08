import { useState } from "react";
import { usePage } from "@inertiajs/react";
import { Input, Popover, TextInput } from "@mantine/core";
import { DatePickerInput, DateTimePicker, QuarterPickerInput, TimePicker, WeekPickerInput, YearPickerInput } from "@mantine/dates";
import { n as getDateLocaleConfig } from "../ssr.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/forms/DateField/DateField.tsx
function DateField(props) {
	const { mode, label, description, error, required, withAsterisk, disabled, readOnly, clearable, placeholder, locale, value, defaultValue, onChange, className, style, name } = props;
	const pageProps = usePage().props;
	const effectiveLocale = locale ?? pageProps.locale ?? "vi";
	const localeConfig = getDateLocaleConfig(effectiveLocale);
	const [prevDefaultValue, setPrevDefaultValue] = useState(defaultValue);
	const [internalValue, setInternalValue] = useState(defaultValue ?? null);
	const [timePickerOpened, setTimePickerOpened] = useState(false);
	if (value === void 0 && defaultValue !== prevDefaultValue) {
		setPrevDefaultValue(defaultValue);
		setInternalValue(defaultValue ?? null);
	}
	const currentValue = value !== void 0 ? value : internalValue;
	const handleChange = (nextValue) => {
		if (value === void 0) setInternalValue(nextValue);
		onChange?.(nextValue);
	};
	const commonProps = {
		label,
		description,
		error,
		required,
		withAsterisk,
		disabled,
		readOnly,
		clearable,
		placeholder,
		locale: localeConfig.dayjsLocale,
		className,
		style
	};
	switch (mode) {
		case "time": {
			if (props.mode !== "time") return null;
			const { timePickerProps } = props;
			return /* @__PURE__ */ jsx(Input.Wrapper, {
				label,
				description,
				error,
				required,
				withAsterisk,
				className,
				style,
				children: /* @__PURE__ */ jsxs(Popover, {
					opened: timePickerOpened,
					onChange: setTimePickerOpened,
					position: "bottom-start",
					shadow: "md",
					withinPortal: true,
					disabled: disabled || readOnly,
					children: [/* @__PURE__ */ jsx(Popover.Target, { children: /* @__PURE__ */ jsx(TextInput, {
						name,
						value: currentValue ?? "",
						placeholder: placeholder ?? localeConfig.timePlaceholder,
						disabled,
						readOnly: true,
						rightSection: /* @__PURE__ */ jsx(Input.ClearButton, {
							onClick: () => handleChange(null),
							style: { display: clearable && currentValue ? void 0 : "none" }
						}),
						onClick: () => setTimePickerOpened(true)
					}) }), /* @__PURE__ */ jsx(Popover.Dropdown, { children: /* @__PURE__ */ jsx(TimePicker, {
						...timePickerProps,
						value: currentValue ?? "",
						onChange: (nextValue) => {
							handleChange(nextValue);
						},
						withSeconds: timePickerProps?.withSeconds
					}) })]
				})
			});
		}
		case "datetime": {
			const { dateTimePickerProps } = props;
			return /* @__PURE__ */ jsx(DateTimePicker, {
				valueFormat: localeConfig.dateTimeFormat,
				...dateTimePickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "year": {
			const { yearPickerProps } = props;
			return /* @__PURE__ */ jsx(YearPickerInput, {
				...yearPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "week": {
			const { weekPickerProps } = props;
			return /* @__PURE__ */ jsx(WeekPickerInput, {
				...weekPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "quarter": {
			const { quarterPickerProps } = props;
			return /* @__PURE__ */ jsx(QuarterPickerInput, {
				...quarterPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		default: {
			const datePickerProps = props.mode === "date" || props.mode === void 0 ? props.datePickerProps : void 0;
			return /* @__PURE__ */ jsx(DatePickerInput, {
				valueFormat: localeConfig.dateFormat,
				...datePickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
	}
}
DateField.displayName = "DateField";
export { DateField as t };

//# sourceMappingURL=DateField-BZXTxuR_.js.map