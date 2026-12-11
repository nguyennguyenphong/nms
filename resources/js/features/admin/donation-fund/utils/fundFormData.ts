import type {
    DonationFund,
    FundFormData,
} from '@/features/admin/donation-fund/types';

export function getFundFormData(item?: DonationFund): FundFormData {
    return {
        fund_name: item?.fund_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        goal_amount: item?.goal_amount !== null && item?.goal_amount !== undefined ? String(item.goal_amount) : '',
        raised_amount: item?.raised_amount !== undefined ? String(item.raised_amount) : '0',
        start_date: item?.start_date ?? null,
        end_date: item?.end_date ?? null,
        display_order: item ? String(item.display_order) : '',
        is_active: item?.is_active ?? true,
    };
}

export function serializeFundFormData(data: FundFormData): Record<string, unknown> {
    const trimmedName = data.fund_name.trim();
    const trimmedSlug = data.slug.trim();
    const trimmedDescription = data.description.trim();
    const parsedGoal = data.goal_amount.trim() !== '' ? Number(data.goal_amount) : null;
    const parsedRaised = data.raised_amount.trim() !== '' ? Number(data.raised_amount) : 0;
    const parsedOrder = data.display_order.trim() !== '' ? Number(data.display_order) : null;

    return {
        fund_name: trimmedName,
        slug: trimmedSlug !== '' ? trimmedSlug : null,
        description: trimmedDescription !== '' ? trimmedDescription : null,
        goal_amount: parsedGoal,
        raised_amount: parsedRaised,
        start_date: data.start_date || null,
        end_date: data.end_date || null,
        display_order: parsedOrder,
        is_active: data.is_active,
    };
}
