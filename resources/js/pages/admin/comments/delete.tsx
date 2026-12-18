import type { CommentDeleteProps } from '@/features/admin/comments/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function CommentDelete({ item, urls }: CommentDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Quản lý bình luận"
            moduleLabel="Quản lý bình luận"
            itemLabel={String(item.content ?? '#' + item.id)}
            urls={urls}
        />
    );
}
