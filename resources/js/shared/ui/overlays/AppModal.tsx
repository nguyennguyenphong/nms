import { Modal, type ModalProps } from '@mantine/core';

export default function AppModal({
    radius = 'md',
    centered = true,
    transitionProps,
    overlayProps,
    ...props
}: ModalProps) {
    return (
        <Modal
            radius={radius}
            centered={centered}
            transitionProps={{
                transition: 'pop',
                duration: 200,
                timingFunction: 'ease',
                ...transitionProps,
            }}
            overlayProps={{
                backgroundOpacity: 0.55,
                blur: 3,
                ...overlayProps,
            }}
            {...props}
        />
    );
}
