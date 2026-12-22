import type { ExportTemplateIndexProps } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import { AppSimpleGrid, StatCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface ExportTemplateStatsProps {
    stats: ExportTemplateIndexProps['stats'];
}

export default function ExportTemplateStats({
    stats,
}: ExportTemplateStatsProps) {
    const { t } = useTranslation();

    return (
        <AppSimpleGrid cols={{ base: 1, sm: 3 }} spacing="md">
            <StatCard
                label={t('exportTemplates.totalTemplates')}
                value={stats.total ?? 0}
                icon={<Icon name="fileText" size={20} />}
                color="blue"
            />
            <StatCard
                label={t('exportTemplates.activeCount')}
                value={stats.active ?? 0}
                icon={<Icon name="check" size={20} />}
                color="green"
            />
            <StatCard
                label={t('exportTemplates.inactiveCount')}
                value={stats.inactive ?? 0}
                icon={<Icon name="eyeOff" size={20} />}
                color="gray"
            />
        </AppSimpleGrid>
    );
}
