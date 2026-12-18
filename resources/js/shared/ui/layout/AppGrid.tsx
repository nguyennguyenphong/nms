import { Grid, type GridColProps, type GridProps } from '@mantine/core';
import { memo } from 'react';

function AppGridComponent(props: GridProps) {
    return <Grid {...props} />;
}

function AppGridColComponent(props: GridColProps) {
    return <Grid.Col {...props} />;
}

export const AppGrid = Object.assign(memo(AppGridComponent), {
    Col: memo(AppGridColComponent),
});

export default AppGrid;
