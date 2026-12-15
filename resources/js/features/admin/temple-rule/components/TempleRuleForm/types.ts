import type { TempleRuleItem } from '@/features/admin/temple-rule/types';

export interface TempleRuleFormData {
    motto: string;
    description: string;
    preamble: string;
    general_regulations: string;
    retreatant_rules: string;
    schedule_content: string;
    prohibited_items: string;
    note: string;
    is_active: boolean;
    display_order: number | '';
    version: number;
}

export type TempleRuleFormChange = <K extends keyof TempleRuleFormData>(
    field: K,
    value: TempleRuleFormData[K],
) => void;

export interface TempleRuleFormProps {
    item: TempleRuleItem | null;
    actionUrl: string;
}
