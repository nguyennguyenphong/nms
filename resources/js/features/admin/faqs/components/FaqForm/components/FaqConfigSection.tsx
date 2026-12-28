import { Badge, Group, Stack } from '@mantine/core';

import type { FaqFormValues } from '@/features/admin/faqs/components/FaqForm/types';
import type { FaqItem, SelectOption } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    NumberField,
    SectionCard,
    SelectField,
    SwitchField,
} from '@/shared/ui';

interface FaqConfigSectionProps {
    item?: FaqItem;
    data: FaqFormValues;
    errors: Partial<Record<keyof FaqFormValues, string>>;
    categoryOptions: SelectOption[];
    onChange: <K extends keyof FaqFormValues>(
        key: K,
        value: FaqFormValues[K],
    ) => void;
}

export default function FaqConfigSection({
    item,
    data,
    errors,
    categoryOptions,
    onChange,
}: FaqConfigSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.faqConfigTitle')}
            description={t('cards.faqConfigDescription')}
        >
            <Stack gap="md">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            label={t('faqs.category')}
                            placeholder={t('faqs.categoryPlaceholder')}
                            data={categoryOptions}
                            value={data.category}
                            error={errors.category}
                            onChange={(value) =>
                                onChange('category', value ?? 'general')
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t('faqs.displayOrder')}
                            placeholder={t('faqs.displayOrderPlaceholder')}
                            min={0}
                            max={9999}
                            value={data.display_order}
                            error={errors.display_order}
                            onChange={(v) =>
                                onChange('display_order', Number(v || 0))
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('faqs.showOnWebsite')}
                            description={t('faqs.showOnWebsiteDescription')}
                            checked={data.show_on_website}
                            error={errors.show_on_website}
                            onChange={(e) =>
                                onChange(
                                    'show_on_website',
                                    e.currentTarget.checked,
                                )
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('faqs.isFeatured')}
                            description={t('faqs.isFeaturedDescription')}
                            checked={data.is_featured}
                            error={errors.is_featured}
                            onChange={(e) =>
                                onChange('is_featured', e.currentTarget.checked)
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('faqs.sendEmailOnAnswer')}
                            description={t('faqs.sendEmailOnAnswerDescription')}
                            checked={data.send_email_on_answer}
                            error={errors.send_email_on_answer}
                            onChange={(e) =>
                                onChange(
                                    'send_email_on_answer',
                                    e.currentTarget.checked,
                                )
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <SwitchField
                            label={t('faqs.isActive')}
                            description={t('input.helptexts.active')}
                            checked={data.is_active}
                            error={errors.is_active}
                            onChange={(e) =>
                                onChange('is_active', e.currentTarget.checked)
                            }
                        />
                    </AppGrid.Col>
                </AppGrid>

                {item && (item.answered_at || item.email_sent_at) && (
                    <Group gap="xs">
                        {item.answered_at && (
                            <Badge variant="light" color="teal">
                                {t('faqs.answeredAt')}: {item.answered_at}
                            </Badge>
                        )}
                        {item.email_sent_at && (
                            <Badge variant="light" color="blue">
                                {t('faqs.emailSentAt')}: {item.email_sent_at}
                            </Badge>
                        )}
                    </Group>
                )}
            </Stack>
        </SectionCard>
    );
}
