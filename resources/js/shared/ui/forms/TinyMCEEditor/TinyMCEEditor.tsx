import { useEffect, useRef } from 'react';
import {
    Box,
    Input,
    Skeleton,
    Stack,
    Text,
    useMantineColorScheme,
} from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import { getTinyMceInitConfig } from '@/shared/ui/forms/TinyMCEEditor/config/tinymceConfig';
import { useTinyMceScript } from '@/shared/ui/forms/TinyMCEEditor/hooks/useTinyMceScript';
import type { TinyMCEEditorProps } from '@/shared/ui/forms/TinyMCEEditor/types';
import { uploadTinyMceImage } from '@/shared/ui/forms/TinyMCEEditor/utils/uploadTinyMceFile';

interface TinyMCEInstance {
    getContent: () => string;
    setContent: (html: string) => void;
    on: (event: string, callback: () => void) => void;
    remove: () => void;
    mode?: { set: (mode: 'design' | 'readonly') => void };
}

interface TinyMCEGlobal {
    init: (config: Record<string, unknown>) => Promise<TinyMCEInstance[]>;
}

export default function TinyMCEEditor({
    label,
    description,
    placeholder,
    value,
    defaultValue = '',
    onChange,
    error,
    required = false,
    disabled = false,
    readOnly = false,
    toolbar = 'full',
    minHeight = 420,
    maxHeight,
    menubar = true,
    apiKey,
    uploadUrl,
    uploadContext,
    onImageUpload,
    onUploadError,
    className,
}: TinyMCEEditorProps) {
    const { t } = useTranslation();
    const { colorScheme } = useMantineColorScheme();
    const isDark = colorScheme === 'dark';

    const hostRef = useRef<HTMLTextAreaElement | null>(null);
    const editorRef = useRef<TinyMCEInstance | null>(null);
    const onChangeRef = useRef(onChange);
    const initialContentRef = useRef(value ?? defaultValue ?? '');

    useEffect(() => {
        onChangeRef.current = onChange;
    }, [onChange]);

    const { ready, loadError } = useTinyMceScript(apiKey);

    useEffect(() => {
        if (!ready || !hostRef.current) return;

        const tinymce = (window as unknown as { tinymce?: TinyMCEGlobal })
            .tinymce;
        if (!tinymce) return;

        let disposed = false;

        const config = {
            ...getTinyMceInitConfig({
                target: hostRef.current,
                placeholder,
                toolbar,
                minHeight,
                maxHeight,
                menubar,
                readOnly: disabled || readOnly,
                isDark,
            }),
            images_upload_handler: (blobInfo: {
                blob: () => Blob;
                filename: () => string;
            }) =>
                uploadTinyMceImage({
                    blob: blobInfo.blob(),
                    filename: blobInfo.filename(),
                    uploadUrl,
                    uploadContext,
                    onImageUpload,
                    onUploadError,
                    errorTitle: t('notifications.error'),
                }),
            setup: (editor: TinyMCEInstance) => {
                editor.on('init', () => {
                    if (disposed) return;
                    if (initialContentRef.current) {
                        editor.setContent(initialContentRef.current);
                    }
                });

                editor.on('change input undo redo', () => {
                    onChangeRef.current?.(editor.getContent());
                });
            },
        };

        void tinymce.init(config).then((editors) => {
            if (disposed) {
                editors.forEach((ed) => ed.remove());
                return;
            }
            editorRef.current = editors[0] ?? null;
        });

        return () => {
            disposed = true;
            if (editorRef.current) {
                editorRef.current.remove();
                editorRef.current = null;
            }
        };
    }, [
        ready,
        isDark,
        toolbar,
        minHeight,
        maxHeight,
        menubar,
        placeholder,
        disabled,
        readOnly,
        uploadUrl,
        uploadContext,
        onImageUpload,
        onUploadError,
        t,
    ]);

    useEffect(() => {
        const editor = editorRef.current;
        if (!editor || value === undefined) return;

        if (value !== editor.getContent()) {
            editor.setContent(value);
        }
    }, [value]);

    return (
        <Input.Wrapper
            label={label}
            description={description}
            error={error}
            required={required}
            className={className}
        >
            <Stack gap={6} mt={4}>
                {!ready && !loadError && (
                    <Skeleton height={minHeight} radius="md" />
                )}

                {loadError && (
                    <Text c="red" size="sm">
                        {loadError}
                    </Text>
                )}

                <Box style={{ display: ready ? 'block' : 'none' }}>
                    <textarea
                        ref={hostRef}
                        defaultValue={value ?? defaultValue}
                    />
                </Box>
            </Stack>
        </Input.Wrapper>
    );
}
