import { Avatar, type AvatarProps } from '@mantine/core';
import { memo, type ReactNode } from 'react';

import { resolvePublicAssetUrl } from '@/shared/utils/media';

interface AppAvatarProps extends Omit<AvatarProps, 'src'> {
    src?: string | null;
    children?: ReactNode;
}

function AppAvatarComponent({
    src,
    color = 'blue',
    variant = 'filled',
    radius = 'xl',
    children,
    ...props
}: AppAvatarProps) {
    return (
        <Avatar
            src={resolvePublicAssetUrl(src)}
            color={color}
            variant={variant}
            radius={radius}
            {...props}
        >
            {children}
        </Avatar>
    );
}

export const AppAvatar = memo(AppAvatarComponent);
export default AppAvatar;
