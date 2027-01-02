import { List, Stack } from '@mantine/core';

import type {
    RelatedItemSummary,
    ScriptureCategory,
    ScriptureCategoryUrls,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';
import AppText from '@/shared/ui/typography/AppText';

interface TempleScriptureCategoryDeleteProps {
    item: ScriptureCategory;
    childCategories: RelatedItemSummary[];
    scriptures: RelatedItemSummary[];
    urls: ScriptureCategoryUrls & { delete: string };
}

export default function DeletePage({
    item,
    childCategories,
    scriptures,
    urls,
}: TempleScriptureCategoryDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.templeScriptureCategoryTitle', {
                name: item.scripture_category_name,
            })}
            pageTitle={t('pageHeader.templeScriptureCategoryDeleteTitle', {
                name: item.scripture_category_name,
            })}
            pageDescription={t(
                'pageHeader.templeScriptureCategoryDeleteDescription',
                {
                    name: item.scripture_category_name,
                },
            )}
            moduleLabel={t('pageHeader.breadcrumbs.templeScriptureCategories')}
            itemLabel={item.scripture_category_name}
            alertTitle={t('pageHeader.templeScriptureCategoryDeleteTitle', {
                name: item.scripture_category_name,
            })}
            alertMessage={t(
                'pageHeader.templeScriptureCategoryDeleteDescription',
                {
                    name: item.scripture_category_name,
                },
            )}
            confirmTitle={t('overlay.modal.deleteTitle')}
            confirmMessage={t('overlay.modal.deleteMessage', {
                name: item.scripture_category_name,
            })}
            details={
                <Stack gap="md">
                    <div>
                        <AppText fw={600} mb="xs">
                            {t(
                                'templeScriptureCategory.templeScriptureCategoryDeleteChildren',
                                {
                                    name: item.scripture_category_name,
                                },
                            )}{' '}
                            ({childCategories.length})
                        </AppText>
                        {childCategories.length > 0 ? (
                            <List withPadding>
                                {childCategories.map((child) => (
                                    <List.Item key={child.id}>
                                        {child.title}
                                    </List.Item>
                                ))}
                            </List>
                        ) : (
                            <AppText size="sm" c="dimmed">
                                {t(
                                    'templeScriptureCategory.templeScriptureCategoryDeleteChildrenEmpty',
                                    {
                                        name: item.scripture_category_name,
                                    },
                                )}
                            </AppText>
                        )}
                    </div>

                    <div>
                        <AppText fw={600} mb="xs">
                            {t(
                                'templeScriptureCategory.templeScriptureCategoryDeleteScriptures',
                                {
                                    name: item.scripture_category_name,
                                },
                            )}{' '}
                            ({scriptures.length})
                        </AppText>
                        {scriptures.length > 0 ? (
                            <List withPadding>
                                {scriptures.map((scripture) => (
                                    <List.Item key={scripture.id}>
                                        {scripture.title}
                                    </List.Item>
                                ))}
                            </List>
                        ) : (
                            <AppText size="sm" c="dimmed">
                                {t(
                                    'templeScriptureCategory.templeScriptureCategoryDeleteEmpty',
                                    {
                                        name: item.scripture_category_name,
                                    },
                                )}
                            </AppText>
                        )}
                    </div>
                </Stack>
            }
            urls={{
                index: urls.index,
                delete: urls.delete,
            }}
        />
    );
}
