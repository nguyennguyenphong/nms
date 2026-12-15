import { Anchor, Grid, Stack } from '@mantine/core';

import type {
    BuddhistFormChange,
    BuddhistFormData,
} from '@/features/admin/buddhist/components/BuddhistForm/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface BuddhistRefugeSectionProps {
    value: BuddhistFormData;
    errors: Partial<Record<keyof BuddhistFormData, string>>;
    onChange: BuddhistFormChange;
}

function resolveQualificationHref(path: string): string {
    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export default function BuddhistRefugeSection({
    value,
    errors,
    onChange,
}: BuddhistRefugeSectionProps) {
    const { t } = useTranslation();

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
                        <Stack gap={4}>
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
                            {value.url_qualification && (
                                <Anchor
                                    href={resolveQualificationHref(value.url_qualification)}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    size="sm"
                                >
                                    {t('buddhist.viewRefugeCard')}
                                </Anchor>
                            )}
                        </Stack>
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
