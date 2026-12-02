import { LineChart } from '@mantine/charts';

import type { RegistrationPeriodData } from '@/features/admin/dashboard/types';

interface RegistrationLineChartProps {
    data: RegistrationPeriodData;
}

const countFormat = new Intl.NumberFormat('vi-VN');

export default function RegistrationLineChart({
    data,
}: RegistrationLineChartProps) {
    const chartData = data.categories.map((category, index) => ({
        category,
        users: data.users[index] ?? 0,
        buddhists: data.buddhists[index] ?? 0,
    }));

    return (
        <LineChart
            aria-label="Biểu đồ số tài khoản và hồ sơ Phật tử đăng ký"
            h={280}
            data={chartData}
            dataKey="category"
            series={[
                {
                    name: 'users',
                    label: 'Tài khoản người dùng',
                    color: 'blue.6',
                },
                {
                    name: 'buddhists',
                    label: 'Hồ sơ Phật tử',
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
