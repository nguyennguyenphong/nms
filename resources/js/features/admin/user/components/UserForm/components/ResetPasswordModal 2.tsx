import {
    ActionIcon,
    Checkbox,
    Group,
    Modal,
    Paper,
    Slider,
    Stack,
    Text,
    TextInput,
} from "@mantine/core";
import { useState } from "react";

import { useTranslation } from "@/shared/i18n";
import AppButton from "@/shared/ui/actions/AppButton";
import { Icon } from "@/shared/ui/icons/Icon";

const LETTERS = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz";
const NUMBERS = "0123456789";
const SYMBOLS = "!@#$%^&*()-_=+[]{}";
const PASSWORD_PATTERN = /^(?=.*[A-Za-z])(?=.*\d).{8,20}$/;

function pickRandomChar(pool: string): string {
    if (
        typeof crypto !== "undefined" &&
        typeof crypto.getRandomValues === "function"
    ) {
        const array = new Uint32Array(1);
        crypto.getRandomValues(array);

        return pool.charAt((array[0] ?? 0) % pool.length);
    }

    return pool.charAt(Math.floor(Math.random() * pool.length));
}

function generatePassword(
    length: number,
    includeLetters: boolean,
    includeNumbers: boolean,
    includeSymbols: boolean,
): string {
    const pools: string[] = [];
    if (includeLetters) pools.push(LETTERS);
    if (includeNumbers) pools.push(NUMBERS);
    if (includeSymbols) pools.push(SYMBOLS);

    if (pools.length === 0) {
        return "";
    }

    const chars: string[] = pools.map((pool) => pickRandomChar(pool));
    const combinedPool = pools.join("");

    while (chars.length < length) {
        chars.push(pickRandomChar(combinedPool));
    }

    for (let i = chars.length - 1; i > 0; i -= 1) {
        const swapIndex =
            typeof crypto !== "undefined" &&
            typeof crypto.getRandomValues === "function"
                ? (() => {
                      const arr = new Uint32Array(1);
                      crypto.getRandomValues(arr);

                      return (arr[0] ?? 0) % (i + 1);
                  })()
                : Math.floor(Math.random() * (i + 1));

        const current = chars[i] ?? "";
        const swapped = chars[swapIndex] ?? "";
        chars[i] = swapped;
        chars[swapIndex] = current;
    }

    return chars.join("");
}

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
        generatePassword(12, true, true, true),
    );
    const [passwordError, setPasswordError] = useState<string | null>(null);
    const [showPassword, setShowPassword] = useState(true);
    const [length, setLength] = useState(12);
    const [includeLetters, setIncludeLetters] = useState(true);
    const [includeNumbers, setIncludeNumbers] = useState(true);
    const [includeSymbols, setIncludeSymbols] = useState(true);

    const handleGenerate = () => {
        const nextPassword = generatePassword(
            length,
            includeLetters,
            includeNumbers,
            includeSymbols,
        );
        setPassword(nextPassword);
        setPasswordError(
            PASSWORD_PATTERN.test(nextPassword)
                ? null
                : t("user.validation.resetPasswordFormat"),
        );
    };

    const handleSubmit = () => {
        if (!PASSWORD_PATTERN.test(password)) {
            setPasswordError(t("user.validation.resetPasswordFormat"));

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
            title={t("user.resetPasswordTitle")}
            size="lg"
            centered
        >
            <Stack gap="md">
                <Text size="sm" c="dimmed">
                    {t("user.resetPasswordConfirm", {
                        name: username,
                        email,
                    })}
                </Text>

                <TextInput
                    required
                    label={t("user.resetPasswordNewPassword")}
                    placeholder={t("user.resetPasswordNewPasswordPlaceholder")}
                    description={t("user.resetPasswordHint")}
                    value={password}
                    error={passwordError}
                    type={showPassword ? "text" : "password"}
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
                            <Icon
                                name={showPassword ? "eyeOff" : "eye"}
                                size={16}
                            />
                        </ActionIcon>
                    }
                />

                <Paper withBorder p="sm" radius="md">
                    <Stack gap="sm">
                        <Group justify="space-between" align="center">
                            <Text size="sm" fw={500}>
                                {t("user.resetPasswordGeneratorTitle")}
                            </Text>
                            <AppButton
                                type="button"
                                size="xs"
                                variant="light"
                                leftSection={<Icon name="refresh" size={14} />}
                                disabled={!canGenerate || loading}
                                onClick={handleGenerate}
                            >
                                {t("user.resetPasswordGenerate")}
                            </AppButton>
                        </Group>

                        <Stack gap={4}>
                            <Text size="xs" fw={500}>
                                {t("user.resetPasswordLength", {
                                    length: String(length),
                                })}
                            </Text>
                            <Slider
                                min={8}
                                max={20}
                                step={1}
                                value={length}
                                onChange={setLength}
                                marks={[
                                    { value: 8, label: "8" },
                                    { value: 12, label: "12" },
                                    { value: 16, label: "16" },
                                    { value: 20, label: "20" },
                                ]}
                                mb="xs"
                            />
                        </Stack>

                        <Group gap="md" wrap="wrap">
                            <Checkbox
                                size="xs"
                                label={t("user.resetPasswordIncludeLetters")}
                                checked={includeLetters}
                                onChange={(event) =>
                                    setIncludeLetters(
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                            <Checkbox
                                size="xs"
                                label={t("user.resetPasswordIncludeNumbers")}
                                checked={includeNumbers}
                                onChange={(event) =>
                                    setIncludeNumbers(
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                            <Checkbox
                                size="xs"
                                label={t("user.resetPasswordIncludeSymbols")}
                                checked={includeSymbols}
                                onChange={(event) =>
                                    setIncludeSymbols(
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                        </Group>
                    </Stack>
                </Paper>

                <Group justify="flex-end" mt="xs">
                    <AppButton
                        variant="default"
                        disabled={loading}
                        onClick={onClose}
                    >
                        {t("actions.cancel")}
                    </AppButton>
                    <AppButton
                        color="orange"
                        leftSection={<Icon name="mail" size={16} />}
                        loading={loading}
                        onClick={handleSubmit}
                    >
                        {t("user.resetPasswordConfirmButton")}
                    </AppButton>
                </Group>
            </Stack>
        </Modal>
    );
}
