import type { TempleNewsFormData } from '@/features/admin/temple-news/components/TempleNewsForm/types';
import { useTranslation } from '@/shared/i18n';
import SeoFields from '@/shared/ui/forms/SeoFields';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface NewsSeoSectionProps {
    value: Pick<
        TempleNewsFormData,
        'meta_title' | 'meta_slug' | 'meta_description' | 'meta_keywords' | 'canonical_url'
    >;
    errors: Partial<Record<keyof TempleNewsFormData, string>>;
    onChange: (
        value: Partial<
            Pick<
                TempleNewsFormData,
                'meta_title' | 'meta_slug' | 'meta_description' | 'meta_keywords' | 'canonical_url'
            >
        >,
    ) => void;
}

export default function NewsSeoSection({
    value,
    errors,
    onChange,
}: NewsSeoSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard title={t('cards.seoTitle')} description={t('cards.seoDescription')}>
            <SeoFields value={value} onChange={onChange} errors={errors} />
        </SectionCard>
    );
}
