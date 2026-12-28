import type { FaqItem, SelectOption } from '@/features/admin/faqs/types';

export interface FaqFormValues {
    question: string;
    slug: string;
    category: string;
    answer: string;
    asker_name: string;
    asker_email: string;
    is_featured: boolean;
    show_on_website: boolean;
    send_email_on_answer: boolean;
    display_order: number;
    is_active: boolean;
}

export interface FaqFormProps {
    item?: FaqItem;
    categoryOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
