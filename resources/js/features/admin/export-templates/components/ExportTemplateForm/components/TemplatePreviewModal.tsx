import { useMemo } from 'react';

import { useTranslation } from '@/shared/i18n';
import { AppModal, AppStack, FeedbackAlert } from '@/shared/ui';

interface TemplatePreviewModalProps {
    opened: boolean;
    onClose: () => void;
    htmlContent: string;
    cssContent: string;
    variablesJson: string;
    title?: string;
}

interface ParsedVariable {
    name?: string;
    label?: string;
    example?: string;
}

function buildPreviewDocument(
    htmlContent: string,
    cssContent: string,
    variablesJson: string,
): string {
    let renderedHtml = htmlContent || '';

    try {
        const parsed = JSON.parse(variablesJson || '[]') as unknown;
        if (Array.isArray(parsed)) {
            for (const item of parsed as ParsedVariable[]) {
                const name = typeof item?.name === 'string' ? item.name.trim() : '';
                if (!name) {
                    continue;
                }
                const sample =
                    typeof item.example === 'string' && item.example.trim() !== ''
                        ? item.example
                        : typeof item.label === 'string' && item.label.trim() !== ''
                            ? `[${item.label}]`
                            : `[${name}]`;
                const escaped = name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const bladeExpr = new RegExp(
                    `\\{\\{\\s*\\$${escaped}\\s*\\}\\}|\\{!!\\s*\\$${escaped}\\s*!!\\}`,
                    'g',
                );
                renderedHtml = renderedHtml.replace(bladeExpr, sample);
            }
        }
    } catch {
        // Ignore invalid JSON during preview; show raw HTML/CSS/JS.
    }

    const styleTag = cssContent.trim() !== '' ? `<style>${cssContent}</style>` : '';

    if (/<head[\s>]/i.test(renderedHtml)) {
        return renderedHtml.replace(/<\/head>/i, `${styleTag}</head>`);
    }

    return `<!DOCTYPE html><html><head><meta charset="utf-8"/>${styleTag}</head><body>${renderedHtml}</body></html>`;
}

export default function TemplatePreviewModal({
    opened,
    onClose,
    htmlContent,
    cssContent,
    variablesJson,
    title,
}: TemplatePreviewModalProps) {
    const { t } = useTranslation();

    const srcDoc = useMemo(
        () => buildPreviewDocument(htmlContent, cssContent, variablesJson),
        [htmlContent, cssContent, variablesJson],
    );

    return (
        <AppModal
            opened={opened}
            onClose={onClose}
            title={title || t('exportTemplates.previewTitle')}
            size="90%"
        >
            <AppStack gap="sm">
                <FeedbackAlert
                    color="blue"
                    variant="light"
                    title={t('exportTemplates.previewTitle')}
                >
                    {t('exportTemplates.previewHint')}
                </FeedbackAlert>

                <iframe
                    title={t('exportTemplates.previewTitle')}
                    srcDoc={srcDoc}
                    sandbox="allow-scripts"
                    style={{
                        width: '100%',
                        height: '70vh',
                        border: '1px solid var(--mantine-color-default-border)',
                        borderRadius: 'var(--mantine-radius-md)',
                        backgroundColor: '#ffffff',
                    }}
                />
            </AppStack>
        </AppModal>
    );
}
