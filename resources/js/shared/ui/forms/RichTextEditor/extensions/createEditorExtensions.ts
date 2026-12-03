
import {
    Link,
    getUploadImageExtension,
} from '@mantine/tiptap';

import type { ImageUploadResult } from '@mantine/tiptap';

import StarterKit from '@tiptap/starter-kit';
import Placeholder from '@tiptap/extension-placeholder';
import Highlight from '@tiptap/extension-highlight';
import TextAlign from '@tiptap/extension-text-align';
import Superscript from '@tiptap/extension-superscript';
import Subscript from '@tiptap/extension-subscript';
import { TextStyle } from '@tiptap/extension-text-style';
import Color from '@tiptap/extension-color';
import FontFamily from '@tiptap/extension-font-family';
import { TableKit } from '@tiptap/extension-table';
import TaskList from '@tiptap/extension-task-list';
import TaskItem from '@tiptap/extension-task-item';

import {
    getTaskListExtension,
} from '@mantine/tiptap';

import Image from '@tiptap/extension-image';

interface CreateEditorExtensionsOptions {
    placeholder?: string;

    onImageUpload?: (
        file: File
    ) => Promise<ImageUploadResult>;

    onImageUploadError?: (
        file: File,
        error: unknown
    ) => void;
}

export function createEditorExtensions({
    placeholder = 'Start writing...',
    onImageUpload,
    onImageUploadError,
}: CreateEditorExtensionsOptions = {}) {
    const extensions = [
        StarterKit.configure({
            link: false,
        }),

        Link.configure({
            openOnClick: false,
            autolink: true,
            defaultProtocol: 'https',
        }),

        Placeholder.configure({
            placeholder,
            emptyEditorClass: 'is-editor-empty',
        }),

        Highlight.configure({
            multicolor: true,
        }),

        TextAlign.configure({
            types: ['heading', 'paragraph'],
            alignments: [
                'left',
                'center',
                'right',
                'justify',
            ],
        }),

        Superscript,
        Subscript,

        TextStyle,
        Color,
        FontFamily,

        TableKit.configure({
            table: {
                resizable: true,
            },
        }),

        getTaskListExtension(TaskList),

        TaskItem.configure({
            nested: true,
        }),
    ];

    if (onImageUpload) {
        extensions.push(
            getUploadImageExtension(Image, {
                onImageUpload,
                onImageUploadError,
            })
        );
    }

    return extensions;
}
