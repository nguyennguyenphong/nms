import { Node, mergeAttributes } from '@tiptap/core';

export interface FileAttachmentAttributes {
    url: string;
    fileName: string;
    mimeType?: string;
    fileSize?: number;
}

declare module '@tiptap/core' {
    interface Commands<ReturnType> {
        fileAttachment: {
            insertFileAttachment: (
                attributes: FileAttachmentAttributes,
            ) => ReturnType;
        };
    }
}

export const FileAttachment = Node.create({
    name: 'fileAttachment',
    group: 'block',
    atom: true,
    selectable: true,
    draggable: true,

    addAttributes() {
        return {
            url: { default: null },
            fileName: { default: 'Tệp đính kèm' },
            mimeType: { default: 'application/octet-stream' },
            fileSize: { default: null },
        };
    },

    parseHTML() {
        return [{ tag: 'div[data-type="file-attachment"]' }];
    },

    renderHTML({ HTMLAttributes }) {
        const { url, fileName, mimeType, fileSize } = HTMLAttributes;
        const sizeLabel =
            typeof fileSize === 'number'
                ? `${(fileSize / 1024 / 1024).toFixed(2)} MB`
                : '';

        return [
            'div',
            mergeAttributes({
                'data-type': 'file-attachment',
                class: 'tiptap-file-attachment',
                'data-mime-type': mimeType,
                'data-file-size': fileSize,
            }),
            [
                'a',
                {
                    href: url,
                    target: '_blank',
                    rel: 'noopener noreferrer',
                    download: fileName,
                },
                fileName,
            ],
            ...(sizeLabel ? [['span', {}, ` (${sizeLabel})`]] : []),
        ];
    },

    addCommands() {
        return {
            insertFileAttachment:
                (attributes) =>
                ({ commands }) =>
                    commands.insertContent({
                        type: this.name,
                        attrs: attributes,
                    }),
        };
    },
});

export default FileAttachment;
