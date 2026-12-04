import { mergeAttributes, Node } from '@tiptap/core';

export type ImageAlign = 'left' | 'center' | 'right' | 'full';

export interface FigureImageOptions {
    HTMLAttributes: Record<string, unknown>;
}

declare module '@tiptap/core' {
    interface Commands<ReturnType> {
        figureImage: {
            setFigureImage: (attrs: {
                src: string;
                alt?: string;
                caption?: string;
                align?: ImageAlign;
            }) => ReturnType;
            updateFigureImage: (attrs: {
                alt?: string;
                caption?: string;
                align?: ImageAlign;
            }) => ReturnType;
        };
    }
}

export const FigureImage = Node.create<FigureImageOptions>({
    name: 'figureImage',

    group: 'block',

    content: 'inline*',

    draggable: true,

    isolating: true,

    addOptions() {
        return {
            HTMLAttributes: {
                class: 'tiptap-figure',
            },
        };
    },

    addAttributes() {
        return {
            src: {
                default: null,
            },
            alt: {
                default: '',
            },
            caption: {
                default: '',
            },
            align: {
                default: 'center' as ImageAlign,
            },
        };
    },

    parseHTML() {
        return [
            {
                tag: 'figure[data-type="figure-image"]',
                getAttrs: (el) => {
                    const dom = el as HTMLElement;
                    const img = dom.querySelector('img');
                    const figcaption = dom.querySelector('figcaption');
                    return {
                        src: img?.getAttribute('src') ?? null,
                        alt: img?.getAttribute('alt') ?? '',
                        caption: figcaption?.textContent ?? '',
                        align:
                            (dom.getAttribute('data-align') as ImageAlign) ??
                            'center',
                    };
                },
            },
        ];
    },

    renderHTML({ HTMLAttributes, node }) {
        const align = (node.attrs.align as ImageAlign) ?? 'center';
        const src = node.attrs.src as string | null;
        const alt = (node.attrs.alt as string) ?? '';
        const caption = (node.attrs.caption as string) ?? '';

        if (!src) {
            return ['figure', mergeAttributes(this.options.HTMLAttributes, HTMLAttributes)];
        }

        const figureAttrs = mergeAttributes(
            this.options.HTMLAttributes,
            HTMLAttributes,
            {
                'data-type': 'figure-image',
                'data-align': align,
                class: `tiptap-figure tiptap-figure--${align}`,
            },
        );

        const imgAttrs: Record<string, string> = {
            src,
            alt,
            class: 'tiptap-figure-img',
            loading: 'lazy',
            decoding: 'async',
        };

        if (caption) {
            return [
                'figure',
                figureAttrs,
                ['img', imgAttrs],
                ['figcaption', { class: 'tiptap-figure-caption' }, caption],
            ];
        }

        return [
            'figure',
            figureAttrs,
            ['img', imgAttrs],
        ];
    },

    addCommands() {
        return {
            setFigureImage:
                (attrs) =>
                ({ commands }) => {
                    return commands.insertContent({
                        type: this.name,
                        attrs: {
                            src: attrs.src,
                            alt: attrs.alt ?? '',
                            caption: attrs.caption ?? '',
                            align: attrs.align ?? 'center',
                        },
                    });
                },
            updateFigureImage:
                (attrs) =>
                ({ commands }) => {
                    return commands.updateAttributes(this.name, attrs);
                },
        };
    },
});
