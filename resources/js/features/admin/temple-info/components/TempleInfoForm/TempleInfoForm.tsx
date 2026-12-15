import { Stack } from '@mantine/core';

import {
    TempleContactSection,
    TempleInformationSection,
    TempleMediaMapSection,
    TempleOrientationBankSection,
} from '@/features/admin/temple-info/components/TempleInfoForm/components';
import { useTempleInfoForm } from '@/features/admin/temple-info/components/TempleInfoForm/hooks';
import type { TempleInfoFormProps } from '@/features/admin/temple-info/components/TempleInfoForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleInfoForm({ item, actionUrl }: TempleInfoFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useTempleInfoForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <TempleInformationSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <TempleContactSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <TempleMediaMapSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <TempleOrientationBankSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <AppActions
                    back={false}
                    delete={false}
                    save={{ loading: form.processing, label: t('actions.save') }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
