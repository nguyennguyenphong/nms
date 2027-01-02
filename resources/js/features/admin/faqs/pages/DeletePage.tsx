import type { FaqDeleteProps } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function DeletePage({ item, urls }: FaqDeleteProps) {
    const { t } = useTranslation();
    const displayTitle = String(item.question ?? `#${item.id}`);

    return (
        <AdminResourceDeletePage
            headTitle={t('faqs.deletePageTitle')}
            pageTitle={t('faqs.deletePageTitle')}
            pageDescription={displayTitle}
            moduleLabel={t('pageHeader.breadcrumbs.faqs')}
            itemLabel={displayTitle}
            alertTitle={t('faqs.deletePageTitle')}
            urls={urls}
        />
    );
}
