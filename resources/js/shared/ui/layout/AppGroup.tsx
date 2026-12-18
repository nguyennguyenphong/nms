import { Group, type GroupProps } from '@mantine/core';
import { memo } from 'react';

function AppGroupComponent({ gap = 'sm', ...props }: GroupProps) {
    return <Group gap={gap} {...props} />;
}

export const AppGroup = memo(AppGroupComponent);
export default AppGroup;
