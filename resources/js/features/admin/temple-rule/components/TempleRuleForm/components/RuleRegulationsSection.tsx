import { Grid, Stack } from '@mantine/core';

import type {
    TempleRuleFormChange,
    TempleRuleFormData,
} from '@/features/admin/temple-rule/components/TempleRuleForm/types';
import { useTranslation } from '@/shared/i18n';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RuleRegulationsSectionProps {
    value: TempleRuleFormData;
    errors: Partial<Record<keyof TempleRuleFormData, string>>;
    onChange: TempleRuleFormChange;
}

export default function RuleRegulationsSection({
    value,
    errors,
    onChange,
}: RuleRegulationsSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeRuleRegulations')}
            description={t('cards.templeRuleRegulationsDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            required
                            label={t('templeRule.generalRegulations')}
                            placeholder={t('templeRule.generalRegulationsPlaceholder')}
                            value={value.general_regulations}
                            onChange={(nextValue) =>
                                onChange('general_regulations', nextValue)
                            }
                            error={errors.general_regulations}
                            toolbar="full"
                            minHeight={340}
                            uploadContext="temple-rule"
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t('templeRule.retreatantRules')}
                            placeholder={t('templeRule.retreatantRulesPlaceholder')}
                            value={value.retreatant_rules}
                            onChange={(nextValue) =>
                                onChange('retreatant_rules', nextValue)
                            }
                            error={errors.retreatant_rules}
                            toolbar="full"
                            minHeight={300}
                            uploadContext="temple-rule"
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t('templeRule.prohibitedItems')}
                            placeholder={t('templeRule.prohibitedItemsPlaceholder')}
                            value={value.prohibited_items}
                            onChange={(nextValue) =>
                                onChange('prohibited_items', nextValue)
                            }
                            error={errors.prohibited_items}
                            toolbar="full"
                            minHeight={260}
                            uploadContext="temple-rule"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
