import { Paper, type PaperProps } from '@mantine/core';
import { type PropsWithChildren, memo } from 'react';

function AppPaperComponent({
    radius = 'md',
    p = 'md',
    withBorder = true,
    ...props
}: PropsWithChildren<PaperProps>) {
    return <Paper radius={radius} p={p} withBorder={withBorder} {...props} />;
}

export const AppPaper = memo(AppPaperComponent);
export default AppPaper;
