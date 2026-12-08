import { useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    RelatedItemSummary,
    ScriptureCategory,
    ScriptureCategoryUrls,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface TempleScriptureCategoryDeleteProps {
    item: ScriptureCategory;
    childCategories: RelatedItemSummary[];
    scriptures: RelatedItemSummary[];
    urls: ScriptureCategoryUrls & { delete: string };
}

export default function TempleScriptureCategoryDelete({
    item,
    childCategories,
    scriptures,
    urls,
}: TempleScriptureCategoryDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeCategory() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('pageHeader.templeScriptureCategoryTitle', {
                name: item.scripture_category_name,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeScriptureCategoryDeleteTitle', {
                        name: item.scripture_category_name,
                    })}
                    description={t('pageHeader.templeScriptureCategoryDeleteDescription', {
                        name: item.scripture_category_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeScriptureCategories'),
                            href: urls.index,
                        },
                        { label: item.scripture_category_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.templeScriptureCategoryDeleteTitle', {
                                name: item.scripture_category_name,
                            })}
                        >
                            {t('pageHeader.templeScriptureCategoryDeleteDescription', {
                                name: item.scripture_category_name,
                            })}
                        </FeedbackAlert>

                        <div>
                            <AppText fw={600} mb="xs">
                                {t('templeScriptureCategory.templeScriptureCategoryDeleteChildren', {
                                    name: item.scripture_category_name,
                                })}{' '}
                                ({childCategories.length})
                            </AppText>
                            {childCategories.length > 0 ? (
                                <List withPadding>
                                    {childCategories.map((child) => (
                                        <List.Item key={child.id}>{child.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText size="sm" c="dimmed">
                                    {t('templeScriptureCategory.templeScriptureCategoryDeleteChildrenEmpty', {
                                        name: item.scripture_category_name,
                                    })}
                                </AppText>
                            )}
                        </div>

                        <div>
                            <AppText fw={600} mb="xs">
                                {t('templeScriptureCategory.templeScriptureCategoryDeleteScriptures', {
                                    name: item.scripture_category_name,
                                })}{' '}
                                ({scriptures.length})
                            </AppText>
                            {scriptures.length > 0 ? (
                                <List withPadding>
                                    {scriptures.map((scripture) => (
                                        <List.Item key={scripture.id}>{scripture.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText size="sm" c="dimmed">
                                    {t('templeScriptureCategory.templeScriptureCategoryDeleteEmpty', {
                                        name: item.scripture_category_name,
                                    })}
                                </AppText>
                            )}
                        </div>
                    </Stack>
                </SectionCard>
                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', {
                    name: item.scripture_category_name,
                })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeCategory}
            />
        </AdminLayout>
    );
}
