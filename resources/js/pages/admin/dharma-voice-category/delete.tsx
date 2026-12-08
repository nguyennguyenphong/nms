import { useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryUrls,
    RelatedVoiceSummary,
} from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface DharmaVoiceCategoryDeleteProps {
    item: DharmaVoiceCategory;
    voices: RelatedVoiceSummary[];
    urls: DharmaVoiceCategoryUrls & { delete: string };
}

export default function DharmaVoiceCategoryDelete({
    item,
    voices,
    urls,
}: DharmaVoiceCategoryDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeCategory() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('pageHeader.dharmaVoiceCategoryTitle', {
                name: item.dharma_category_name,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCategoryDeleteTitle', {
                        name: item.dharma_category_name,
                    })}
                    description={t('pageHeader.dharmaVoiceCategoryDeleteDescription', {
                        name: item.dharma_category_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.dharmaVoiceCategories'),
                            href: urls.index,
                        },
                        { label: item.dharma_category_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.dharmaVoiceCategoryDeleteTitle', {
                                name: item.dharma_category_name,
                            })}
                        >
                            {t('pageHeader.dharmaVoiceCategoryDeleteDescription', {
                                name: item.dharma_category_name,
                            })}
                        </FeedbackAlert>
                        <div>
                            <AppText fw={600} mb="xs">
                                {t('dharmaVoiceCategory.dharmaVoiceCategoryDeleteVoices', {
                                    name: item.dharma_category_name,
                                })}{' '}
                                ({voices.length})
                            </AppText>
                            {voices.length > 0 ? (
                                <List withPadding>
                                    {voices.map((voice) => (
                                        <List.Item key={voice.id}>{voice.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText size="sm" c="dimmed">
                                    {t('dharmaVoiceCategory.dharmaVoiceCategoryDeleteEmpty', {
                                        name: item.dharma_category_name,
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
                    name: item.dharma_category_name,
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
