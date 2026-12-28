import { Progress, type ProgressProps } from '@mantine/core';
import { memo } from 'react';

function AppProgressComponent({
    radius = 'xl',
    size = 'xs',
    ...props
}: ProgressProps) {
    return <Progress radius={radius} size={size} {...props} />;
}

export const AppProgress = memo(AppProgressComponent);
export default AppProgress;
