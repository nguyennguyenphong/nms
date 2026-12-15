import { Stack } from '@mantine/core';

import {
    AbbotInformationSection,
    AbbotMediaContentSection,
    AbbotSettingsSection,
    AbbotTenureSection,
} from '@/features/admin/temple-abbot/components/AbbotForm/components';
import { useAbbotForm } from '@/features/admin/temple-abbot/components/AbbotForm/hooks';
import type { AbbotFormProps } from '@/features/admin/temple-abbot/components/AbbotForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function AbbotForm({
    item,
    monastics,
    indexUrl,
    actionUrl,
    deleteUrl,
    exportPdfUrl,
    searchMonasticsUrl,
}: AbbotFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useAbbotForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <AbbotInformationSection
                    value={form.data}
                    errors={form.errors}
                    monastics={monastics}
                    searchMonasticsUrl={searchMonasticsUrl}
                    onChange={form.setData}
                />

                <AbbotTenureSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <AbbotMediaContentSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <AbbotSettingsSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{ loading: form.processing, label: t('actions.save') }}
                    exportPdf={
                        item && exportPdfUrl
                            ? {
                                  show: true,
                                  label: t('actions.exportPdf'),
                                  onClick: () => window.open(exportPdfUrl, '_blank', 'noopener,noreferrer'),
                              }
                            : false
                    }
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: t('actions.delete') }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
