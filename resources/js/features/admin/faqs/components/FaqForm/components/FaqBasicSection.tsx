import { Stack } from '@mantine/core';

import type { FaqFormValues } from '@/features/admin/faqs/components/FaqForm/types';
import type { FaqItem } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    FeedbackAlert,
    SectionCard,
    TextareaField,
    TextField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface FaqBasicSectionProps {
    item?: FaqItem;
    data: FaqFormValues;
    errors: Partial<Record<keyof FaqFormValues, string>>;
    onChange: <K extends keyof FaqFormValues>(
        key: K,
        value: FaqFormValues[K],
    ) => void;
}

export default function FaqBasicSection({
    item,
    data,
    errors,
    onChange,
}: FaqBasicSectionProps) {
    const { t } = useTranslation();
    const isPendingUserQuestion =
        Boolean(item?.asker_email) &&
        (!item?.answer || String(item.answer).trim() === '');

    return (
        <SectionCard
            title={t('cards.faqBasicTitle')}
            description={t('cards.faqBasicDescription')}
        >
            <Stack gap="md">
                {isPendingUserQuestion && (
                    <FeedbackAlert
                        color="orange"
                        icon={<Icon name="mail" size={18} />}
                        title={t('faqs.pendingAnswer')}
                    >
                        {t('faqs.userQuestionNotice', {
                            asker: item?.asker_name
                                ? `${item.asker_name} (${item.asker_email})`
                                : String(item?.asker_email ?? ''),
                        })}
                    </FeedbackAlert>
                )}
                <AppGrid>
                    <AppGrid.Col span={12}>
                        <TextField
                            required
                            autoFocus={!isPendingUserQuestion}
                            label={t('faqs.question')}
                            placeholder={t('faqs.questionPlaceholder')}
                            value={data.question}
                            error={errors.question}
                            onChange={(e) =>
                                onChange('question', e.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            required
                            label={t('faqs.askerName')}
                            placeholder={t('faqs.askerNamePlaceholder')}
                            value={data.asker_name}
                            error={errors.asker_name}
                            onChange={(e) =>
                                onChange('asker_name', e.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            required
                            label={t('faqs.askerEmail')}
                            placeholder={t('faqs.askerEmailPlaceholder')}
                            type="email"
                            value={data.asker_email}
                            error={errors.asker_email}
                            onChange={(e) =>
                                onChange('asker_email', e.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextField
                            label={t('faqs.slug')}
                            placeholder={t('faqs.slugPlaceholder')}
                            description={t('input.helptexts.slug')}
                            value={data.slug}
                            error={errors.slug}
                            onChange={(e) =>
                                onChange('slug', e.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            required={data.show_on_website}
                            autoFocus={isPendingUserQuestion}
                            autosize
                            minRows={4}
                            label={t('faqs.answer')}
                            placeholder={t('faqs.answerPlaceholder')}
                            value={data.answer}
                            error={errors.answer}
                            onChange={(e) =>
                                onChange('answer', e.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                </AppGrid>
            </Stack>
        </SectionCard>
    );
}
