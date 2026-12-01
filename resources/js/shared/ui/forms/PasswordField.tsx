import { PasswordInput, type PasswordInputProps } from '@mantine/core';

export default function PasswordField(props: PasswordInputProps) {
    return <PasswordInput {...props} radius="md" size="sm" minLength={8} maxLength={16} />;
}
