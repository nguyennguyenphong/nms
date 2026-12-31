import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import BuddhistExportRefugeCardModal from '@/features/admin/buddhist/components/BuddhistExportRefugeCardModal/BuddhistExportRefugeCardModal';
import {
    BuddhistContactSkillsSection,
    BuddhistInformationSection,
    BuddhistRefugeSection,
} from '@/features/admin/buddhist/components/BuddhistForm/components';
import { useBuddhistForm } from '@/features/admin/buddhist/components/BuddhistForm/hooks';
import type { BuddhistFormProps } from '@/features/admin/buddhist/components/BuddhistForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function BuddhistForm({
    item,
    templeInfo,
    pdfAssets,
    users,
    genders,
    actionUrl,
    cancelUrl,
    exportRefugeCardUrl,
    deleteConfirmationUrl,
    searchUsersUrl,
}: BuddhistFormProps) {
    const { t } = useTranslation();
    const [exportModalOpen, setExportModalOpen] = useState(false);
    const { form, submit } = useBuddhistForm({ item, actionUrl });

    const canExportRefugeCard =
        Boolean(item && exportRefugeCardUrl) &&
        form.data.has_taken_refuge &&
        Boolean(form.data.refuge_date);

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <BuddhistInformationSection
                    value={form.data}
                    errors={form.errors}
                    users={users}
                    genders={genders}
                    buddhistId={item?.id}
                    searchUsersUrl={searchUsersUrl}
                    onChange={form.setField}
                />

                <BuddhistRefugeSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

                <BuddhistContactSkillsSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

                <AppActions
                    back={{
                        label: t('actions.cancel'),
                        onClick: () => router.visit(cancelUrl),
                    }}
                    delete={
                        deleteConfirmationUrl
                            ? {
                                  label: t('actions.delete'),
                                  onClick: () => router.visit(deleteConfirmationUrl),
                              }
                            : false
                    }
                    exportPdf={
                        canExportRefugeCard
                            ? {
                                  show: true,
                                  onClick: () => setExportModalOpen(true),
                                  label: t('buddhist.exportRefugeCard'),
                              }
                            : false
                    }
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>

            {item && exportRefugeCardUrl && (
                <BuddhistExportRefugeCardModal
                    opened={exportModalOpen}
                    onClose={() => setExportModalOpen(false)}
                    templeInfo={templeInfo}
                    pdfAssets={pdfAssets}
                    formData={form.data}
                    exportRefugeCardUrl={exportRefugeCardUrl}
                />
            )}
        </form>
    );
}
