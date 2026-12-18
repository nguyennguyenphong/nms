import type { ExportTemplateDeleteProps } from '@/features/admin/export-templates/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function ExportTemplateDelete({ item, urls }: ExportTemplateDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Mẫu xuất dữ liệu"
            moduleLabel="Mẫu xuất dữ liệu"
            itemLabel={String(item.name ?? '#' + item.id)}
            urls={urls}
        />
    );
}
