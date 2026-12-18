import { SimpleGrid, type SimpleGridProps } from '@mantine/core';
import { memo } from 'react';

function AppSimpleGridComponent({ spacing = 'md', ...props }: SimpleGridProps) {
    return <SimpleGrid spacing={spacing} {...props} />;
}

export const AppSimpleGrid = memo(AppSimpleGridComponent);
export default AppSimpleGrid;
