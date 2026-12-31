import {
    ActionIcon,
    Button,
    ColorInput,
    Grid,
    Group,
    Paper,
    PasswordInput,
    Stack,
    Text,
} from '@mantine/core';
import { useState } from 'react';

import type {
    SettingFormChange,
    SettingFormData,
} from '@/features/admin/setting/components/SettingForm/types';
import type { SelectOption, SettingItem } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface SettingInformationSectionProps {
    item?: SettingItem | null;
    groupOptions: SelectOption[];
    typeOptions: SelectOption[];
    value: SettingFormData;
    errors: Partial<Record<keyof SettingFormData, string>>;
    onChange: SettingFormChange;
}

export default function SettingInformationSection({
    item,
    groupOptions,
    typeOptions,
    value,
    errors,
    onChange,
}: SettingInformationSectionProps) {
    const { t } = useTranslation();
    const isSelectType = value.type === 'select';
    const isValueRequired = !(value.is_encrypted && Boolean(item?.has_secret));

    const validSelectOptions = value.options.filter(
        (opt) => opt.value.trim() !== '',
    );

    const [optionRowState, setOptionRowState] = useState<{
        nextId: number;
        keys: string[];
    }>(() => ({
        nextId: value.options.length,
        keys: value.options.map((_, idx) => `setting-opt-${idx}`),
    }));

    if (optionRowState.keys.length < value.options.length) {
        const diff = value.options.length - optionRowState.keys.length;
        const addedKeys = Array.from(
            { length: diff },
            (_, offset) => `setting-opt-${optionRowState.nextId + offset}`,
        );
        setOptionRowState({
            nextId: optionRowState.nextId + diff,
            keys: [...optionRowState.keys, ...addedKeys],
        });
    }

    const handleAddOption = () => {
        setOptionRowState((prev) => ({
            nextId: prev.nextId + 1,
            keys: [...prev.keys, `setting-opt-${prev.nextId}`],
        }));
        onChange('options', [...value.options, { value: '', label: '' }]);
    };

    const handleUpdateOption = (
        index: number,
        field: 'value' | 'label',
        nextVal: string,
    ) => {
        const nextOptions = value.options.map((opt, idx) =>
            idx === index ? { ...opt, [field]: nextVal } : opt,
        );
        onChange('options', nextOptions);
    };

    const handleRemoveOption = (index: number) => {
        const removed = value.options[index];
        const nextOptions = value.options.filter((_, idx) => idx !== index);
        setOptionRowState((prev) => ({
            ...prev,
            keys: prev.keys.filter((_, idx) => idx !== index),
        }));
        onChange('options', nextOptions);
        if (removed && value.value === removed.value) {
            onChange('value', '');
        }
    };

    const renderValueInput = () => {
        if (value.is_encrypted && !isSelectType) {
            return (
                <PasswordInput
                    required={isValueRequired}
                    radius="md"
                    size="sm"
                    label={t('setting.value')}
                    placeholder={
                        item?.has_secret
                            ? t('setting.encryptedValuePlaceholder')
                            : t('setting.valuePlaceholder')
                    }
                    value={value.value}
                    error={errors.value}
                    onChange={(event) =>
                        onChange('value', event.currentTarget.value)
                    }
                />
            );
        }

        if (isSelectType) {
            return (
                <SelectField
                    required={isValueRequired}
                    searchable
                    label={t('setting.value')}
                    placeholder={t('setting.selectValuePlaceholder')}
                    data={validSelectOptions.map((opt) => ({
                        value: opt.value,
                        label: opt.label.trim() || opt.value,
                    }))}
                    value={value.value || null}
                    error={errors.value}
                    onChange={(nextValue) => onChange('value', nextValue ?? '')}
                />
            );
        }

        if (value.type === 'color') {
            return (
                <ColorInput
                    required={isValueRequired}
                    radius="md"
                    size="sm"
                    format="hex"
                    label={t('setting.value')}
                    placeholder="#1f2937"
                    swatches={[
                        '#1f2937',
                        '#111827',
                        '#7c2d12',
                        '#228be6',
                        '#0ca678',
                        '#f59f00',
                        '#e03131',
                        '#ffffff',
                    ]}
                    value={value.value}
                    error={errors.value}
                    onChange={(nextColor) => onChange('value', nextColor)}
                />
            );
        }

        if (value.type === 'boolean') {
            return (
                <SwitchField
                    label={t('setting.value')}
                    checked={value.value === '1' || value.value.toLowerCase() === 'true'}
                    error={errors.value}
                    onChange={(event) =>
                        onChange('value', event.currentTarget.checked ? '1' : '0')
                    }
                />
            );
        }

        if (value.type === 'textarea' || value.type === 'json') {
            return (
                <TextareaField
                    required={isValueRequired}
                    label={t('setting.value')}
                    placeholder={t('setting.valuePlaceholder')}
                    value={value.value}
                    error={errors.value}
                    rows={4}
                    onChange={(event) =>
                        onChange('value', event.currentTarget.value)
                    }
                />
            );
        }

        return (
            <TextField
                required={isValueRequired}
                label={t('setting.value')}
                placeholder={t('setting.valuePlaceholder')}
                value={value.value}
                error={errors.value}
                inputMode={
                    value.type === 'integer'
                        ? 'numeric'
                        : value.type === 'float'
                            ? 'decimal'
                            : undefined
                }
                onChange={(event) =>
                    onChange('value', event.currentTarget.value)
                }
            />
        );
    };

    return (
        <SectionCard
            title={t('cards.settingInformation')}
            description={t('cards.settingInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus={!item}
                        label={t('setting.keyName')}
                        placeholder={t('setting.keyNamePlaceholder')}
                        value={value.key_name}
                        error={errors.key_name}
                        onChange={(event) =>
                            onChange('key_name', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('setting.groupName')}
                        placeholder={t('setting.groupNamePlaceholder')}
                        data={groupOptions}
                        value={value.group_name || null}
                        error={errors.group_name}
                        onChange={(nextValue) =>
                            onChange('group_name', nextValue ?? 'general')
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('setting.type')}
                        placeholder={t('setting.typePlaceholder')}
                        data={typeOptions}
                        value={value.type || null}
                        error={errors.type}
                        onChange={(nextValue) => {
                            const nextType = nextValue ?? 'text';
                            onChange('type', nextType);
                            if (nextType === 'boolean' && value.value === '') {
                                onChange('value', '0');
                            }
                            if (nextType === 'select') {
                                if (value.is_encrypted) {
                                    onChange('is_encrypted', false);
                                }
                                if (value.options.length === 0) {
                                    onChange('options', [{ value: '', label: '' }]);
                                }
                            }
                        }}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('setting.isEncrypted')}
                        disabled={isSelectType}
                        checked={isSelectType ? false : value.is_encrypted}
                        error={errors.is_encrypted}
                        onChange={(event) =>
                            onChange('is_encrypted', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                {isSelectType ? (
                    <Grid.Col span={12}>
                        <Paper withBorder p="md" radius="md">
                            <Stack gap="sm">
                                <Group justify="space-between" align="center">
                                    <div>
                                        <Text fw={600} size="sm">
                                            {t('setting.optionsTitle')}
                                        </Text>
                                        <Text size="xs" c="dimmed">
                                            {t('setting.optionsDescription')}
                                        </Text>
                                    </div>
                                    <Button
                                        type="button"
                                        size="xs"
                                        variant="light"
                                        leftSection={<Icon name="plus" size={14} />}
                                        onClick={handleAddOption}
                                    >
                                        {t('setting.addOption')}
                                    </Button>
                                </Group>

                                {errors.options ? (
                                    <Text size="xs" c="red">
                                        {errors.options}
                                    </Text>
                                ) : null}

                                {value.options.map((option, index) => (
                                    <Grid
                                        key={
                                            optionRowState.keys[index] ??
                                            `setting-opt-fallback-${option.value}`
                                        }
                                        align="flex-end"
                                    >
                                        <Grid.Col span={{ base: 12, sm: 5 }}>
                                            <TextField
                                                required
                                                label={index === 0 ? t('setting.optionLabel') : undefined}
                                                placeholder={t('setting.optionLabelPlaceholder')}
                                                value={option.label}
                                                onChange={(event) =>
                                                    handleUpdateOption(
                                                        index,
                                                        'label',
                                                        event.currentTarget.value,
                                                    )
                                                }
                                            />
                                        </Grid.Col>
                                        <Grid.Col span={{ base: 10, sm: 6 }}>
                                            <TextField
                                                required
                                                label={index === 0 ? t('setting.optionValue') : undefined}
                                                placeholder={t('setting.optionValuePlaceholder')}
                                                value={option.value}
                                                onChange={(event) =>
                                                    handleUpdateOption(
                                                        index,
                                                        'value',
                                                        event.currentTarget.value,
                                                    )
                                                }
                                            />
                                        </Grid.Col>
                                        <Grid.Col span={{ base: 2, sm: 1 }}>
                                            <ActionIcon
                                                type="button"
                                                color="red"
                                                variant="subtle"
                                                size="lg"
                                                aria-label={t('setting.removeOption')}
                                                disabled={value.options.length <= 1}
                                                onClick={() => handleRemoveOption(index)}
                                            >
                                                <Icon name="trash" size={16} />
                                            </ActionIcon>
                                        </Grid.Col>
                                    </Grid>
                                ))}
                            </Stack>
                        </Paper>
                    </Grid.Col>
                ) : null}

                {item?.has_secret && value.is_encrypted ? (
                    <Grid.Col span={12}>
                        <FeedbackAlert
                            color="orange"
                            icon={<Icon name="infoCircle" size={18} />}
                            title={t('setting.secretNoticeTitle')}
                        >
                            {t('setting.secretNotice')}
                        </FeedbackAlert>
                    </Grid.Col>
                ) : null}

                <Grid.Col span={12}>{renderValueInput()}</Grid.Col>

                <Grid.Col span={12}>
                    <TextareaField
                        label={t('setting.description')}
                        placeholder={t('setting.descriptionPlaceholder')}
                        value={value.description}
                        error={errors.description}
                        rows={3}
                        onChange={(event) =>
                            onChange('description', event.currentTarget.value)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
