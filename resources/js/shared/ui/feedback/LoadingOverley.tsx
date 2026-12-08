
import {
    Center,
    Loader as MantineLoader,
    Overlay,
    Stack,
    Text,
    type LoaderProps as MantineLoaderProps,
} from '@mantine/core';

import { useTranslation } from '@/shared/i18n';

export interface AppLoadingOverlayProps extends MantineLoaderProps {
    visible?: boolean;
    message?: string;
}

export default function LoadingOverlay({
    visible = true,
    size = 'xl',
    type = 'dots',
    color = 'blue',
    message,
    ...props
}: AppLoadingOverlayProps) {
    const { t } = useTranslation();

    if (!visible) {
        return null;
    }

    const resolvedMessage = message === undefined ? t('feedback.loading') : message;

    return (
        <Overlay
            fixed
            zIndex={9999}
            backgroundOpacity={1}
            color="#ffffff"
            blur={1}
        >
            <Center w="100%" h="100%">
                <Stack align="center" gap="md">
                    <MantineLoader
                        size={size}
                        type={type}
                        color={color}
                        {...props}
                    />

                    {resolvedMessage && (
                        <Text
                            size="sm"
                            c="dimmed"
                            fw={500}
                            ta="center"
                        >
                            {resolvedMessage}
                        </Text>
                    )}
                </Stack>
            </Center>
        </Overlay>
    );
}
