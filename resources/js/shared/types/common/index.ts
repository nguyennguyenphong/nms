export type SortDirection = 'asc' | 'desc';

export type Nullable<T> = T | null;

export interface BreadcrumbItem {
    readonly label: string;
    readonly href?: string;
}

export interface SelectOptionItem<TValue extends string = string> {
    readonly value: TValue;
    readonly label: string;
    readonly disabled?: boolean;
}
