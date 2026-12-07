import type { TinyMCEToolbarMode } from '@/shared/ui/forms/TinyMCEEditor/types';

export const TINYMCE_FREE_PLUGINS = [
    'advlist',
    'autolink',
    'lists',
    'link',
    'image',
    'charmap',
    'preview',
    'anchor',
    'searchreplace',
    'visualblocks',
    'code',
    'fullscreen',
    'insertdatetime',
    'media',
    'table',
    'help',
    'wordcount',
    'emoticons',
    'codesample',
    'quickbars',
    'directionality',
];

export const TINYMCE_TOOLBARS: Record<TinyMCEToolbarMode, string> = {
    basic: 'undo redo | bold italic underline | bullist numlist | link removeformat',
    standard:
        'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image table | removeformat code fullscreen',
    full:
        'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table codesample emoticons charmap | searchreplace preview code fullscreen help',
};

export function getTinyMceInitConfig(options: {
    target: HTMLElement;
    placeholder?: string;
    toolbar: TinyMCEToolbarMode;
    minHeight: number;
    maxHeight?: number;
    menubar: boolean;
    readOnly: boolean;
    isDark: boolean;
    useGplLicense?: boolean;
}) {
    return {
        target: options.target,
        ...(options.useGplLicense !== false ? { license_key: 'gpl' } : {}),
        menubar: options.menubar,
        plugins: TINYMCE_FREE_PLUGINS,
        toolbar: TINYMCE_TOOLBARS[options.toolbar],
        toolbar_mode: 'sliding',
        placeholder: options.placeholder,
        min_height: options.minHeight,
        ...(options.maxHeight ? { max_height: options.maxHeight } : {}),
        readonly: options.readOnly,
        skin: options.isDark ? 'oxide-dark' : 'oxide',
        content_css: options.isDark ? 'dark' : 'default',
        automatic_uploads: true,
        file_picker_types: 'image media',
        image_advtab: true,
        image_caption: true,
        quickbars_selection_toolbar:
            'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
        branding: false,
        promotion: false,
        convert_urls: false,
        relative_urls: false,
        content_style:
            'body { font-family: Arial, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 15px; line-height: 1.6; } img { max-width: 100%; height: auto; }',
    };
}
