import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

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
    users,
    genders,
    actionUrl,
    cancelUrl,
    exportRefugeCardUrl,
    deleteConfirmationUrl,
    searchUsersUrl,
}: BuddhistFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useBuddhistForm({ item, actionUrl });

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
                    onChange={form.setData}
                />

                <BuddhistRefugeSection
                    value={form.data}
                    errors={form.errors}
                    exportRefugeCardUrl={exportRefugeCardUrl}
                    onChange={form.setData}
                />

                <BuddhistContactSkillsSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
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
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
