import type {
    BuddhistFormChange,
    BuddhistFormData,
} from '@/features/admin/buddhist/components/BuddhistForm/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    AppStack,
    SectionCard,
    SwitchField,
    TextField,
} from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField';

interface BuddhistRefugeSectionProps {
    value: BuddhistFormData;
    errors: Partial<Record<keyof BuddhistFormData, string>>;
    onChange: BuddhistFormChange;
}

function resolveQualificationHref(path: string): string {
    if (
        path.startsWith('http://') ||
        path.startsWith('https://') ||
        path.startsWith('/')
    ) {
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

    const handleToggleRefuge = (checked: boolean) => {
        onChange('has_taken_refuge', checked);
        if (!checked) {
            onChange('refuge_date', '');
            onChange('refuge_master', '');
            onChange('refuge_certificate_number', '');
        }
    };

    return (
        <SectionCard
            title={t('cards.buddhistRefuge')}
            description={t('cards.buddhistRefugeDescription')}
        >
            <AppStack gap="md">
                <AppGrid align="flex-end">
                    <AppGrid.Col span={12}>
                        <SwitchField
                            label={t('buddhist.hasTakenRefuge')}
                            description={t('buddhist.hasTakenRefugeDescription')}
                            checked={value.has_taken_refuge}
                            error={errors.has_taken_refuge}
                            onChange={(event) =>
                                handleToggleRefuge(event.currentTarget.checked)
                            }
                        />
                    </AppGrid.Col>

                    {value.has_taken_refuge && (
                        <>
                            <AppGrid.Col span={{ base: 12, md: 4 }}>
                                <DateField
                                    mode="date"
                                    required
                                    clearable
                                    label={t('buddhist.refugeDate')}
                                    placeholder={t(
                                        'buddhist.refugeDatePlaceholder',
                                    )}
                                    value={value.refuge_date || null}
                                    error={errors.refuge_date}
                                    datePickerProps={{
                                        maxDate: new Date(),
                                    }}
                                    onChange={(nextValue) =>
                                        onChange(
                                            'refuge_date',
                                            typeof nextValue === 'string'
                                                ? nextValue
                                                : '',
                                        )
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={{ base: 12, md: 4 }}>
                                <TextField
                                    required
                                    label={t('buddhist.refugeMaster')}
                                    placeholder={t(
                                        'buddhist.refugeMasterPlaceholder',
                                    )}
                                    maxLength={255}
                                    value={value.refuge_master}
                                    error={errors.refuge_master}
                                    onChange={(event) =>
                                        onChange(
                                            'refuge_master',
                                            event.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={{ base: 12, md: 4 }}>
                                <TextField
                                    label={t(
                                        'buddhist.refugeCertificateNumber',
                                    )}
                                    placeholder={t(
                                        'buddhist.refugeCertificateNumberPlaceholder',
                                    )}
                                    maxLength={50}
                                    value={value.refuge_certificate_number}
                                    error={errors.refuge_certificate_number}
                                    onChange={(event) =>
                                        onChange(
                                            'refuge_certificate_number',
                                            event.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={12}>
                                <AppStack gap={4}>
                                    <TextField
                                        label={t('buddhist.urlQualification')}
                                        placeholder={t(
                                            'buddhist.urlQualificationPlaceholder',
                                        )}
                                        maxLength={255}
                                        value={value.url_qualification}
                                        error={errors.url_qualification}
                                        onChange={(event) =>
                                            onChange(
                                                'url_qualification',
                                                event.currentTarget.value,
                                            )
                                        }
                                    />
                                    {value.url_qualification && (
                                        <a
                                            href={resolveQualificationHref(
                                                value.url_qualification,
                                            )}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            style={{
                                                fontSize: 'var(--mantine-font-size-sm)',
                                                color: 'var(--mantine-color-blue-6)',
                                                textDecoration: 'none',
                                            }}
                                        >
                                            {t('buddhist.viewRefugeCard')}
                                        </a>
                                    )}
                                </AppStack>
                            </AppGrid.Col>
                        </>
                    )}
                </AppGrid>
            </AppStack>
        </SectionCard>
    );
}
