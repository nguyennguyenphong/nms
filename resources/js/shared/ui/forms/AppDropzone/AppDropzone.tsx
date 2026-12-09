import {
    Box,
    Group,
    Input,
    Stack,
    ThemeIcon,
} from '@mantine/core';

import {
    Dropzone as MantineDropzone,
} from '@mantine/dropzone';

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
import { useTranslation } from "@/shared/i18n";
import { Icon } from '@/shared/ui/icons/Icon';
import AppText from '@/shared/ui/typography/AppText';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';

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
    withAsterisk = false,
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
    const { t } = useTranslation();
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
                rejected.push(`${file.name}: ${t('validation.duplicateFile')}`);
                return;
            }

            if (
                multiple &&
                nextFiles.length >= effectiveMaxFiles
            ) {
                rejected.push(
                    `${file.name}: ${t('validation.maxFilesReached')}`,
                );
                return;
            }

            if (
                nextTotalSize + file.size > maxTotalSize
            ) {
                rejected.push(
                    `${file.name}: ${t('validation.maxTotalSizeExceeded')}`,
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
                        <Icon name="file" size={18} />
                    </ThemeIcon>

                    <Stack gap={2} style={{ minWidth: 0 }}>
                        <AppText
                            size="sm"
                            fw={500}
                            truncate
                        >
                            {file.name}
                        </AppText>

                        {showFileSize && (
                            <AppText size="xs" c="dimmed">
                                {formatFileSize(file.size)}
                            </AppText>
                        )}
                    </Stack>
                </Group>

                {!readOnly && (
                    <Tooltip label={t("overlay.tooltip.delete")}>
                        <AppActionIcon
                            variant="subtle"
                            color="red"
                            onClick={() => handleRemove(file)}
                            disabled={disabled || loading}
                            aria-label={t("actions.delete")}
                        >
                            <Icon name="trash" size={17} />
                        </AppActionIcon>
                    </Tooltip>
                )}
            </Group>
        </SectionCard>
    );

    return (
        <Stack gap="sm" className={className}>
            <Input.Wrapper label={label} withAsterisk={withAsterisk}>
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
                            <Icon name="cloudUpload" size={28} />
                        </ThemeIcon>
                    </MantineDropzone.Accept>

                    <MantineDropzone.Reject>
                        <ThemeIcon
                            size={52}
                            radius="xl"
                            variant="light"
                            color="red"
                        >
                            <Icon name="fileX" size={28} />
                        </ThemeIcon>
                    </MantineDropzone.Reject>

                    <MantineDropzone.Idle>
                        <ThemeIcon
                            size={52}
                            radius="xl"
                            variant="light"
                            color="gray"
                        >
                            <Icon name="upload" size={28} />
                        </ThemeIcon>
                    </MantineDropzone.Idle>

                    <Box>
                        <AppText size="sm" fw={600} ta="center">
                            {placeholder ??
                                t('input.labels.dropzonePlaceholder')}
                        </AppText>

                        <AppText
                            size="xs"
                            c="dimmed"
                            ta="center"
                            mt={5}
                        >
                            {description ??
                                t('input.labels.dropzoneDescription', {
                                    maxFiles,
                                    maxSize: formatFileSize(maxSize),
                                })}
                        </AppText>
                    </Box>
                </Group>
            </MantineDropzone>
            </Input.Wrapper>

            {error && (
                <AppText size="xs" c="red">
                    {error}
                </AppText>
            )}

            {rejectionMessages.length > 0 && (
                <Stack gap={4}>
                    {rejectionMessages.map((message, index) => (
                        <Group key={`${message}-${index}`} gap={6}>
                            <Icon name="fileX"
                                size={14}
                                color="var(--mantine-color-red-6)"
                            />

                            <AppText size="xs" c="red">
                                {message}
                            </AppText>
                        </Group>
                    ))}
                </Stack>
            )}

            {showFileList && value.length > 0 && (
                <Stack gap="xs">
                    <Group justify="space-between">
                        <Group gap={6}>
                            <Icon name="fileCheck"
                                size={16}
                                color="var(--mantine-color-green-6)"
                            />

                            <AppText size="sm" fw={500}>
                                {t('input.labels.filesSelected')}
                            </AppText>
                        </Group>

                        <AppText size="xs" c="dimmed">
                            {value.length}/{effectiveMaxFiles}
                        </AppText>
                    </Group>

                    {value.map(renderFile)}

                    {maxTotalSize !== undefined && (
                        <Group justify="space-between">
                            <AppText size="xs" c="dimmed">
                                {t('input.labels.totalSizeFile')}
                            </AppText>

                            <AppText size="xs" c="dimmed">
                                {formatFileSize(totalSize)} /{' '}
                                {formatFileSize(maxTotalSize)}
                            </AppText>
                        </Group>
                    )}
                </Stack>
            )}
        </Stack>
    );
}

export default AppDropzone;
