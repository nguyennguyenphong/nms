import { useCallback, useRef, useState, type SyntheticEvent } from 'react';
import type { ZodType } from 'zod';

import { validateWithZod } from '@/shared/forms/zodValidation';

export interface UseClientValidatedFormOptions<
    TValues extends Record<string, unknown>,
    TOutput = TValues,
> {
    initialValues: TValues;
    schema: ZodType<TOutput>;
}

export interface UseClientValidatedFormReturn<
    TValues extends Record<string, unknown>,
    TOutput = TValues,
> {
    values: TValues;
    errors: Partial<Record<keyof TValues & string, string>>;
    isSubmitting: boolean;
    setField: <K extends keyof TValues>(key: K, value: TValues[K]) => void;
    replaceValues: (next: TValues) => void;
    clearErrors: (...fields: Array<keyof TValues & string>) => void;
    reset: (nextValues?: TValues) => void;
    handleSubmit: (
        onValid: (data: TOutput) => void | Promise<void>,
    ) => (event?: SyntheticEvent) => Promise<void>;
}

export function useClientValidatedForm<
    TValues extends Record<string, unknown>,
    TOutput = TValues,
>({
    initialValues,
    schema,
}: UseClientValidatedFormOptions<
    TValues,
    TOutput
>): UseClientValidatedFormReturn<TValues, TOutput> {
    const initialRef = useRef<TValues>(initialValues);
    const submittingRef = useRef(false);
    const [values, setValues] = useState<TValues>(initialValues);
    const [errors, setErrors] = useState<
        Partial<Record<keyof TValues & string, string>>
    >({});
    const [isSubmitting, setIsSubmitting] = useState(false);

    const clearErrors = useCallback(
        (...fields: Array<keyof TValues & string>) => {
            setErrors((prev) => {
                if (Object.keys(prev).length === 0) {
                    return prev;
                }
                if (fields.length === 0) {
                    return {};
                }
                let changed = false;
                const next = { ...prev };
                for (const field of fields) {
                    if (field in next) {
                        delete next[field];
                        changed = true;
                    }
                }
                return changed ? next : prev;
            });
        },
        [],
    );

    const setField = useCallback(
        <K extends keyof TValues>(key: K, value: TValues[K]) => {
            setValues((prev) => ({
                ...prev,
                [key]: value,
            }));
            clearErrors(String(key) as keyof TValues & string);
        },
        [clearErrors],
    );

    const replaceValues = useCallback((next: TValues) => {
        setValues(next);
    }, []);

    const reset = useCallback((nextValues?: TValues) => {
        setValues(nextValues ?? initialRef.current);
        setErrors({});
    }, []);

    const handleSubmit = useCallback(
        (onValid: (data: TOutput) => void | Promise<void>) =>
            async (event?: SyntheticEvent) => {
                event?.preventDefault();

                if (submittingRef.current) {
                    return;
                }

                const result = validateWithZod(schema, values);
                if (!result.success) {
                    setErrors(
                        result.errors as Partial<
                            Record<keyof TValues & string, string>
                        >,
                    );
                    return;
                }

                setErrors({});
                submittingRef.current = true;
                setIsSubmitting(true);
                try {
                    await onValid(result.data);
                } finally {
                    submittingRef.current = false;
                    setIsSubmitting(false);
                }
            },
        [schema, values],
    );

    return {
        values,
        errors,
        isSubmitting,
        setField,
        replaceValues,
        clearErrors,
        reset,
        handleSubmit,
    };
}
