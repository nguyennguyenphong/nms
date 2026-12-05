import { LineChart } from '@mantine/charts';

import { useTranslation } from "@/shared/i18n";
import type { RegistrationPeriodData } from '@/features/admin/dashboard/types';

interface RegistrationLineChartProps {
    data: RegistrationPeriodData;
}

const countFormat = new Intl.NumberFormat('vi-VN');

export default function RegistrationLineChart({
    data,
}: RegistrationLineChartProps) {
    const { t } = useTranslation();
    const chartData = data.categories.map((category, index) => ({
        category,
        users: data.users[index] ?? 0,
        buddhists: data.buddhists[index] ?? 0,
    }));

    return (
        <LineChart
            aria-label={t("dashboard.registrationLineChartLabel")}
            h={280}
            data={chartData}
            dataKey="category"
            series={[
                {
                    name: 'users',
                    label: t("dashboard.registrationLineChartUsers"),
                    color: 'blue.6',
                },
                {
                    name: 'buddhists',
                    label: t("dashboard.registrationLineChartBuddhists"),
                    color: 'green.6',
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
