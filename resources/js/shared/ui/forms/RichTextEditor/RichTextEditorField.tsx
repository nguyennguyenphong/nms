import {
    Stack,
} from '@mantine/core';

import {
    RichTextEditor as MantineRichTextEditor,
} from '@mantine/tiptap';

import {
    useEditor,
    type Extensions,
} from '@tiptap/react';

import {
    useEffect,
    useMemo,
    useState,
} from 'react';

import DefaultToolbar from '@/shared/ui/forms/RichTextEditor/toolbar/DefaultToolbar';
import EditorFooter from '@/shared/ui/forms/RichTextEditor/components/EditorFooter';

import { createEditorExtensions } from '@/shared/ui/forms/RichTextEditor/extensions/createEditorExtensions';

import type {
    RichTextEditorFieldProps,
} from '@/shared/ui/forms/RichTextEditor/types';

import '@/shared/ui/forms/RichTextEditor/styles/editor.css';
import AppText from '@/shared/ui/typography/AppText';

const EMPTY_EXTENSIONS: Extensions = [];

export default function RichTextEditorField({
    value,
    defaultValue = '',

    onChange,

    label,
    description,
    error,

    placeholder = 'Nhập nội dung tại đây...',

    disabled = false,
    readOnly = false,
    required = false,

    minHeight = 280,
    maxHeight,

    toolbar = 'full',
    stickyToolbar = false,
    stickyOffset = 0,

    showFooter = true,
    showWordCount = true,
    showCharacterCount = true,

    maxLength,

    onImageUpload,
    onImageUploadError,

    extensions: customExtensions = EMPTY_EXTENSIONS,

    renderToolbar,
    onReady,

    className,
}: RichTextEditorFieldProps) {
    const [internalValue, setInternalValue] = useState(defaultValue);

    const isControlled = value !== undefined;

    const currentValue = isControlled
        ? value
        : internalValue;

    const extensions = useMemo(
        () => [
            ...createEditorExtensions({
                placeholder,
                onImageUpload,
                onImageUploadError,
            }),
            ...customExtensions,
        ],
        [
            placeholder,
            onImageUpload,
            onImageUploadError,
            customExtensions,
        ],
    );

    const editor = useEditor({
        extensions,
        content: currentValue,

        immediatelyRender: false,
        shouldRerenderOnTransaction: true,

        editable: !disabled && !readOnly,

        editorProps: {
            attributes: {
                class: 'app-rich-text-editor__content',
                spellcheck: 'true',
                'aria-label': typeof label === 'string'
                    ? label
                    : 'Rich text editor',
            },
        },

        onUpdate: ({ editor: currentEditor }) => {
            const html = currentEditor.getHTML();

            if (!isControlled) {
                setInternalValue(html);
            }

            onChange?.(html);
        },
    });

    // Synchronize external value.
    useEffect(() => {
        if (!editor || !isControlled) {
            return;
        }

        if (value !== editor.getHTML()) {
            editor.commands.setContent(value ?? '', {
                emitUpdate: false,
            });
        }
    }, [editor, value, isControlled]);

    // Synchronize editable state.
    useEffect(() => {
        editor?.setEditable(!disabled && !readOnly);
    }, [editor, disabled, readOnly]);

    // Notify when editor is ready.
    useEffect(() => {
        if (editor) {
            onReady?.(editor);
        }
    }, [editor, onReady]);

    const text = editor?.getText() ?? '';

    const characterCount = text.length;

    const wordCount = text.trim()
        ? text.trim().split(/\s+/u).length
        : 0;

    const isLimitReached = (
        maxLength !== undefined &&
        characterCount > maxLength
    );

    return (
        <Stack
            gap={6}
            w="100%"
            miw={0}
            className="app-rich-text-editor-field"
        >
            {(label || description) && (
                <Stack gap={4}>
                    {label && (
                        <AppText
                            component="label"
                            fw={600}
                            size="sm"
                        >
                            {label}
                            {required && (
                                <AppText
                                    component="span"
                                    c="red"
                                    ml={4}
                                >
                                    *
                                </AppText>
                            )}
                        </AppText>
                    )}

                    {description && (
                        <AppText size="xs" c="dimmed">
                            {description}
                        </AppText>
                    )}
                </Stack>
            )}

            <MantineRichTextEditor
                editor={editor}
                className={[
                    'app-rich-text-editor',
                    className,
                ].filter(Boolean).join(' ')}
                variant="default"
                withTypographyStyles={false}
                styles={{
                    root: {
                        width: '100%',
                        minWidth: 0,
                    },
                    content: {
                        minHeight,
                        maxHeight,
                        overflowY: maxHeight
                            ? 'auto'
                            : undefined,
                        fontSize: '14px',
                    },
                }}
            >
                {renderToolbar ? (
                    editor && renderToolbar(editor)
                ) : (
                    <DefaultToolbar
                        preset={toolbar}
                        sticky={stickyToolbar}
                        stickyOffset={stickyOffset}
                        enableImageUpload={Boolean(onImageUpload)}
                    />
                )}

                <MantineRichTextEditor.Content />
            </MantineRichTextEditor>

            {showFooter && (
                <EditorFooter
                    wordCount={wordCount}
                    characterCount={characterCount}
                    maxLength={maxLength}
                    showWordCount={showWordCount}
                    showCharacterCount={showCharacterCount}
                    readOnly={readOnly}
                    isLimitReached={isLimitReached}
                />
            )}

            {error && (
                <AppText
                    size="xs"
                    c="red"
                    role="alert"
                >
                    {error}
                </AppText>
            )}
        </Stack>
    );
}
