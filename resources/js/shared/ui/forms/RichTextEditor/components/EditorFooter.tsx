import AppText from '@/shared/ui/typography/AppText';
import {
    Group,
} from '@mantine/core';

interface EditorFooterProps {
    wordCount: number;
    characterCount: number;
    maxLength?: number;
    showWordCount?: boolean;
    showCharacterCount?: boolean;
    readOnly?: boolean;
    isLimitReached?: boolean;
}

export default function EditorFooter({
    wordCount,
    characterCount,
    maxLength,

    showWordCount = true,
    showCharacterCount = true,

    readOnly = false,
    isLimitReached = false,
}: EditorFooterProps) {
    return (
        <Group
            justify="space-between"
            align="center"
            gap="sm"
            className="app-rich-text-editor__footer"
        >
            <Group gap="md">
                {showWordCount && (
                    <AppText size="xs" c="dimmed">
                        {wordCount} từ
                    </AppText>
                )}

                {showCharacterCount && (
                    <AppText
                        size="xs"
                        c={isLimitReached ? 'red' : 'dimmed'}
                    >
                        {characterCount}
                        {maxLength !== undefined
                            ? ` / ${maxLength} ký tự`
                            : ' ký tự'}
                    </AppText>
                )}
            </Group>

            {readOnly && (
                <AppText size="xs" c="dimmed">
                    Chỉ đọc
                </AppText>
            )}
        </Group>
    );
}
