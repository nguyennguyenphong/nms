import { Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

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
    const { form, submitForm } = useFundForm(item);

    function handleSubmit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        submitForm(actionUrl);
    }

    return (
        <form onSubmit={handleSubmit} noValidate>
            <Stack gap="md">
                <FundInformationSection
                    data={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                    onClearError={(field) => form.clearErrors(field)}
                />

                <FundFinancialScheduleSection
                    data={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                    onClearError={(field) => form.clearErrors(field)}
                />

                <FundConfigurationSection
                    data={form.data}
                    onChange={form.setData}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{ loading: form.processing, label: t('actions.save') }}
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
