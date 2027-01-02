import { z } from 'zod';

export const roleUserFormSchema = z.object({
    user_id: z.string().trim().min(1, 'Vui lòng chọn người dùng.'),
    role_id: z.string().trim().min(1, 'Vui lòng chọn vai trò.'),
    is_active: z.boolean(),
});
