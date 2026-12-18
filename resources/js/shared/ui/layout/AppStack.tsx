import { Stack, type StackProps } from '@mantine/core';
import { memo } from 'react';

function AppStackComponent({ gap = 'md', ...props }: StackProps) {
    return <Stack gap={gap} {...props} />;
}

export const AppStack = memo(AppStackComponent);
export default AppStack;
