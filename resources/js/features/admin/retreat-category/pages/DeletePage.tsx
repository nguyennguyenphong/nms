import { List } from '@mantine/core';

import type {
    RelatedRetreatSummary,
    RetreatCategory,
    RetreatCategoryUrls,
} from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import { AdminResourceDeletePage, AppText } from '@/shared/ui';

export interface RetreatCategoryDeleteProps {
    item: RetreatCategory;
    retreats: RelatedRetreatSummary[];
    urls: RetreatCategoryUrls & { delete: string };
}

export default function RetreatCategoryDeletePage({
    item,
    retreats,
    urls,
}: RetreatCategoryDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.retreatCategoryDeleteTitle')}
            pageDescription={t('pageHeader.retreatCategoryDeleteDescription', {
                name: item.retreat_category_name,
            })}
            moduleLabel={t('pageHeader.breadcrumbs.retreatCategories')}
            itemLabel={item.retreat_category_name}
            alertMessage={t('pageHeader.retreatCategoryDeleteDescription', {
                name: item.retreat_category_name,
            })}
            details={
                <div>
                    <AppText fw={600} mb="xs">
                        {t('retreatCategory.deleteRetreats', {
                            name: item.retreat_category_name,
                        })}{' '}
                        ({retreats.length})
                    </AppText>
                    {retreats.length > 0 ? (
                        <List withPadding>
                            {retreats.map((retreat) => (
                                <List.Item key={retreat.id}>
                                    {retreat.title}
                                </List.Item>
                            ))}
                        </List>
                    ) : (
                        <AppText size="sm" c="dimmed">
                            {t('retreatCategory.deleteEmpty', {
                                name: item.retreat_category_name,
                            })}
                        </AppText>
                    )}
                </div>
            }
            urls={urls}
        />
    );
}
