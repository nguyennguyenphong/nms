import { z } from 'zod';

import { optionalTextSchema } from '@/shared/forms/commonSchemas';

export const volunteerTeamMemberSchema = z
    .object({
        team_id: z.string().min(1, 'Vui lòng chọn ban tình nguyện.'),
        buddhist_id: z.string().min(1, 'Vui lòng chọn Phật tử thành viên.'),
        joined_at: optionalTextSchema(50),
        left_at: optionalTextSchema(50),
        is_active: z.boolean(),
    })
    .passthrough();
