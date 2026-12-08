
import {
    Center,
    Loader as MantineLoader,
    Overlay,
    Stack,
    Text,
    type LoaderProps as MantineLoaderProps,
} from '@mantine/core';

const DEFAULT_LOADING_MESSAGES = {
    vi: 'Đang tải dữ liệu...',
    en: 'Loading data...',
    zh: '正在加载数据...',
} as const;

function getDefaultLoadingMessage(): string {
    if (typeof document === 'undefined') {
        return DEFAULT_LOADING_MESSAGES.vi;
    }

    const locale = document.documentElement.lang.toLowerCase().split(/[-_]/)[0];

    if (locale === 'en' || locale === 'zh' || locale === 'vi') {
        return DEFAULT_LOADING_MESSAGES[locale];
    }

    return DEFAULT_LOADING_MESSAGES.vi;
}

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
    if (!visible) {
        return null;
    }

    const resolvedMessage = message === undefined ? getDefaultLoadingMessage() : message;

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
