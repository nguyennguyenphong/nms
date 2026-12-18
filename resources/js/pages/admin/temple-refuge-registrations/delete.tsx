import type { TempleRefugeRegistrationDeleteProps } from '@/features/admin/temple-refuge-registrations/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleRefugeRegistrationDelete({ item, urls }: TempleRefugeRegistrationDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Đăng ký Quy Y Tam Bảo"
            moduleLabel="Đăng ký Quy Y Tam Bảo"
            itemLabel={String(item.full_name ?? '#' + item.id)}
            urls={urls}
        />
    );
}
