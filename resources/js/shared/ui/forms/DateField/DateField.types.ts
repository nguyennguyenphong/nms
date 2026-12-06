import type { CSSProperties, ReactNode } from 'react';

import {
    type DatePickerInputProps,
    type DateTimePickerProps,
    type QuarterPickerInputProps,
    type TimePickerProps,
    type WeekPickerInputProps,
    type YearPickerInputProps,
} from '@mantine/dates';
import type { SupportedLocale } from '@/shared/types/admin';

export type DateFieldMode =
    | 'time'
    | 'date'
    | 'datetime'
    | 'year'
    | 'week'
    | 'quarter';

export type DateFieldValue = string | null;

export interface DateFieldBaseProps {
    label?: ReactNode;
    description?: ReactNode;
    error?: ReactNode;

    required?: boolean;
    withAsterisk?: boolean;

    disabled?: boolean;
    readOnly?: boolean;
    clearable?: boolean;

    placeholder?: string;
    locale?: SupportedLocale;

    value?: DateFieldValue;
    defaultValue?: DateFieldValue;

    onChange?: (value: DateFieldValue) => void;

    className?: string;
    style?: CSSProperties;

    name?: string;
}

export type DateFieldProps =
    | (DateFieldBaseProps & {
        mode: 'time';
        timePickerProps?: Omit<
            TimePickerProps,
            'value' | 'onChange'
        >;
    })
    | (DateFieldBaseProps & {
        mode?: 'date';
        datePickerProps?: Omit<
            DatePickerInputProps,
            'value' | 'defaultValue' | 'onChange'
        >;
    })
    | (DateFieldBaseProps & {
        mode: 'datetime';
        dateTimePickerProps?: Omit<
            DateTimePickerProps,
            'value' | 'defaultValue' | 'onChange'
        >;
    })
    | (DateFieldBaseProps & {
        mode: 'year';
        yearPickerProps?: Omit<
            YearPickerInputProps,
            'value' | 'defaultValue' | 'onChange'
        >;
    })
    | (DateFieldBaseProps & {
        mode: 'week';
        weekPickerProps?: Omit<
            WeekPickerInputProps,
            'value' | 'defaultValue' | 'onChange'
        >;
    })
    | (DateFieldBaseProps & {
        mode: 'quarter';
        quarterPickerProps?: Omit<
            QuarterPickerInputProps,
            'value' | 'defaultValue' | 'onChange'
        >;
    });
    