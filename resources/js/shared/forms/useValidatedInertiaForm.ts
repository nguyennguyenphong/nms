import { useForm, type InertiaFormProps } from '@inertiajs/react';
import type { FormDataKeys, FormDataType, VisitOptions } from '@inertiajs/core';
import {
    useCallback,
    useEffect,
    useMemo,
    useState,
    type SyntheticEvent,
} from 'react';
import type { ZodType } from 'zod';

import {
    mergeFormErrors,
    validateWithZod,
} from '@/shared/forms/zodValidation';
import type { FieldErrorAliasMap } from '@/shared/types/forms';

export interface UseValidatedInertiaFormOptions<
    TForm extends FormDataType<TForm>,
> {
    initialValues: TForm;
    schema?: ZodType<unknown>;
    errorAliases?: FieldErrorAliasMap<TForm & Record<string, unknown>>;
    warnUnsavedChanges?: boolean;
}

export interface SubmitInertiaFormOptions {
    actionUrl: string;
    method?: 'post' | 'put' | 'patch' | 'delete';
    visitOptions?: VisitOptions;
}

export interface ValidatedInertiaFormReturn<TForm extends FormDataType<TForm>>
    extends Omit<InertiaFormProps<TForm>, 'errors'> {
    errors: Partial<Record<keyof TForm & string, string>> &
        Record<string, string | undefined>;
    clientErrors: Record<string, string>;
    setField: <K extends keyof TForm>(key: K, value: TForm[K]) => void;
    validate: () => boolean;
    clearClientErrors: (...fields: Array<keyof TForm & string>) => void;
    submitWithValidation: (
        options: SubmitInertiaFormOptions,
    ) => (event?: SyntheticEvent) => void;
}

export function useValidatedInertiaForm<TForm extends FormDataType<TForm>>({
    initialValues,
    schema,
    errorAliases,
    warnUnsavedChanges = false,
}: UseValidatedInertiaFormOptions<TForm>): ValidatedInertiaFormReturn<TForm> {
    const form = useForm<TForm>(initialValues);
    const [clientErrors, setClientErrors] = useState<Record<string, string>>(
        {},
    );

    const clearClientErrors = useCallback(
        (...fields: Array<keyof TForm & string>) => {
            setClientErrors((prev) => {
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
        <K extends keyof TForm>(key: K, value: TForm[K]) => {
            form.setData((current) => ({
                ...current,
                [key]: value,
            }));
            const fieldName = String(key) as keyof TForm & string;
            clearClientErrors(fieldName);
            const errorKey = fieldName as FormDataKeys<TForm>;
            if (
                (form.errors as Record<string, string | undefined>)[fieldName]
            ) {
                form.clearErrors(errorKey);
            }
        },
        [clearClientErrors, form],
    );

    const validate = useCallback((): boolean => {
        if (!schema) {
            setClientErrors({});
            return true;
        }

        const result = validateWithZod(schema, form.data);
        if (result.success) {
            setClientErrors({});
            return true;
        }

        setClientErrors(result.errors);
        return false;
    }, [form.data, schema]);

    const submitWithValidation = useCallback(
        ({
            actionUrl,
            method = 'post',
            visitOptions,
        }: SubmitInertiaFormOptions) =>
            (event?: SyntheticEvent) => {
                event?.preventDefault();

                // Duplicate submission prevention
                if (form.processing) {
                    return;
                }

                if (!validate()) {
                    return;
                }

                const mergedVisitOptions: VisitOptions = {
                    preserveScroll: true,
                    ...visitOptions,
                };

                switch (method) {
                    case 'put':
                        form.put(actionUrl, mergedVisitOptions);
                        break;
                    case 'patch':
                        form.patch(actionUrl, mergedVisitOptions);
                        break;
                    case 'delete':
                        form.delete(actionUrl, mergedVisitOptions);
                        break;
                    case 'post':
                    default:
                        form.post(actionUrl, mergedVisitOptions);
                        break;
                }
            },
        [form, validate],
    );

    useEffect(() => {
        if (!warnUnsavedChanges || typeof window === 'undefined') {
            return;
        }

        const handleBeforeUnload = (event: BeforeUnloadEvent) => {
            if (form.isDirty && !form.processing) {
                event.preventDefault();
            }
        };

        window.addEventListener('beforeunload', handleBeforeUnload);
        return () => {
            window.removeEventListener('beforeunload', handleBeforeUnload);
        };
    }, [form.isDirty, form.processing, warnUnsavedChanges]);

    const mergedErrors = useMemo(
        () =>
            mergeFormErrors<TForm & Record<string, unknown>>(
                form.errors as Partial<Record<string, string>>,
                clientErrors,
                errorAliases,
            ),
        [clientErrors, errorAliases, form.errors],
    );

    return {
        ...form,
        errors: mergedErrors,
        clientErrors,
        setField,
        validate,
        clearClientErrors,
        submitWithValidation,
    };
}
