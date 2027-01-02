import type { CommentDeleteProps } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function DeletePage({ item, urls }: CommentDeleteProps) {
    const { t } = useTranslation();
    const rawContent = String(item.content ?? `#${item.id}`);
    const displayTitle =
        rawContent.length > 80 ? `${rawContent.slice(0, 80)}...` : rawContent;

    return (
        <AdminResourceDeletePage
            headTitle={t('comments.deletePageTitle')}
            pageTitle={t('comments.deletePageTitle')}
            pageDescription={displayTitle}
            moduleLabel={t('pageHeader.breadcrumbs.comments')}
            itemLabel={displayTitle}
            alertTitle={t('comments.deletePageTitle')}
            urls={urls}
        />
    );
}
