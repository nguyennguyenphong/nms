import type { DateFieldMode } from '@/shared/ui/forms/DateField/DateField.types';

export const DATE_FIELD_MODES = {
    TIME: 'time',
    DATE: 'date',
    DATETIME: 'datetime',
    YEAR: 'year',
    WEEK: 'week',
    QUARTER: 'quarter',
} as const satisfies Record<string, DateFieldMode>;

export const DATE_FIELD_DEFAULTS = {
    date: {
        placeholder: 'Select date',
        valueFormat: 'DD-MM-YYYY',
    },

    time: {
        placeholder: 'Select time',
    },

    datetime: {
        placeholder: 'Select date and time',
        valueFormat: 'DD-MM-YYYY HH:mm',
    },

    year: {
        placeholder: 'Select year',
    },

    week: {
        placeholder: 'Select week',
        valueFormat: 'DD-MM-YYYY',
    },

    quarter: {
        placeholder: 'Select quarter',
    },
} as const;
