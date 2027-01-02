import { Stack } from '@mantine/core';

import {
    FundConfigurationSection,
    FundFinancialScheduleSection,
    FundInformationSection,
} from '@/features/admin/donation-fund/components/FundForm/components';
import { useFundForm } from '@/features/admin/donation-fund/hooks';
import type { FundFormProps } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function FundForm({
    item,
    indexUrl,
    actionUrl,
    deleteUrl,
}: FundFormProps) {
    const { t } = useTranslation();
    const { form, createSubmitHandler } = useFundForm(item);
    const handleSubmit = createSubmitHandler(actionUrl);

    return (
        <form onSubmit={handleSubmit} noValidate>
            <Stack gap="md">
                <FundInformationSection
                    data={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                    onClearError={(field) => {
                        form.clearErrors(field);
                        form.clearClientErrors(field);
                    }}
                />

                <FundFinancialScheduleSection
                    data={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                    onClearError={(field) => {
                        form.clearErrors(field);
                        form.clearClientErrors(field);
                    }}
                />

                <FundConfigurationSection
                    data={form.data}
                    onChange={form.setField}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    delete={
                        item && deleteUrl
                            ? {
                                  show: true,
                                  href: deleteUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
