import type { ReactNode } from 'react';

export interface SeoFieldsValue {
    meta_title: string;
    meta_slug: string;
    meta_description: string;
    meta_keywords: string[];
    canonical_url: string;
}

export interface SeoFieldsProps {
    value: SeoFieldsValue;
    onChange: (value: SeoFieldsValue) => void;
    disabled?: boolean;
    readOnly?: boolean;
    errors?: Partial<Record<keyof SeoFieldsValue, ReactNode>>;
    showCharacterCount?: boolean;
    className?: string;
}
