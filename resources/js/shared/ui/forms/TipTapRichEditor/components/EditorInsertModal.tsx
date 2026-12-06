import { useMemo, useState } from 'react';
import {
    Alert,
    Button,
    Checkbox,
    FileInput,
    Group,
    Modal,
    Stack,
    Tabs,
    Text,
    TextInput,
} from '@mantine/core';
import {
    IconAlertCircle,
    IconFileUpload,
    IconLink,
    IconUpload,
    IconVideo,
    IconVolume,
} from '@tabler/icons-react';

export type InsertModalKind = 'link' | 'audio' | 'video' | 'attachment';

export interface LinkPayload {
    href: string;
    label?: string;
    openInNewTab: boolean;
}

export interface EditorInsertModalProps {
    kind: InsertModalKind | null;
    opened: boolean;
    onClose: () => void;
    initialUrl?: string;
    initialLabel?: string;
    hasExistingLink?: boolean;
    onRemoveLink?: () => void;
    onConfirmUrl: (kind: InsertModalKind, payload: LinkPayload) => void;
    onUploadFile?: (
        file: File,
        kind: Exclude<InsertModalKind, 'link'>,
    ) => Promise<string>;
    maxFileSizeMb?: number;
}

const KIND_META: Record<
    InsertModalKind,
    {
        title: string;
        urlLabel: string;
        urlPlaceholder: string;
        accept: string;
        allowedMimes: string[];
        defaultMaxMb: number;
    }
> = {
    link: {
        title: 'Chèn / Chỉnh sửa liên kết',
        urlLabel: 'Địa chỉ liên kết (URL)',
        urlPlaceholder: 'https://example.com',
        accept: '',
        allowedMimes: [],
        defaultMaxMb: 10,
    },
    audio: {
        title: 'Chèn tệp âm thanh',
        urlLabel: 'URL âm thanh (MP3, WAV, OGG...)',
        urlPlaceholder: 'https://cdn.example.com/audio.mp3',
        accept: 'audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/aac,audio/mp4',
        allowedMimes: [
            'audio/mpeg',
            'audio/mp3',
            'audio/wav',
            'audio/x-wav',
            'audio/ogg',
            'audio/aac',
            'audio/mp4',
        ],
        defaultMaxMb: 50,
    },
    video: {
        title: 'Nhúng Video (YouTube / Twitch)',
        urlLabel: 'URL video YouTube hoặc Twitch',
        urlPlaceholder: 'https://www.youtube.com/watch?v=...',
        accept: 'video/mp4,video/webm,video/ogg',
        allowedMimes: ['video/mp4', 'video/webm', 'video/ogg'],
        defaultMaxMb: 100,
    },
    attachment: {
        title: 'Đính kèm tệp tài liệu',
        urlLabel: 'URL tệp đính kèm',
        urlPlaceholder: 'https://cdn.example.com/document.pdf',
        accept: '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.txt',
        allowedMimes: [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip',
            'text/plain',
        ],
        defaultMaxMb: 25,
    },
};

export function isSafeEditorUrl(rawUrl: string): boolean {
    const trimmed = rawUrl.trim();
    if (!trimmed) return false;
    try {
        const parsed = new URL(trimmed);
        return ['http:', 'https:', 'mailto:', 'tel:'].includes(parsed.protocol);
    } catch {
        return trimmed.startsWith('/') || trimmed.startsWith('#');
    }
}

export default function EditorInsertModal({
    kind,
    opened,
    onClose,
    initialUrl = '',
    initialLabel = '',
    hasExistingLink = false,
    onRemoveLink,
    onConfirmUrl,
    onUploadFile,
    maxFileSizeMb,
}: EditorInsertModalProps) {
    const canUploadFile = kind !== null && kind !== 'link' && Boolean(onUploadFile);

    const [prevSessionKey, setPrevSessionKey] = useState(
        `${opened ? '1' : '0'}|${kind ?? ''}|${initialUrl}|${initialLabel}|${canUploadFile ? '1' : '0'}`,
    );
    const [activeTab, setActiveTab] = useState<'url' | 'file'>(
        canUploadFile ? 'file' : 'url',
    );
    const [url, setUrl] = useState(
        initialUrl || (kind === 'link' ? 'https://' : ''),
    );
    const [label, setLabel] = useState(initialLabel);
    const [openInNewTab, setOpenInNewTab] = useState(true);
    const [file, setFile] = useState<File | null>(null);
    const [error, setError] = useState<string | null>(null);
    const [submitting, setSubmitting] = useState(false);

    const sessionKey = `${opened ? '1' : '0'}|${kind ?? ''}|${initialUrl}|${initialLabel}|${canUploadFile ? '1' : '0'}`;

    if (sessionKey !== prevSessionKey) {
        setPrevSessionKey(sessionKey);
        if (opened && kind) {
            setUrl(initialUrl || (kind === 'link' ? 'https://' : ''));
            setLabel(initialLabel);
            setOpenInNewTab(true);
            setFile(null);
            setError(null);
            setSubmitting(false);
            setActiveTab(kind !== 'link' && onUploadFile ? 'file' : 'url');
        }
    }

    const meta = kind ? KIND_META[kind] : null;
    const sizeLimitMb = maxFileSizeMb ?? meta?.defaultMaxMb ?? 25;

    const headerIcon = useMemo(() => {
        switch (kind) {
            case 'audio':
                return <IconVolume size={18} />;
            case 'video':
                return <IconVideo size={18} />;
            case 'attachment':
                return <IconFileUpload size={18} />;
            default:
                return <IconLink size={18} />;
        }
    }, [kind]);

    if (!kind || !meta) return null;

    const validateFile = (selected: File | null): string | null => {
        if (!selected) return 'Vui lòng chọn một tệp từ máy tính.';
        const maxBytes = sizeLimitMb * 1024 * 1024;
        if (selected.size > maxBytes) {
            return `Dung lượng tệp vượt quá giới hạn ${sizeLimitMb}MB.`;
        }
        if (
            meta.allowedMimes.length > 0 &&
            selected.type &&
            !meta.allowedMimes.includes(selected.type)
        ) {
            return `Định dạng tệp (${selected.type}) không được hỗ trợ cho mục này.`;
        }
        return null;
    };

    const handleUrlSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        e.stopPropagation();
        const cleaned = url.trim();
        if (!cleaned) {
            setError('Vui lòng nhập địa chỉ URL.');
            return;
        }
        if (!isSafeEditorUrl(cleaned)) {
            setError(
                'URL không hợp lệ. Chỉ chấp nhận http, https, mailto, tel hoặc đường dẫn nội bộ.',
            );
            return;
        }
        setError(null);
        onConfirmUrl(kind, {
            href: cleaned,
            label: label.trim() || undefined,
            openInNewTab,
        });
        onClose();
    };

    const handleFileSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        e.stopPropagation();
        if (!onUploadFile || kind === 'link') return;
        const validationError = validateFile(file);
        if (validationError || !file) {
            setError(validationError);
            return;
        }

        setError(null);
        setSubmitting(true);
        try {
            const uploadedUrl = await onUploadFile(file, kind);
            if (!uploadedUrl || !isSafeEditorUrl(uploadedUrl)) {
                setError('Tải tệp lên hoàn tất nhưng đường dẫn trả về không hợp lệ.');
                return;
            }
            onConfirmUrl(kind, {
                href: uploadedUrl,
                label: label.trim() || file.name,
                openInNewTab: true,
            });
            onClose();
        } catch (err) {
            setError(
                err instanceof Error
                    ? err.message
                    : 'Không thể tải tệp lên máy chủ. Vui lòng thử lại.',
            );
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <Modal
            opened={opened}
            onClose={onClose}
            title={
                <Group gap="xs">
                    {headerIcon}
                    <Text fw={600} size="sm">
                        {meta.title}
                    </Text>
                </Group>
            }
            size="md"
            centered
        >
            {error && (
                <Alert
                    icon={<IconAlertCircle size={16} />}
                    color="red"
                    variant="light"
                    mb="md"
                    withCloseButton
                    onClose={() => setError(null)}
                >
                    {error}
                </Alert>
            )}

            <Tabs
                value={activeTab}
                onChange={(val) => {
                    setError(null);
                    if (val === 'url' || val === 'file') setActiveTab(val);
                }}
            >
                <Tabs.List mb="md">
                    {canUploadFile && (
                        <Tabs.Tab
                            value="file"
                            leftSection={<IconUpload size={14} />}
                        >
                            Từ máy tính
                        </Tabs.Tab>
                    )}
                    <Tabs.Tab
                        value="url"
                        leftSection={<IconLink size={14} />}
                    >
                        Nhập URL
                    </Tabs.Tab>
                </Tabs.List>

                {canUploadFile && (
                    <Tabs.Panel value="file">
                        <form onSubmit={handleFileSubmit}>
                            <Stack gap="sm">
                                <FileInput
                                    label="Chọn tệp từ máy tính"
                                    placeholder="Nhấn để chọn tệp..."
                                    accept={meta.accept}
                                    value={file}
                                    onChange={(selected) => {
                                        setFile(selected);
                                        setError(null);
                                    }}
                                    clearable
                                    required
                                />
                                <Text size="xs" c="dimmed">
                                    Giới hạn dung lượng: tối đa {sizeLimitMb}MB.
                                </Text>

                                {(kind === 'attachment' || kind === 'audio') && (
                                    <TextInput
                                        label="Tên hiển thị (tùy chọn)"
                                        placeholder={file?.name ?? 'Nhập tên hiển thị'}
                                        value={label}
                                        onChange={(e) => setLabel(e.currentTarget.value)}
                                    />
                                )}

                                <Group justify="flex-end" mt="md">
                                    <Button
                                        variant="default"
                                        onClick={onClose}
                                        disabled={submitting}
                                    >
                                        Hủy
                                    </Button>
                                    <Button type="submit" loading={submitting}>
                                        Tải lên & Chèn
                                    </Button>
                                </Group>
                            </Stack>
                        </form>
                    </Tabs.Panel>
                )}

                <Tabs.Panel value="url">
                    <form onSubmit={handleUrlSubmit}>
                        <Stack gap="sm">
                            <TextInput
                                label={meta.urlLabel}
                                placeholder={meta.urlPlaceholder}
                                value={url}
                                onChange={(e) => {
                                    setUrl(e.currentTarget.value);
                                    setError(null);
                                }}
                                required
                                data-autofocus
                            />

                            {kind === 'link' && (
                                <>
                                    <TextInput
                                        label="Văn bản hiển thị (tùy chọn)"
                                        placeholder="Ví dụ: Xem chi tiết tại đây"
                                        value={label}
                                        onChange={(e) => setLabel(e.currentTarget.value)}
                                    />
                                    <Checkbox
                                        label="Mở liên kết trong tab mới"
                                        checked={openInNewTab}
                                        onChange={(e) =>
                                            setOpenInNewTab(e.currentTarget.checked)
                                        }
                                    />
                                </>
                            )}

                            {kind === 'attachment' && (
                                <TextInput
                                    label="Tên tệp hiển thị (tùy chọn)"
                                    placeholder="Ví dụ: Tài liệu hướng dẫn.pdf"
                                    value={label}
                                    onChange={(e) => setLabel(e.currentTarget.value)}
                                />
                            )}

                            <Group justify="space-between" mt="md">
                                <div>
                                    {kind === 'link' &&
                                        hasExistingLink &&
                                        onRemoveLink && (
                                            <Button
                                                variant="subtle"
                                                color="red"
                                                onClick={() => {
                                                    onRemoveLink();
                                                    onClose();
                                                }}
                                            >
                                                Gỡ liên kết
                                            </Button>
                                        )}
                                </div>

                                <Group gap="xs">
                                    <Button variant="default" onClick={onClose}>
                                        Hủy
                                    </Button>
                                    <Button type="submit">Chèn</Button>
                                </Group>
                            </Group>
                        </Stack>
                    </form>
                </Tabs.Panel>
            </Tabs>
        </Modal>
    );
}
