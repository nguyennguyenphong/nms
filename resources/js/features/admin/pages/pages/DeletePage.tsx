import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface PageDeleteProps {
    item: PageItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function DeletePage({ item, urls }: PageDeleteProps) {
    const { t } = useTranslation();
    const description = t('pageHeader.pagesDeleteDescription', {
        name: item.title,
    });

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.pagesDeleteTitle')}
            pageTitle={t('pageHeader.pagesDeleteTitle')}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.pages')}
            itemLabel={item.title}
            itemDescription={`/${item.slug}`}
            alertTitle={t('pageHeader.pagesDeleteTitle')}
            alertMessage={description}
            confirmTitle={t('pageHeader.pagesDeleteTitle')}
            confirmMessage={description}
            urls={urls}
        />
    );
}
