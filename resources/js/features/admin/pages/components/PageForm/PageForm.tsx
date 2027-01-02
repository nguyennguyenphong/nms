import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import {
    PageConfigurationSection,
    PageInformationSection,
    PageSeoSection,
} from '@/features/admin/pages/components/PageForm/components';
import { usePagesForm } from '@/features/admin/pages/components/PageForm/hooks';
import type { PageFormProps } from '@/features/admin/pages/components/PageForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function PageForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: PageFormProps) {
    const { t } = useTranslation();
    const { form, submit } = usePagesForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <PageInformationSection
                    item={item}
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

                <PageConfigurationSection
                    item={item}
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

                <PageSeoSection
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
                                  onClick: () =>
                                      router.visit(deleteConfirmationUrl),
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
