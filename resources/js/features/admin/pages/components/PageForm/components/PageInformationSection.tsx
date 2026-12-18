import { Grid } from '@mantine/core';
import { useState } from 'react';

import type {
    PageFormChange,
    PageFormData,
} from '@/features/admin/pages/components/PageForm/types';
import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PageInformationSectionProps {
    item?: PageItem | null;
    value: PageFormData;
    errors: Partial<Record<keyof PageFormData, string>>;
    onChange: PageFormChange;
}

function toSlug(input: string): string {
    return input
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

export default function PageInformationSection({
    item,
    value,
    errors,
    onChange,
}: PageInformationSectionProps) {
    const { t } = useTranslation();
    const isSystemPage = Boolean(item?.is_system);
    const [slugTouched, setSlugTouched] = useState(Boolean(item));

    return (
        <SectionCard
            title={t('cards.pagesInformation')}
            description={t('cards.pagesInformationDescription')}
        >
            <Grid>
                {isSystemPage ? (
                    <Grid.Col span={12}>
                        <FeedbackAlert
                            color="blue"
                            icon={<Icon name="infoCircle" size={18} />}
                            title={t('pages.systemNoticeTitle')}
                        >
                            {t('pages.systemNotice')}
                        </FeedbackAlert>
                    </Grid.Col>
                ) : null}

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus={!item}
                        label={t('pages.title')}
                        placeholder={t('pages.titlePlaceholder')}
                        value={value.title}
                        error={errors.title}
                        onChange={(event) => {
                            const nextTitle = event.currentTarget.value;
                            onChange('title', nextTitle);
                            if (!slugTouched && !isSystemPage) {
                                onChange('slug', toSlug(nextTitle));
                            }
                        }}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        disabled={isSystemPage}
                        label={t('pages.slug')}
                        placeholder={t('pages.slugPlaceholder')}
                        description={
                            isSystemPage
                                ? t('pages.slugSystemLocked')
                                : undefined
                        }
                        value={value.slug}
                        error={errors.slug}
                        onChange={(event) => {
                            setSlugTouched(true);
                            onChange('slug', event.currentTarget.value);
                        }}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label={t('pages.version')}
                        placeholder={t('pages.versionPlaceholder')}
                        value={value.version}
                        error={errors.version}
                        onChange={(event) =>
                            onChange('version', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <SwitchField
                        label={t('pages.isActive')}
                        checked={value.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <SwitchField
                        label={t('pages.isSystem')}
                        disabled={isSystemPage}
                        checked={value.is_system}
                        error={errors.is_system}
                        onChange={(event) =>
                            onChange('is_system', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TinyMCEEditor
                        required
                        label={t('pages.content')}
                        placeholder={t('pages.contentPlaceholder')}
                        value={value.content}
                        error={errors.content}
                        onChange={(nextContent) =>
                            onChange('content', nextContent)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
