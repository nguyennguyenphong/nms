import { LineChart } from '@mantine/charts';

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

const countFormat = new Intl.NumberFormat('vi-VN');

export default function DashboardLineChart({
    ariaLabel,
    data,
    series,
}: DashboardLineChartProps) {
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
            valueFormatter={(value) => countFormat.format(value)}
            xAxisProps={{ minTickGap: 24 }}
            gridAxis="y"
            tickLine="none"
        />
    );
}
