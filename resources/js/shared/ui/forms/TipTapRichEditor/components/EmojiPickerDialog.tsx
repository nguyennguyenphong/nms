import { useMemo, useState } from 'react';
import {
    Grid,
    Modal,
    Stack,
    TextInput,
    Tooltip,
    UnstyledButton,
} from '@mantine/core';

const EMOJI_GROUPS = {
    'Biểu cảm': ['😀', '😃', '😄', '😁', '😊', '😍', '🥰', '🤔', '😢', '😭', '😎', '🙏'],
    'Hoạt động': ['🎉', '🎊', '🎯', '🏆', '🎓', '📚', '✍️', '💡', '🧘', '🪷'],
    'Biểu tượng': ['❤️', '💚', '💙', '✨', '⭐', '🔥', '✅', '❌', '⚠️', '📌'],
    'Thiên nhiên': ['🌸', '🌼', '🌻', '🌿', '🍀', '🌳', '🌞', '🌙', '🌈'],
} as const;

interface EmojiPickerDialogProps {
    opened: boolean;
    onClose: () => void;
    onSelect: (emoji: string) => void;
}

export default function EmojiPickerDialog({
    opened,
    onClose,
    onSelect,
}: EmojiPickerDialogProps) {
    const [query, setQuery] = useState('');

    const emojis = useMemo(
        () => Object.values(EMOJI_GROUPS).flat(),
        [],
    );

    const filtered = query
        ? emojis.filter((emoji) => emoji.includes(query))
        : emojis;

    return (
        <Modal
            opened={opened}
            onClose={onClose}
            title="Chèn biểu tượng cảm xúc"
            centered
            size="md"
        >
            <Stack gap="sm">
                <TextInput
                    placeholder="Tìm emoji (lọc theo ký tự)..."
                    value={query}
                    onChange={(event) => setQuery(event.currentTarget.value)}
                />

                <Grid gutter="xs">
                    {filtered.map((emoji, index) => (
                        <Grid.Col span={2} key={`${emoji}-${index}`}>
                            <Tooltip label={emoji}>
                                <UnstyledButton
                                    onClick={() => {
                                        onSelect(emoji);
                                        onClose();
                                    }}
                                    style={{
                                        width: '100%',
                                        padding: 8,
                                        textAlign: 'center',
                                        fontSize: 24,
                                        borderRadius: 8,
                                    }}
                                >
                                    {emoji}
                                </UnstyledButton>
                            </Tooltip>
                        </Grid.Col>
                    ))}
                </Grid>
            </Stack>
        </Modal>
    );
}
