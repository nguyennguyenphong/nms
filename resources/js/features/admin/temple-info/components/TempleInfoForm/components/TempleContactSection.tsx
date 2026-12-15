import { Grid } from '@mantine/core';

import type {
    TempleInfoFormChange,
    TempleInfoFormData,
} from '@/features/admin/temple-info/components/TempleInfoForm/types';
import { useTranslation } from '@/shared/i18n';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface TempleContactSectionProps {
    value: TempleInfoFormData;
    errors: Partial<Record<keyof TempleInfoFormData, string>>;
    onChange: TempleInfoFormChange;
}

export default function TempleContactSection({
    value,
    errors,
    onChange,
}: TempleContactSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeContact')}
            description={t('cards.templeContactDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        required
                        label={t('templeInfo.phone')}
                        placeholder={t('templeInfo.phonePlaceholder')}
                        maxLength={15}
                        value={value.phone}
                        error={errors.phone}
                        onChange={(event) => onChange('phone', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        required
                        type="email"
                        label={t('templeInfo.email')}
                        placeholder={t('templeInfo.emailPlaceholder')}
                        maxLength={100}
                        value={value.email}
                        error={errors.email}
                        onChange={(event) => onChange('email', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        required
                        label={t('templeInfo.contactPerson')}
                        placeholder={t('templeInfo.contactPersonPlaceholder')}
                        maxLength={255}
                        value={value.contact_person}
                        error={errors.contact_person}
                        onChange={(event) => onChange('contact_person', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.facebookUrl')}
                        placeholder={t('templeInfo.facebookUrlPlaceholder')}
                        maxLength={255}
                        value={value.facebook_url}
                        error={errors.facebook_url}
                        onChange={(event) => onChange('facebook_url', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.youtubeUrl')}
                        placeholder={t('templeInfo.youtubeUrlPlaceholder')}
                        maxLength={255}
                        value={value.youtube_url}
                        error={errors.youtube_url}
                        onChange={(event) => onChange('youtube_url', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.tiktokUrl')}
                        placeholder={t('templeInfo.tiktokUrlPlaceholder')}
                        maxLength={255}
                        value={value.tiktok_url}
                        error={errors.tiktok_url}
                        onChange={(event) => onChange('tiktok_url', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.zaloUrl')}
                        placeholder={t('templeInfo.zaloUrlPlaceholder')}
                        maxLength={255}
                        value={value.zalo_url}
                        error={errors.zalo_url}
                        onChange={(event) => onChange('zalo_url', event.currentTarget.value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
