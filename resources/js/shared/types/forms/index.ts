export type FormValidationErrors<TValues extends Record<string, unknown>> = Partial<
    Record<keyof TValues & string, string>
> &
    Record<string, string | undefined>;

export type FieldErrorAliasMap<TValues extends Record<string, unknown>> = Partial<
    Record<keyof TValues & string, readonly string[]>
>;
