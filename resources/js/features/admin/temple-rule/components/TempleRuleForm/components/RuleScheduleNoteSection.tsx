import { Grid, Stack } from '@mantine/core';

import type {
    TempleRuleFormChange,
    TempleRuleFormData,
} from '@/features/admin/temple-rule/components/TempleRuleForm/types';
import { useTranslation } from '@/shared/i18n';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';
import TextareaField from '@/shared/ui/forms/TextareaField';

interface RuleScheduleNoteSectionProps {
    value: TempleRuleFormData;
    errors: Partial<Record<keyof TempleRuleFormData, string>>;
    onChange: TempleRuleFormChange;
}

export default function RuleScheduleNoteSection({
    value,
    errors,
    onChange,
}: RuleScheduleNoteSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeRuleScheduleNote')}
            description={t('cards.templeRuleScheduleNoteDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            required
                            label={t('templeRule.scheduleContent')}
                            placeholder={t('templeRule.scheduleContentPlaceholder')}
                            value={value.schedule_content}
                            onChange={(nextValue) =>
                                onChange('schedule_content', nextValue)
                            }
                            error={errors.schedule_content}
                            toolbar="full"
                            minHeight={320}
                            uploadContext="temple-rule"
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('templeRule.note')}
                            placeholder={t('templeRule.notePlaceholder')}
                            maxLength={255}
                            value={value.note}
                            error={errors.note}
                            onChange={(event) => onChange('note', event.currentTarget.value)}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
