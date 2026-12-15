import { router } from '@inertiajs/react';
import { Anchor, Grid, Group, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    BuddhistFormChange,
    BuddhistFormData,
} from '@/features/admin/buddhist/components/BuddhistForm/types';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import DateField from '@/shared/ui/forms/DateField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import AppText from '@/shared/ui/typography/AppText';

interface BuddhistRefugeSectionProps {
    value: BuddhistFormData;
    errors: Partial<Record<keyof BuddhistFormData, string>>;
    exportRefugeCardUrl?: string;
    onChange: BuddhistFormChange;
}

export default function BuddhistRefugeSection({
    value,
    errors,
    exportRefugeCardUrl,
    onChange,
}: BuddhistRefugeSectionProps) {
    const { t } = useTranslation();
    const [exporting, setExporting] = useState(false);

    const canExportRefugeCard =
        Boolean(exportRefugeCardUrl) &&
        value.has_taken_refuge &&
        Boolean(value.refuge_date);

    function handleExportRefugeCard() {
        if (!exportRefugeCardUrl || !canExportRefugeCard) {
            return;
        }

        router.post(
            exportRefugeCardUrl,
            {},
            {
                preserveScroll: true,
                onStart: () => setExporting(true),
                onFinish: () => setExporting(false),
            },
        );
    }

    return (
        <SectionCard
            title={t('cards.buddhistRefuge')}
            description={t('cards.buddhistRefugeDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('buddhist.hasTakenRefuge')}
                            description={t('buddhist.hasTakenRefugeDescription')}
                            checked={value.has_taken_refuge}
                            error={errors.has_taken_refuge}
                            onChange={(event) =>
                                onChange('has_taken_refuge', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <DateField
                            mode="date"
                            required={value.has_taken_refuge}
                            clearable
                            label={t('buddhist.refugeDate')}
                            placeholder={t('buddhist.refugeDatePlaceholder')}
                            value={value.refuge_date || null}
                            error={errors.refuge_date}
                            datePickerProps={{
                                maxDate: new Date(),
                            }}
                            onChange={(nextValue) => onChange('refuge_date', nextValue ?? '')}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <TextField
                            label={t('buddhist.refugeMaster')}
                            placeholder={t('buddhist.refugeMasterPlaceholder')}
                            maxLength={255}
                            value={value.refuge_master}
                            error={errors.refuge_master}
                            onChange={(event) =>
                                onChange('refuge_master', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <TextField
                            label={t('buddhist.refugeCertificateNumber')}
                            placeholder={t('buddhist.refugeCertificateNumberPlaceholder')}
                            maxLength={50}
                            value={value.refuge_certificate_number}
                            error={errors.refuge_certificate_number}
                            onChange={(event) =>
                                onChange('refuge_certificate_number', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('buddhist.urlQualification')}
                            placeholder={t('buddhist.urlQualificationPlaceholder')}
                            maxLength={255}
                            value={value.url_qualification}
                            error={errors.url_qualification}
                            onChange={(event) =>
                                onChange('url_qualification', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>
                </Grid>

                {(canExportRefugeCard || value.url_qualification) && (
                    <Group justify="space-between" align="center" wrap="wrap" gap="sm">
                        <Stack gap={4}>
                            {canExportRefugeCard && (
                                <AppText size="xs" c="dimmed">
                                    {t('buddhist.exportRefugeCardHint')}
                                </AppText>
                            )}
                            {value.url_qualification && (
                                <Anchor
                                    href={value.url_qualification}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    size="sm"
                                >
                                    {t('buddhist.viewRefugeCard')}
                                </Anchor>
                            )}
                        </Stack>

                        {canExportRefugeCard && (
                            <AppButton
                                variant="light"
                                loading={exporting}
                                leftSection={<Icon name="file" size={16} />}
                                onClick={handleExportRefugeCard}
                            >
                                {t('buddhist.exportRefugeCard')}
                            </AppButton>
                        )}
                    </Group>
                )}
            </Stack>
        </SectionCard>
    );
}
