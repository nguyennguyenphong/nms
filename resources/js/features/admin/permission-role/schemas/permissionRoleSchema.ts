import { z } from 'zod';

export const permissionRoleFormSchema = z.object({
    role_id: z.string().trim().min(1, 'Vui lòng chọn vai trò.'),
    permission_id: z.string().trim().min(1, 'Vui lòng chọn quyền hạn.'),
    is_active: z.boolean(),
});
