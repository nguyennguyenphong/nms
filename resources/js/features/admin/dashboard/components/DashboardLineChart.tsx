import { LineChart } from '@mantine/charts';

import { useSystemFormat } from '@/shared/utils/systemFormat';

export interface DashboardChartSeries {
    name: string;
    label: string;
    color: string;
    strokeDasharray?: string;
}

interface DashboardLineChartProps {
    ariaLabel: string;
    data: Array<Record<string, string | number>>;
    series: DashboardChartSeries[];
}

export default function DashboardLineChart({
    ariaLabel,
    data,
    series,
}: DashboardLineChartProps) {
    const { formatNumber } = useSystemFormat();

    return (
        <LineChart
            aria-label={ariaLabel}
            h={280}
            data={data}
            dataKey="category"
            series={series}
            curveType="monotone"
            withLegend
            legendProps={{ verticalAlign: 'bottom', align: 'center' }}
            valueFormatter={(value) => formatNumber(value)}
            xAxisProps={{ minTickGap: 24 }}
            gridAxis="y"
            tickLine="none"
        />
    );
}
