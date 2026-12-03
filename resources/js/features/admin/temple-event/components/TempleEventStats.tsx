import { Grid } from '@mantine/core';

import StatCard from '@/shared/ui/data-display/StatCard';

interface TempleEventStatsProps {
    totalEvents: number;
    totalHidden: number;
    totalDeletedData: number;
}

export default function TempleEventStats({
    totalEvents,
    totalHidden,
    totalDeletedData,
}: TempleEventStatsProps) {
    return (
        <Grid>
            <Grid.Col span={{ base: 12, sm: 4 }}>
                <StatCard label="Tổng sự kiện" value={totalEvents} />
            </Grid.Col>
            <Grid.Col span={{ base: 12, sm: 4 }}>
                <StatCard label="Đang ẩn (Nháp)" value={totalHidden} color="yellow" />
            </Grid.Col>
            <Grid.Col span={{ base: 12, sm: 4 }}>
                <StatCard label="Đã xóa" value={totalDeletedData} color="red" />
            </Grid.Col>
        </Grid>
    );
}
