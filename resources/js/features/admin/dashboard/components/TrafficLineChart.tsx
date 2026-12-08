import { LineChart } from '@mantine/charts';

import type { TrafficPeriodData } from '@/features/admin/dashboard/types';
import { useTranslation } from '@/shared/i18n';

interface TrafficLineChartProps {
    data: TrafficPeriodData;
}

const countFormat = new Intl.NumberFormat('vi-VN');

export default function TrafficLineChart({ data }: TrafficLineChartProps) {
    const { t } = useTranslation();

    const chartData = data.categories.map((category, index) => ({
        category,
        visitors: data.visitors[index] ?? 0,
        pageviews: data.pageviews[index] ?? 0,
    }));

    return (
        <LineChart
            aria-label={t('dashboard.trafficLineChartLabel')}
            h={280}
            data={chartData}
            dataKey="category"
            series={[
                {
                    name: 'visitors',
                    label: t('dashboard.trafficLineChartVisitors'),
                    color: 'teal.6',
                },
                {
                    name: 'pageviews',
                    label: t('dashboard.trafficLineChartPageviews'),
                    color: 'indigo.6',
                    strokeDasharray: '6 4',
                },
            ]}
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
