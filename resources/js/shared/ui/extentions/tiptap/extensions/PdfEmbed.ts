import { Node, mergeAttributes } from '@tiptap/core';

export interface PdfEmbedAttributes {
    src: string;
    title?: string;
    width?: string;
    height?: string;
}

declare module '@tiptap/core' {
    interface Commands<ReturnType> {
        pdfEmbed: {
            insertPdfEmbed: (attributes: PdfEmbedAttributes) => ReturnType;
        };
    }
}

export const PdfEmbed = Node.create({
    name: 'pdfEmbed',
    group: 'block',
    atom: true,
    selectable: true,
    draggable: true,

    addAttributes() {
        return {
            src: { default: null },
            title: { default: 'PDF document' },
            width: { default: '100%' },
            height: { default: '640px' },
        };
    },

    parseHTML() {
        return [{ tag: 'div[data-type="pdf-embed"]' }];
    },

    renderHTML({ HTMLAttributes }) {
        const { src, title, width, height } = HTMLAttributes;

        return [
            'div',
            mergeAttributes({
                'data-type': 'pdf-embed',
                class: 'tiptap-pdf-embed',
            }),
            [
                'iframe',
                {
                    src,
                    title,
                    width,
                    height,
                    loading: 'lazy',
                    referrerpolicy: 'no-referrer',
                },
            ],
        ];
    },

    addCommands() {
        return {
            insertPdfEmbed:
                (attributes) =>
                ({ commands }) =>
                    commands.insertContent({
                        type: this.name,
                        attrs: attributes,
                    }),
        };
    },
});

export default PdfEmbed;
