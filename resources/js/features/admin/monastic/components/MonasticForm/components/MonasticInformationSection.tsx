import { Grid } from '@mantine/core';

import type {
    MonasticFormChange,
    MonasticFormData,
} from '@/features/admin/monastic/components/MonasticForm/types';
import type { SelectOption } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import SelectField from '@/shared/ui/forms/SelectField';

interface MonasticInformationSectionProps {
    value: MonasticFormData;
    errors: Partial<Record<keyof MonasticFormData, string>>;
    users: SelectOption[];
    genders: SelectOption[];
    onChange: MonasticFormChange;
}

export default function MonasticInformationSection({
    value,
    errors,
    users,
    genders,
    onChange,
}: MonasticInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.monasticInformation')}
            description={t('cards.monasticInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        autoFocus
                        required
                        label={t('monastic.dharmaName')}
                        placeholder={t('monastic.dharmaNamePlaceholder')}
                        maxLength={100}
                        value={value.dharma_name}
                        error={errors.dharma_name}
                        onChange={(event) => onChange('dharma_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.fullName')}
                        placeholder={t('monastic.fullNamePlaceholder')}
                        maxLength={255}
                        value={value.full_name}
                        error={errors.full_name}
                        onChange={(event) => onChange('full_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.hanNomName')}
                        placeholder={t('monastic.hanNomNamePlaceholder')}
                        maxLength={150}
                        value={value.han_nom_name}
                        error={errors.han_nom_name}
                        onChange={(event) => onChange('han_nom_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('monastic.gender')}
                        placeholder={t('monastic.genderPlaceholder')}
                        data={genders}
                        value={value.gender || null}
                        error={errors.gender}
                        onChange={(nextValue) => onChange('gender', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <AppCombobox
                        label={t('monastic.userAccount')}
                        placeholder={t('monastic.userAccountPlaceholder')}
                        data={users}
                        value={value.user_id || null}
                        error={errors.user_id}
                        onChange={(nextValue) => onChange('user_id', nextValue ?? '')}
                        searchable
                        clearable
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.rankTitle')}
                        placeholder={t('monastic.rankTitlePlaceholder')}
                        maxLength={150}
                        value={value.rank_title}
                        error={errors.rank_title}
                        onChange={(event) => onChange('rank_title', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.roleAtTemple')}
                        placeholder={t('monastic.roleAtTemplePlaceholder')}
                        maxLength={150}
                        value={value.role_at_temple}
                        error={errors.role_at_temple}
                        onChange={(event) =>
                            onChange('role_at_temple', event.currentTarget.value)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
