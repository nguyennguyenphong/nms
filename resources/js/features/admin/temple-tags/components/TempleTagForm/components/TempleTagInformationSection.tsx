import type { TempleTagFormValues } from '@/features/admin/temple-tags/components/TempleTagForm/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    AppStack,
    FeedbackAlert,
    SectionCard,
    TextField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleTagInformationSectionProps {
    data: TempleTagFormValues;
    errors: Partial<Record<keyof TempleTagFormValues, string>>;
    usageCount?: number;
    onChange: <K extends keyof TempleTagFormValues>(
        key: K,
        value: TempleTagFormValues[K],
    ) => void;
}

export default function TempleTagInformationSection({
    data,
    errors,
    usageCount = 0,
    onChange,
}: TempleTagInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeTags.sectionTitle')}
            description={t('templeTags.sectionDescription')}
        >
            <AppStack gap="md">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            required
                            autoFocus
                            label={t('templeTags.name')}
                            placeholder={t('templeTags.namePlaceholder')}
                            description={t('templeTags.nameHelpText')}
                            value={data.name}
                            error={errors.name}
                            maxLength={100}
                            onChange={(event) =>
                                onChange('name', event.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label={t('templeTags.slug')}
                            placeholder={t('templeTags.slugPlaceholder')}
                            description={t('templeTags.slugHelpText')}
                            value={data.slug}
                            error={errors.slug}
                            maxLength={100}
                            onChange={(event) =>
                                onChange('slug', event.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                </AppGrid>

                {usageCount > 0 ? (
                    <FeedbackAlert
                        color="blue"
                        icon={<Icon name="infoCircle" size={18} />}
                        title={t('templeTags.inUseNoticeTitle').replace(
                            ':count',
                            String(usageCount),
                        )}
                    >
                        {t('templeTags.inUseNoticeDescription')}
                    </FeedbackAlert>
                ) : null}
            </AppStack>
        </SectionCard>
    );
}
