import { Grid, Stack } from '@mantine/core';

import type {
    TempleRuleFormChange,
    TempleRuleFormData,
} from '@/features/admin/temple-rule/components/TempleRuleForm/types';
import { useTranslation } from '@/shared/i18n';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RuleOverviewSectionProps {
    value: TempleRuleFormData;
    errors: Partial<Record<keyof TempleRuleFormData, string>>;
    onChange: TempleRuleFormChange;
}

export default function RuleOverviewSection({
    value,
    errors,
    onChange,
}: RuleOverviewSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeRuleOverview')}
            description={t('cards.templeRuleOverviewDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 8 }}>
                        <TextField
                            autoFocus
                            required
                            label={t('templeRule.motto')}
                            placeholder={t('templeRule.mottoPlaceholder')}
                            maxLength={255}
                            value={value.motto}
                            error={errors.motto}
                            onChange={(event) => onChange('motto', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <NumberField
                            label={t('templeRule.displayOrder')}
                            placeholder={t('templeRule.displayOrderPlaceholder')}
                            min={0}
                            max={9998}
                            allowDecimal={false}
                            value={value.display_order}
                            error={errors.display_order}
                            onChange={(nextValue) =>
                                onChange(
                                    'display_order',
                                    typeof nextValue === 'number' ? nextValue : '',
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('templeRule.isActive')}
                            description={t('templeRule.isActiveDescription')}
                            checked={value.is_active}
                            error={errors.is_active}
                            onChange={(event) =>
                                onChange('is_active', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('templeRule.description')}
                            placeholder={t('templeRule.descriptionPlaceholder')}
                            maxLength={65535}
                            rows={3}
                            value={value.description}
                            error={errors.description}
                            onChange={(event) =>
                                onChange('description', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            required
                            label={t('templeRule.preamble')}
                            placeholder={t('templeRule.preamblePlaceholder')}
                            value={value.preamble}
                            onChange={(nextValue) => onChange('preamble', nextValue)}
                            error={errors.preamble}
                            toolbar="full"
                            minHeight={280}
                            uploadContext="temple-rule"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
