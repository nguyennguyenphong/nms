import { useState } from "react";
import { usePage } from "@inertiajs/react";
import { DatePickerInput, DateTimePicker, QuarterPickerInput, TimePicker, WeekPickerInput, YearPickerInput } from "@mantine/dates";
import { n as getDateLocaleConfig } from "../ssr.js";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/ui/forms/DateField/DateField.tsx
function DateField(props) {
	const { mode, label, description, error, required, withAsterisk, disabled, readOnly, clearable, placeholder, locale, value, defaultValue, onChange, className, style, name } = props;
	const pageProps = usePage().props;
	const effectiveLocale = locale ?? pageProps.locale ?? "vi";
	const localeConfig = getDateLocaleConfig(effectiveLocale, pageProps.systemSettings?.general?.date_format);
	const [prevDefaultValue, setPrevDefaultValue] = useState(defaultValue);
	const [internalValue, setInternalValue] = useState(defaultValue ?? null);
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
			return /* @__PURE__ */ jsx(TimePicker, {
				...timePickerProps,
				label,
				description,
				error,
				required,
				withAsterisk,
				disabled,
				readOnly,
				clearable,
				className,
				style,
				name,
				value: currentValue ?? "",
				defaultValue: void 0,
				onChange: (nextValue) => {
					handleChange(nextValue || null);
				}
			});
		}
		case "datetime": {
			const { dateTimePickerProps } = props;
			const resolvedFormat = dateTimePickerProps?.timePickerProps?.withSeconds ? `${localeConfig.dateFormat} HH:mm:ss` : localeConfig.dateTimeFormat;
			return /* @__PURE__ */ jsx(DateTimePicker, {
				valueFormat: resolvedFormat,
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

//# sourceMappingURL=DateField-g4jhSUNR.js.map