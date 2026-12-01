
import {
    Center,
    Loader as MantineLoader,
    Overlay,
    Stack,
    Text,
    type LoaderProps as MantineLoaderProps,
} from '@mantine/core';

export interface AppLoadingOverlayProps extends MantineLoaderProps {
    visible?: boolean;
    message?: string;
}

export default function LoadingOverlay({
    visible = true,
    size = 'xl',
    type = 'dots',
    color = 'blue',
    message = 'Đang tải dữ liệu...',
    ...props
}: AppLoadingOverlayProps) {
    if (!visible) {
        return null;
    }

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

                    {message && (
                        <Text
                            size="sm"
                            c="dimmed"
                            fw={500}
                            ta="center"
                        >
                            {message}
                        </Text>
                    )}
                </Stack>
            </Center>
        </Overlay>
    );
}
