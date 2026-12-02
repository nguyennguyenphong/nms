import SectionCard from '@/shared/ui/layout/SectionCard';
import { Progress, Stack, Text, Title } from '@mantine/core';

interface CategorySummary {
    name: string;
    count: number;
    percent: number;
}

interface CategorySummaryCardProps {
    categories: CategorySummary[];
}

const numberFormat = new Intl.NumberFormat('vi-VN');

export default function CategorySummaryCard({ categories }: CategorySummaryCardProps) {
    return (
        <SectionCard>
            <Stack gap="md">
                <div>
                    <Title order={4}>Phân bổ tin tức</Title>
                    <Text size="sm" c="dimmed" mt={4}>Số lượng theo danh mục</Text>
                </div>

                {categories.length > 0 ? categories.slice(0, 5).map((category) => (
                    <Stack key={category.name} gap={6}>
                        <div className="flex items-center justify-between gap-3">
                            <Text size="sm" lineClamp={1}>{category.name}</Text>
                            <Text size="sm" fw={600} className="shrink-0 tabular-nums">
                                {numberFormat.format(category.count)}
                            </Text>
                        </div>
                        <Progress value={category.percent} color="blue" size="sm" radius="xl" />
                    </Stack>
                )) : (
                    <Text size="sm" c="dimmed" ta="center" py="md">
                        Chưa có dữ liệu danh mục.
                    </Text>
                )}
            </Stack>
        </SectionCard>
    );
}
