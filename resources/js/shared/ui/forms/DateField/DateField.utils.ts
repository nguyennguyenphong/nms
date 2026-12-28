import type { DateFieldMode } from '@/shared/ui/forms/DateField/DateField.types';

export function getDateFieldDefaultPlaceholder(
    mode: DateFieldMode,
): string {
    const placeholders: Record<DateFieldMode, string> = {
        time: 'Select time',
        date: 'Select date',
        datetime: 'Select date and time',
        year: 'Select year',
        week: 'Select week',
        quarter: 'Select quarter',
    };

    return placeholders[mode];
}

export function isDateFieldMode(
    value: string,
): value is DateFieldMode {
    return [
        'time',
        'date',
        'datetime',
        'year',
        'week',
        'quarter',
    ].includes(value);
}
