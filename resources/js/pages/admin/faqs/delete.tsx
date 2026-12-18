import type { FaqDeleteProps } from '@/features/admin/faqs/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function FaqDelete({ item, urls }: FaqDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Câu hỏi thường gặp (FAQ)"
            moduleLabel="Câu hỏi thường gặp (FAQ)"
            itemLabel={String(item.question ?? '#' + item.id)}
            urls={urls}
        />
    );
}
