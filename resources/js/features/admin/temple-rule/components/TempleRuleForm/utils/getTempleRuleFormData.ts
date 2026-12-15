import type { TempleRuleFormData } from '@/features/admin/temple-rule/components/TempleRuleForm/types';
import type { TempleRuleItem } from '@/features/admin/temple-rule/types';

export function getTempleRuleFormData(item?: TempleRuleItem | null): TempleRuleFormData {
    return {
        motto: item?.motto ?? '',
        description: item?.description ?? '',
        preamble: item?.preamble ?? '',
        general_regulations: item?.general_regulations ?? '',
        retreatant_rules: item?.retreatant_rules ?? '',
        schedule_content: item?.schedule_content ?? '',
        prohibited_items: item?.prohibited_items ?? '',
        note: item?.note ?? '',
        is_active: item?.is_active ?? true,
        display_order: item?.display_order ?? 0,
        version: item?.version ?? 1,
    };
}

export function serializeTempleRuleFormData(
    data: TempleRuleFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        motto: data.motto,
        description: data.description || null,
        preamble: data.preamble,
        general_regulations: data.general_regulations,
        retreatant_rules: data.retreatant_rules || null,
        schedule_content: data.schedule_content,
        prohibited_items: data.prohibited_items || null,
        note: data.note || null,
        is_active: data.is_active ? 1 : 0,
        display_order: data.display_order === '' ? 0 : data.display_order,
    };

    if (isUpdate) {
        payload._method = 'put';
        payload.version = data.version;
    }

    return payload;
}
