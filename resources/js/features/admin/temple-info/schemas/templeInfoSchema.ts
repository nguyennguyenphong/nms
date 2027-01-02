import { z } from 'zod';

import {
    optionalEmailSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeInfoSchema = z
    .object({
        name: requiredTextSchema(255),
        address: requiredTextSchema(500),
        founding_year: optionalTextSchema(50),
        slogan: optionalTextSchema(255),
        phone: optionalTextSchema(50),
        email: optionalEmailSchema,
        facebook_url: optionalUrlSchema,
        youtube_url: optionalUrlSchema,
        tiktok_url: optionalUrlSchema,
        zalo_url: optionalUrlSchema,
    })
    .passthrough();
