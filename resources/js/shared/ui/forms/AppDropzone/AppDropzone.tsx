import {
    ActionIcon,
    Box,
    Group,
    Stack,
    Text,
    ThemeIcon,
    Tooltip,
} from '@mantine/core';

import {
    Dropzone as MantineDropzone,
} from '@mantine/dropzone';

import {
    IconCloudUpload,
    IconFile,
    IconFileCheck,
    IconFileX,
    IconTrash,
    IconUpload,
} from '@tabler/icons-react';

import {
    useState,
} from 'react';

import type {
    AppDropzoneProps,
    AppDropzoneFile,
} from '@/shared/ui/forms/AppDropzone/AppDropzone.types';

import {
    APP_DROPZONE_DEFAULTS,
} from '@/shared/ui/forms/AppDropzone/AppDropzone.constants';

import {
    formatFileSize,
    getFileKey,
    isDuplicateFile,
} from '@/shared/ui/forms/AppDropzone/AppDropzone.utils';
import SectionCard from '@/shared/ui/layout/SectionCard';

function AppDropzone({
    value,
    onChange,

    accept,

    maxSize = APP_DROPZONE_DEFAULTS.maxSize,
    maxFiles = APP_DROPZONE_DEFAULTS.maxFiles,
    maxTotalSize = APP_DROPZONE_DEFAULTS.maxTotalSize,

    multiple = APP_DROPZONE_DEFAULTS.multiple,
    disabled = false,
    loading = false,
    readOnly = false,

    preventDuplicates = APP_DROPZONE_DEFAULTS.preventDuplicates,

    label = 'Tệp đính kèm',
    description,
    placeholder,

    error,

    showFileList = true,
    showFileSize = true,

    validator,
    onReject,
    onRemove,

    className,
}: AppDropzoneProps) {
    const [rejectionMessages, setRejectionMessages] = useState<string[]>([]);

    const effectiveMaxFiles = multiple ? maxFiles : 1;

    const remainingFiles = multiple
        ? Math.max(effectiveMaxFiles - value.length, 0)
        : 1;

    const isMaxFilesReached = multiple && remainingFiles === 0;

    const isDisabled =
        disabled ||
        loading ||
        readOnly ||
        isMaxFilesReached;

    const totalSize = value.reduce(
        (total, file) => total + file.size,
        0,
    );

    const handleDrop = (acceptedFiles: AppDropzoneFile[]) => {
        setRejectionMessages([]);

        const nextFiles = multiple ? [...value] : [];
        const rejected: string[] = [];
        let nextTotalSize = multiple ? totalSize : 0;

        acceptedFiles.forEach((file) => {
            if (!multiple && nextFiles.length >= 1) {
                return;
            }
            if (
                preventDuplicates &&
                isDuplicateFile(
                    file,
                    multiple ? nextFiles : value,
                )
            ) {
                rejected.push(`${file.name}: Tệp đã tồn tại.`);
                return;
            }

            if (
                multiple &&
                nextFiles.length >= effectiveMaxFiles
            ) {
                rejected.push(
                    `${file.name}: Đã đạt số lượng tệp tối đa.`,
                );
                return;
            }

            if (
                nextTotalSize + file.size > maxTotalSize
            ) {
                rejected.push(
                    `${file.name}: Vượt quá dung lượng tổng cho phép.`,
                );
                return;
            }

            nextFiles.push(file);
            nextTotalSize += file.size;
        });

        if (nextFiles.length > 0 && (
            multiple
                ? nextFiles.length !== value.length
                : nextFiles[0] !== value[0]
        )) {
            onChange(nextFiles);
        }
        setRejectionMessages(rejected);
    };

    const handleReject: NonNullable<
        AppDropzoneProps['onReject']
    > = (rejections) => {
        const messages = rejections.flatMap(
            ({ file, errors }) =>
                errors.map(
                    (item) => `${file.name}: ${item.message}`,
                ),
        );

        setRejectionMessages(messages);

        onReject?.(rejections);
    };

    const handleRemove = (file: AppDropzoneFile) => {
        if (readOnly || disabled || loading) {
            return;
        }

        const nextFiles = value.filter(
            (item) => getFileKey(item) !== getFileKey(file),
        );

        onChange(nextFiles);

        onRemove?.(file);

        setRejectionMessages([]);
    };

    const renderFile = (file: AppDropzoneFile) => (
        <SectionCard
            key={getFileKey(file)}
        >
            <Group justify="space-between" wrap="nowrap">
                <Group
                    gap="sm"
                    wrap="nowrap"
                    style={{ minWidth: 0, flex: 1 }}
                >
                    <ThemeIcon
                        variant="light"
                        color="blue"
                        size="lg"
                    >
                        <IconFile size={18} />
                    </ThemeIcon>

                    <Stack gap={2} style={{ minWidth: 0 }}>
                        <Text
                            size="sm"
                            fw={500}
                            truncate
                        >
                            {file.name}
                        </Text>

                        {showFileSize && (
                            <Text size="xs" c="dimmed">
                                {formatFileSize(file.size)}
                            </Text>
                        )}
                    </Stack>
                </Group>

                {!readOnly && (
                    <Tooltip label="Xóa tệp">
                        <ActionIcon
                            variant="subtle"
                            color="red"
                            onClick={() => handleRemove(file)}
                            disabled={disabled || loading}
                            aria-label={`Xóa ${file.name}`}
                        >
                            <IconTrash size={17} />
                        </ActionIcon>
                    </Tooltip>
                )}
            </Group>
        </SectionCard>
    );

    return (
        <Stack gap="sm" className={className}>
            {label && (
                <Text size="sm" fw={500}>
                    {label}
                </Text>
            )}

            <MantineDropzone
                accept={accept}
                maxSize={maxSize}
                maxFiles={remainingFiles}
                multiple={multiple}
                disabled={isDisabled}
                loading={loading}
                validator={validator}
                onDrop={handleDrop}
                onReject={handleReject}
                radius="md"
                p="xl"
                styles={(theme) => ({
                    root: {
                        border: `1px dashed ${theme.colors.gray[4]}`,
                        backgroundColor: 'transparent',
                        borderRadius: theme.radius.md,
                        cursor: isDisabled ? 'not-allowed' : 'pointer',
                    },
                })}
            >
                <Group
                    justify="center"
                    gap="md"
                    mih={130}
                    style={{ pointerEvents: 'none' }}
                >
                    <MantineDropzone.Accept>
                        <ThemeIcon
                            size={52}
                            radius="xl"
                            variant="light"
                            color="blue"
                        >
                            <IconCloudUpload size={28} />
                        </ThemeIcon>
                    </MantineDropzone.Accept>

                    <MantineDropzone.Reject>
                        <ThemeIcon
                            size={52}
                            radius="xl"
                            variant="light"
                            color="red"
                        >
                            <IconFileX size={28} />
                        </ThemeIcon>
                    </MantineDropzone.Reject>

                    <MantineDropzone.Idle>
                        <ThemeIcon
                            size={52}
                            radius="xl"
                            variant="light"
                            color="gray"
                        >
                            <IconUpload size={28} />
                        </ThemeIcon>
                    </MantineDropzone.Idle>

                    <Box>
                        <Text size="sm" fw={600} ta="center">
                            {placeholder ??
                                'Kéo thả tệp vào đây hoặc nhấn để chọn'}
                        </Text>

                        <Text
                            size="xs"
                            c="dimmed"
                            ta="center"
                            mt={5}
                        >
                            {description ??
                                `Tối đa ${maxFiles} tệp, mỗi tệp ${formatFileSize(maxSize)}`}
                        </Text>
                    </Box>
                </Group>
            </MantineDropzone>

            {error && (
                <Text size="xs" c="red">
                    {error}
                </Text>
            )}

            {rejectionMessages.length > 0 && (
                <Stack gap={4}>
                    {rejectionMessages.map((message, index) => (
                        <Group key={`${message}-${index}`} gap={6}>
                            <IconFileX
                                size={14}
                                color="var(--mantine-color-red-6)"
                            />

                            <Text size="xs" c="red">
                                {message}
                            </Text>
                        </Group>
                    ))}
                </Stack>
            )}

            {showFileList && value.length > 0 && (
                <Stack gap="xs">
                    <Group justify="space-between">
                        <Group gap={6}>
                            <IconFileCheck
                                size={16}
                                color="var(--mantine-color-green-6)"
                            />

                            <Text size="sm" fw={500}>
                                Tệp đã chọn
                            </Text>
                        </Group>

                        <Text size="xs" c="dimmed">
                            {value.length}/{effectiveMaxFiles}
                        </Text>
                    </Group>

                    {value.map(renderFile)}

                    {maxTotalSize !== undefined && (
                        <Group justify="space-between">
                            <Text size="xs" c="dimmed">
                                Dung lượng đã sử dụng
                            </Text>

                            <Text size="xs" c="dimmed">
                                {formatFileSize(totalSize)} /{' '}
                                {formatFileSize(maxTotalSize)}
                            </Text>
                        </Group>
                    )}
                </Stack>
            )}
        </Stack>
    );
}

export default AppDropzone;
