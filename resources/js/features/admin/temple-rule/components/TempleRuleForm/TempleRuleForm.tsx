import { Stack } from '@mantine/core';

import {
    RuleOverviewSection,
    RuleRegulationsSection,
    RuleScheduleNoteSection,
} from '@/features/admin/temple-rule/components/TempleRuleForm/components';
import { useTempleRuleForm } from '@/features/admin/temple-rule/components/TempleRuleForm/hooks';
import type { TempleRuleFormProps } from '@/features/admin/temple-rule/components/TempleRuleForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleRuleForm({ item, actionUrl }: TempleRuleFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useTempleRuleForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <RuleOverviewSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <RuleRegulationsSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <RuleScheduleNoteSection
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
