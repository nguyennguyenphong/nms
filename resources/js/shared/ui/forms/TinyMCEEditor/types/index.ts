export type TinyMCEToolbarMode = 'basic' | 'standard' | 'full';

export interface TinyMCEEditorProps {
    label?: string;
    description?: string;
    placeholder?: string;
    value?: string;
    defaultValue?: string;
    onChange?: (html: string) => void;
    error?: string;
    required?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    toolbar?: TinyMCEToolbarMode;
    minHeight?: number;
    maxHeight?: number;
    menubar?: boolean;
    apiKey?: string;
    uploadUrl?: string;
    uploadContext?: string;
    onImageUpload?: (file: File) => Promise<string>;
    onUploadError?: (error: unknown) => void;
    numberImage?: number;
    maxMediaFiles?: number;
    className?: string;
}
