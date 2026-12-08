import type { CharityActivityFormData } from '@/features/admin/charity-activity/components/CharityActivityForm/types';
import { useTranslation } from '@/shared/i18n';
import SeoFields from '@/shared/ui/forms/SeoFields';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ActivitySeoSectionProps {
    value: Pick<
        CharityActivityFormData,
        'meta_title' | 'meta_slug' | 'meta_description' | 'meta_keywords' | 'canonical_url'
    >;
    onChange: (
        value: Pick<
            CharityActivityFormData,
            'meta_title' | 'meta_slug' | 'meta_description' | 'meta_keywords' | 'canonical_url'
        >,
    ) => void;
    errors?: Partial<Record<keyof CharityActivityFormData, string>>;
}

export default function ActivitySeoSection({ value, onChange, errors }: ActivitySeoSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('charityActivity.sectionSeoTitle')}
            description={t('charityActivity.sectionSeoDescription')}
        >
            <SeoFields value={value} onChange={onChange} errors={errors} />
        </SectionCard>
    );
}
