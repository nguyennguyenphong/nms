import type { Editor, Extensions } from '@tiptap/react';
import type { ReactNode } from 'react';

export type TipTapToolbarMode = 'basic' | 'full';

export interface UploadedMedia {
    url: string;
    name: string;
    mimeType: string;
    size: number;
}

export interface TipTapRichEditorProps {
    value?: string;
    defaultValue?: string;
    onChange?: (html: string) => void;
    onJsonChange?: (json: Record<string, unknown>) => void;

    label?: string;
    description?: string;
    placeholder?: string;
    error?: ReactNode;
    required?: boolean;

    disabled?: boolean;
    readOnly?: boolean;

    minHeight?: number;
    maxHeight?: number;

    toolbar?: TipTapToolbarMode;
    showFooter?: boolean;
    showWordCount?: boolean;
    showCharacterCount?: boolean;
    showTableOfContents?: boolean;
    maxLength?: number;

    extensions?: Extensions;

    onImageUpload?: (file: File) => Promise<string>;
    onFileUpload?: (file: File) => Promise<{ url: string; name?: string }>;
    onAudioUpload?: (file: File) => Promise<string>;
    onVideoUpload?: (file: File) => Promise<string>;
    onUploadFile?: (
        file: File,
        kind: 'image' | 'audio' | 'video' | 'attachment',
    ) => Promise<string>;
    uploadUrl?: string;
    uploadContext?: string;
    onUploadError?: (error: unknown) => void;
    onReady?: (editor: Editor) => void;
    className?: string;
}
