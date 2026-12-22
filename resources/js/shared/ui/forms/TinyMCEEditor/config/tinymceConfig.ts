import type { TinyMCEToolbarMode } from '@/shared/ui/forms/TinyMCEEditor/types';

export const TINYMCE_FREE_PLUGINS = [
    'accordion',
    'advlist',
    'anchor',
    'autolink',
    'autosave',
    'charmap',
    'code',
    'codesample',
    'directionality',
    'emoticons',
    'fullscreen',
    'help',
    'image',
    'insertdatetime',
    'link',
    'lists',
    'media',
    'nonbreaking',
    'pagebreak',
    'preview',
    'quickbars',
    'searchreplace',
    'table',
    'visualblocks',
    'visualchars',
    'wordcount',
];

export const TINYMCE_TOOLBARS: Record<TinyMCEToolbarMode, string> = {
    basic: 'undo redo | bold italic underline | bullist numlist | link removeformat',
    standard:
        'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image uploadpdf table | removeformat code fullscreen',
    full:
        'undo redo restoredraft | blocks fontfamily fontsize lineheight | bold italic underline strikethrough subscript superscript | forecolor backcolor removeformat | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media uploadpdf table accordion blockquote hr nonbreaking pagebreak | codesample emoticons charmap insertdatetime anchor | ltr rtl | searchreplace visualblocks visualchars preview code fullscreen help',
};

const DEFAULT_FONT_STACK =
    "'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'";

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
    fontFamily?: string;
    fontSize?: string;
    fontColor?: string | null;
}) {
    const resolvedFontFamily =
        options.fontFamily && options.fontFamily.trim() !== ''
            ? options.fontFamily.trim()
            : DEFAULT_FONT_STACK;
    const resolvedFontSize = options.fontSize ?? '14px';
    const colorRule =
        !options.isDark && options.fontColor
            ? ` color: ${options.fontColor};`
            : '';

    return {
        target: options.target,
        ...(options.useGplLicense !== false ? { license_key: 'gpl' } : {}),
        menubar: options.menubar,
        plugins: TINYMCE_FREE_PLUGINS,
        toolbar: TINYMCE_TOOLBARS[options.toolbar],
        toolbar_mode: 'sliding',
        contextmenu: 'link image table',
        placeholder: options.placeholder,
        min_height: options.minHeight,
        ...(options.maxHeight ? { max_height: options.maxHeight } : {}),
        resize: true,
        readonly: options.readOnly,
        skin: options.isDark ? 'oxide-dark' : 'oxide',
        content_css: options.isDark ? 'dark' : 'default',
        automatic_uploads: true,
        paste_data_images: true,
        file_picker_types: 'file image media',
        image_advtab: true,
        image_caption: true,
        link_default_target: '_blank',
        link_assume_external_targets: true,
        autosave_ask_before_unload: false,
        autosave_interval: '30s',
        autosave_retention: '20m',
        quickbars_selection_toolbar:
            'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
        quickbars_insert_toolbar: 'quickimage quicktable hr pagebreak',
        font_family_formats: `System Default=${resolvedFontFamily}; Instrument Sans="Instrument Sans",sans-serif; Arial=arial,helvetica,sans-serif; Georgia=georgia,palatino,serif; Times New Roman="times new roman",times,serif; Courier New="courier new",courier,monospace`,
        font_size_formats: '12px 14px 15px 16px 18px 20px 24px 28px 32px 36px',
        branding: false,
        promotion: false,
        convert_urls: false,
        relative_urls: false,
        content_style: `body { font-family: ${resolvedFontFamily}; font-size: ${resolvedFontSize}; line-height: 1.6;${colorRule} } img { max-width: 100%; height: auto; }`,
    };
}
