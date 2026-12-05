
import SectionCard from '@/shared/ui/layout/SectionCard';
import SeoFields from '@/shared/ui/forms/SeoFields';
import { useTranslation } from "@/shared/i18n";
import type { TempleEventFormData } from '@/features/admin/temple-event/components/TempleEventForm/types';

interface EventSeoSectionProps {
    value: Pick<
        TempleEventFormData,
        | 'meta_title'
        | 'meta_slug'
        | 'meta_description'
        | 'meta_keywords'
        | 'canonical_url'
    >;
    errors: Partial<Record<keyof TempleEventFormData, string>>;
    onChange: (
        value: Partial<
            Pick<
                TempleEventFormData,
                | 'meta_title'
                | 'meta_slug'
                | 'meta_description'
                | 'meta_keywords'
                | 'canonical_url'
            >
        >,
    ) => void;
}

export default function EventSeoSection({
    value,
    errors,
    onChange,
}: EventSeoSectionProps) {
    const { t } = useTranslation();
    return (
        <SectionCard title={t('cards.seoTitle')} description={t('cards.seoDescription')}>
            <SeoFields
                value={value}
                onChange={onChange}
                errors={errors}
            />
        </SectionCard>
    );
}
