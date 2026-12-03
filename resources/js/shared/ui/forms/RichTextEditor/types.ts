import type { ReactNode } from 'react';
import type { Extensions, Editor } from '@tiptap/react';

export type RichTextEditorToolbarPreset =
    | 'full'
    | 'standard'
    | 'minimal'
    | 'none';

export interface ImageUploadResult {
    src: string;
    alt?: string;
    title?: string;
}

export interface RichTextEditorFieldProps {
    value?: string;
    defaultValue?: string;

    onChange?: (value: string) => void;

    label?: ReactNode;
    description?: ReactNode;
    error?: ReactNode;

    placeholder?: string;

    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;

    minHeight?: number;
    maxHeight?: number;

    toolbar?: RichTextEditorToolbarPreset;

    stickyToolbar?: boolean;
    stickyOffset?: number | string;

    showFooter?: boolean;
    showWordCount?: boolean;
    showCharacterCount?: boolean;

    maxLength?: number;

    onImageUpload?: (
        file: File
    ) => Promise<ImageUploadResult>;

    onImageUploadError?: (
        file: File,
        error: unknown
    ) => void;

    extensions?: Extensions;

    renderToolbar?: (editor: Editor) => ReactNode;
    onReady?: (editor: Editor) => void;

    className?: string;
}
