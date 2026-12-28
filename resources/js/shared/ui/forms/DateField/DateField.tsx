import { useState } from 'react';
import { usePage } from '@inertiajs/react';

import {
    DatePickerInput,
    DateTimePicker,
    QuarterPickerInput,
    TimePicker,
    WeekPickerInput,
    YearPickerInput,
} from '@mantine/dates';

import { getDateLocaleConfig } from '@/shared/i18n/dateLocale';
import type {
    DateFieldProps,
    DateFieldValue,
} from '@/shared/ui/forms/DateField/DateField.types';

function DateField(props: DateFieldProps) {
    const {
        mode,
        label,
        description,
        error,
        required,
        withAsterisk,
        disabled,
        readOnly,
        clearable,
        placeholder,
        locale,
        value,
        defaultValue,
        onChange,
        className,
        style,
        name,
    } = props;

    const pageProps = usePage().props as {
        locale?: string;
        systemSettings?: {
            general?: {
                date_format?: string;
            };
        };
    };
    const effectiveLocale = locale ?? pageProps.locale ?? 'vi';
    const localeConfig = getDateLocaleConfig(
        effectiveLocale,
        pageProps.systemSettings?.general?.date_format,
    );

    const [prevDefaultValue, setPrevDefaultValue] =
        useState<DateFieldValue | undefined>(defaultValue);
    const [internalValue, setInternalValue] =
        useState<DateFieldValue>(defaultValue ?? null);

    if (value === undefined && defaultValue !== prevDefaultValue) {
        setPrevDefaultValue(defaultValue);
        setInternalValue(defaultValue ?? null);
    }

    const rawValue =
        value !== undefined ? value : internalValue;
    const currentValue = rawValue === '' ? null : rawValue;

    const handleChange = (nextValue: DateFieldValue) => {
        if (value === undefined) {
            setInternalValue(nextValue);
        }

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
        style,
    };

    switch (mode) {
        case 'time': {
            if (props.mode !== 'time') {
                return null;
            }

            const { timePickerProps } = props;

            return (
                <TimePicker
                    {...timePickerProps}
                    label={label}
                    description={description}
                    error={error}
                    required={required}
                    withAsterisk={withAsterisk}
                    disabled={disabled}
                    readOnly={readOnly}
                    clearable={clearable}
                    className={className}
                    style={style}
                    name={name}
                    value={currentValue ?? ''}
                    defaultValue={undefined}
                    onChange={(nextValue) => {
                        handleChange(nextValue || null);
                    }}
                />
            );
        }

        case 'datetime': {
            const { dateTimePickerProps } = props;
            const resolvedFormat = dateTimePickerProps?.timePickerProps?.withSeconds
                ? `${localeConfig.dateFormat} HH:mm:ss`
                : localeConfig.dateTimeFormat;

            return (
                <DateTimePicker
                    valueFormat={resolvedFormat}
                    {...dateTimePickerProps}
                    {...commonProps}
                    name={name}
                    value={currentValue}
                    defaultValue={undefined}
                    onChange={handleChange}
                    placeholder={placeholder}
                />
            );
        }

        case 'year': {
            const { yearPickerProps } = props;

            return (
                <YearPickerInput
                    {...yearPickerProps}
                    {...commonProps}
                    name={name}
                    value={currentValue}
                    defaultValue={undefined}
                    onChange={handleChange}
                    placeholder={placeholder}
                />
            );
        }

        case 'week': {
            const { weekPickerProps } = props;

            return (
                <WeekPickerInput
                    {...weekPickerProps}
                    {...commonProps}
                    name={name}
                    value={currentValue}
                    defaultValue={undefined}
                    onChange={handleChange}
                    placeholder={placeholder}
                />
            );
        }

        case 'quarter': {
            const { quarterPickerProps } = props;

            return (
                <QuarterPickerInput
                    {...quarterPickerProps}
                    {...commonProps}
                    name={name}
                    value={currentValue}
                    defaultValue={undefined}
                    onChange={handleChange}
                    placeholder={placeholder}
                />
            );
        }

        case 'date':
        default: {
            const datePickerProps =
                props.mode === 'date' || props.mode === undefined
                    ? props.datePickerProps
                    : undefined;

            return (
                <DatePickerInput
                    valueFormat={localeConfig.dateFormat}
                    {...datePickerProps}
                    {...commonProps}
                    name={name}
                    value={currentValue}
                    defaultValue={undefined}
                    onChange={handleChange}
                    placeholder={placeholder}
                />
            );
        }
    }
}

DateField.displayName = 'DateField';

export default DateField;
