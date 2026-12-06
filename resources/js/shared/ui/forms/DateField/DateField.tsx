import { useState } from 'react';
import { usePage } from '@inertiajs/react';

import {
    Input,
    Popover,
    TextInput,
} from '@mantine/core';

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
} from './DateField.types';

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

    const pageProps = usePage().props as { locale?: string };
    const effectiveLocale = locale ?? pageProps.locale ?? 'vi';
    const localeConfig = getDateLocaleConfig(effectiveLocale);

    const [prevDefaultValue, setPrevDefaultValue] =
        useState<DateFieldValue | undefined>(defaultValue);
    const [internalValue, setInternalValue] =
        useState<DateFieldValue>(defaultValue ?? null);

    const [timePickerOpened, setTimePickerOpened] =
        useState(false);

    if (value === undefined && defaultValue !== prevDefaultValue) {
        setPrevDefaultValue(defaultValue);
        setInternalValue(defaultValue ?? null);
    }

    const currentValue =
        value !== undefined ? value : internalValue;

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
                <Input.Wrapper
                    label={label}
                    description={description}
                    error={error}
                    required={required}
                    withAsterisk={withAsterisk}
                    className={className}
                    style={style}
                >
                    <Popover
                        opened={timePickerOpened}
                        onChange={setTimePickerOpened}
                        position="bottom-start"
                        shadow="md"
                        withinPortal
                        disabled={disabled || readOnly}
                    >
                        <Popover.Target>
                            <TextInput
                                name={name}
                                value={currentValue ?? ''}
                                placeholder={placeholder ?? localeConfig.timePlaceholder}
                                disabled={disabled}
                                readOnly
                                rightSection={
                                    <Input.ClearButton
                                        onClick={() => handleChange(null)}
                                        style={{
                                            display: clearable && currentValue
                                                ? undefined
                                                : 'none',
                                        }}
                                    />
                                }
                                onClick={() => setTimePickerOpened(true)}
                            />
                        </Popover.Target>

                        <Popover.Dropdown>
                            <TimePicker
                                {...timePickerProps}
                                value={currentValue ?? ''}
                                onChange={(nextValue) => {
                                    handleChange(nextValue);
                                }}
                                withSeconds={
                                    timePickerProps?.withSeconds
                                }
                            />
                        </Popover.Dropdown>
                    </Popover>
                </Input.Wrapper>
            );
        }

        case 'datetime': {
            const { dateTimePickerProps } = props;

            return (
                <DateTimePicker
                    valueFormat={localeConfig.dateTimeFormat}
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
