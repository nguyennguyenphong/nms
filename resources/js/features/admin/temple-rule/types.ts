export interface TempleRuleItem {
    id: number;
    motto: string;
    description: string | null;
    preamble: string;
    general_regulations: string;
    retreatant_rules: string | null;
    schedule_content: string;
    prohibited_items: string | null;
    note: string | null;
    is_active: boolean;
    display_order: number;
    version: number;
    deleted_at: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
}

export interface TempleRuleUrls {
    index: string;
    store: string;
    update: string | null;
}

export interface TempleRulePageProps {
    item: TempleRuleItem | null;
    urls: TempleRuleUrls;
}
