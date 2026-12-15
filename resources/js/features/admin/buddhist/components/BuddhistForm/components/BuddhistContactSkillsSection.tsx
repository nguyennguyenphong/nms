import { Grid, TagsInput } from '@mantine/core';

import type {
    BuddhistFormChange,
    BuddhistFormData,
} from '@/features/admin/buddhist/components/BuddhistForm/types';
import { useTranslation } from '@/shared/i18n';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface BuddhistContactSkillsSectionProps {
    value: BuddhistFormData;
    errors: Partial<Record<keyof BuddhistFormData, string>>;
    onChange: BuddhistFormChange;
}

export default function BuddhistContactSkillsSection({
    value,
    errors,
    onChange,
}: BuddhistContactSkillsSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.buddhistContactSkills')}
            description={t('cards.buddhistContactSkillsDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('buddhist.city')}
                        placeholder={t('buddhist.cityPlaceholder')}
                        maxLength={100}
                        value={value.city}
                        error={errors.city}
                        onChange={(event) => onChange('city', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('buddhist.ward')}
                        placeholder={t('buddhist.wardPlaceholder')}
                        maxLength={100}
                        value={value.ward}
                        error={errors.ward}
                        onChange={(event) => onChange('ward', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TextareaField
                        label={t('buddhist.address')}
                        placeholder={t('buddhist.addressPlaceholder')}
                        maxLength={2000}
                        rows={2}
                        value={value.address}
                        error={errors.address}
                        onChange={(event) => onChange('address', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('buddhist.occupation')}
                        placeholder={t('buddhist.occupationPlaceholder')}
                        maxLength={255}
                        value={value.occupation}
                        error={errors.occupation}
                        onChange={(event) => onChange('occupation', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('buddhist.educationLevel')}
                        placeholder={t('buddhist.educationLevelPlaceholder')}
                        maxLength={100}
                        value={value.education_level}
                        error={errors.education_level}
                        onChange={(event) =>
                            onChange('education_level', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TagsInput
                        label={t('buddhist.volunteerSkills')}
                        placeholder={t('buddhist.volunteerSkillsPlaceholder')}
                        value={value.volunteer_skills}
                        error={errors.volunteer_skills}
                        clearable
                        onChange={(nextValue) => onChange('volunteer_skills', nextValue)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
