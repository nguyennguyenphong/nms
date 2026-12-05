import { Badge, Group, Stack } from '@mantine/core';
import { Icon } from '@/shared/ui/icons/Icon';
import { useTranslation } from '@/shared/i18n';
import AppTitle from '@/shared/ui/typography/AppTitle';
import { AppText } from '@/shared/ui/typography/AppText';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ScheduleItem {
    id: string;
    title: string;
    start: string;
}

interface UpcomingScheduleCardProps {
    items: ScheduleItem[];
}

function formatDate(value: string) {
    const date = new Date(value);

    return Number.isNaN(date.getTime())
        ? value
        : date.toLocaleString('vi-VN', { dateStyle: 'medium', timeStyle: 'short' });
}

export default function UpcomingScheduleCard({ items }: UpcomingScheduleCardProps) {
    const { t } = useTranslation();

    return (
        <SectionCard>
            <Stack gap="md">
                <div>
                    <AppTitle order={4}>{t('dashboard.upcomingScheduleTitle')}</AppTitle>
                    <AppText size="sm" c="dimmed" mt={4}>{t('dashboard.upcomingScheduleDescription')}</AppText>
                </div>

                {items.length > 0 ? items.slice(0, 5).map((item) => (
                    <Group key={item.id} align="flex-start" wrap="nowrap">
                        <Icon name="calendarEvent" size={18} className="mt-1 shrink-0 text-blue-600" />
                        <Stack gap={4} className="min-w-0 flex-1">
                            <AppText size="sm" fw={600} lineClamp={2}>{item.title}</AppText>
                            <Badge variant="light" color="gray" w="fit-content">
                                {formatDate(item.start)}
                            </Badge>
                        </Stack>
                    </Group>
                )) : (
                    <AppText size="sm" c="dimmed" ta="center" py="md">
                        {t('dashboard.upcomingScheduleEmpty')}
                    </AppText>
                )}
            </Stack>
        </SectionCard>
    );
}
