import type { FaqFormValues } from '@/features/admin/faqs/components/FaqForm/types';
import type { FaqItem } from '@/features/admin/faqs/types';

export function getFaqFormData(item?: FaqItem): FaqFormValues {
    return {
        question: item?.question != null ? String(item.question) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        category: item?.category != null ? String(item.category) : 'general',
        answer: item?.answer != null ? String(item.answer) : '',
        asker_name: item?.asker_name ?? '',
        asker_email: item?.asker_email ?? '',
        is_featured: item ? Boolean(item.is_featured) : false,
        show_on_website: item ? Boolean(item.show_on_website) : true,
        send_email_on_answer: item ? Boolean(item.send_email_on_answer) : true,
        display_order: item?.display_order ?? 1,
        is_active: item ? Boolean(item.is_active) : true,
    };
}
