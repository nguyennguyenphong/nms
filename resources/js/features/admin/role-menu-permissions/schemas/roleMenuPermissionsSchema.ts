import { z } from 'zod';

export const roleMenuPermissionFormSchema = z.object({
    role_id: z.string().trim().min(1, 'Vui lòng chọn vai trò.'),
    menu_id: z.string().trim().min(1, 'Vui lòng chọn danh mục menu.'),
    can_view: z.boolean(),
    is_active: z.boolean(),
});
