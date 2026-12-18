import { Badge, type BadgeProps } from '@mantine/core';
import { memo } from 'react';

function AppBadgeComponent({ variant = 'light', ...props }: BadgeProps) {
    return <Badge variant={variant} {...props} />;
}

export const AppBadge = memo(AppBadgeComponent);
export default AppBadge;
