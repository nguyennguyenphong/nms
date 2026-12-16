import {
    ActionIcon,
    Group,
    Modal,
    Slider,
    Stack,
    Text,
    TextInput,
} from '@mantine/core';
import { useState } from 'react';

import {
    generateUserPassword,
    USER_PASSWORD_PATTERN,
} from '@/features/admin/user/utils/passwordGenerator';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import CheckboxField from '@/shared/ui/forms/CheckboxField';

export interface ResetPasswordModalProps {
    opened: boolean;
    loading: boolean;
    username: string;
    email: string;
    onClose: () => void;
    onConfirm: (password: string) => void;
}

export default function ResetPasswordModal({
    opened,
    loading,
    username,
    email,
    onClose,
    onConfirm,
}: ResetPasswordModalProps) {
    const { t } = useTranslation();
    const [password, setPassword] = useState(() =>
        generateUserPassword(12, true, true, true),
    );
    const [passwordError, setPasswordError] = useState<string | null>(null);
    const [showPassword, setShowPassword] = useState(true);
    const [length, setLength] = useState(12);
    const [includeLetters, setIncludeLetters] = useState(true);
    const [includeNumbers, setIncludeNumbers] = useState(true);
    const [includeSymbols, setIncludeSymbols] = useState(true);

    const handleGenerate = () => {
        const nextPassword = generateUserPassword(
            length,
            includeLetters,
            includeNumbers,
            includeSymbols,
        );
        setPassword(nextPassword);
        setPasswordError(
            USER_PASSWORD_PATTERN.test(nextPassword)
                ? null
                : t('user.validation.resetPasswordFormat'),
        );
    };

    const handleSubmit = () => {
        if (!USER_PASSWORD_PATTERN.test(password)) {
            setPasswordError(t('user.validation.resetPasswordFormat'));

            return;
        }

        setPasswordError(null);
        onConfirm(password);
    };

    const canGenerate = includeLetters || includeNumbers || includeSymbols;

    return (
        <Modal
            opened={opened}
            onClose={loading ? () => {} : onClose}
            title={t('user.resetPasswordTitle')}
            size="lg"
            centered
        >
            <Stack gap="md">
                <Text size="sm" c="dimmed">
                    {t('user.resetPasswordConfirm', {
                        name: username,
                        email,
                    })}
                </Text>

                <TextInput
                    required
                    label={t('user.resetPasswordNewPassword')}
                    placeholder={t('user.resetPasswordNewPasswordPlaceholder')}
                    description={t('user.resetPasswordHint')}
                    value={password}
                    error={passwordError}
                    type={showPassword ? 'text' : 'password'}
                    maxLength={20}
                    onChange={(event) => {
                        setPassword(event.currentTarget.value);
                        if (passwordError) {
                            setPasswordError(null);
                        }
                    }}
                    rightSection={
                        <ActionIcon
                            variant="subtle"
                            color="gray"
                            onClick={() => setShowPassword((prev) => !prev)}
                            aria-label="toggle password visibility"
                        >
                            <Icon name={showPassword ? 'eyeOff' : 'eye'} size={16} />
                        </ActionIcon>
                    }
                />

                <SectionCard>
                    <Stack gap="sm">
                        <Group justify="space-between" align="center">
                            <Text size="sm" fw={500}>
                                {t('user.resetPasswordGeneratorTitle')}
                            </Text>
                            <AppButton
                                type="button"
                                size="xs"
                                variant="light"
                                leftSection={<Icon name="refresh" size={14} />}
                                disabled={!canGenerate || loading}
                                onClick={handleGenerate}
                            >
                                {t('user.resetPasswordGenerate')}
                            </AppButton>
                        </Group>

                        <Stack gap={4}>
                            <Text size="xs" fw={500}>
                                {t('user.resetPasswordLength', { length: String(length) })}
                            </Text>
                            <Slider
                                min={8}
                                max={20}
                                step={1}
                                value={length}
                                onChange={setLength}
                                marks={[
                                    { value: 8, label: '8' },
                                    { value: 12, label: '12' },
                                    { value: 16, label: '16' },
                                    { value: 20, label: '20' },
                                ]}
                                mb="xs"
                            />
                        </Stack>

                        <Group gap="md" wrap="wrap">
                            <CheckboxField
                                size="xs"
                                label={t('user.resetPasswordIncludeLetters')}
                                checked={includeLetters}
                                onChange={(event) =>
                                    setIncludeLetters(event.currentTarget.checked)
                                }
                            />
                            <CheckboxField
                                size="xs"
                                label={t('user.resetPasswordIncludeNumbers')}
                                checked={includeNumbers}
                                onChange={(event) =>
                                    setIncludeNumbers(event.currentTarget.checked)
                                }
                            />
                            <CheckboxField
                                size="xs"
                                label={t('user.resetPasswordIncludeSymbols')}
                                checked={includeSymbols}
                                onChange={(event) =>
                                    setIncludeSymbols(event.currentTarget.checked)
                                }
                            />
                        </Group>
                    </Stack>
                </SectionCard>

                <Group justify="flex-end" mt="xs">
                    <AppButton variant="default" disabled={loading} onClick={onClose}>
                        {t('actions.cancel')}
                    </AppButton>
                    <AppButton
                        color="orange"
                        leftSection={<Icon name="mail" size={16} />}
                        loading={loading}
                        onClick={handleSubmit}
                    >
                        {t('user.resetPasswordConfirmButton')}
                    </AppButton>
                </Group>
            </Stack>
        </Modal>
    );
}
