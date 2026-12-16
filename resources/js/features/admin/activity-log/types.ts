export type SortDirection = 'asc' | 'desc';

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface SelectOption {
    value: string;
    label: string;
}

export interface ActivityLogItem {
    id: number;
    user_id: number | null;
    username_snapshot: string | null;
    role_code_snapshot: string | null;
    module: string;
    subsystem: string | null;
    action: string;
    severity: string;
    model_type: string | null;
    model_name: string | null;
    table_name: string | null;
    record_id: number;
    target_summary: string | null;
    description: string | null;
    ip_address: string | null;
    client_type: string | null;
    request_id: string | null;
    method: string | null;
    status_code: number | null;
    duration_ms: number | null;
    status: string;
    is_security_event: boolean;
    created_at: string | null;
    urls: {
        show: string;
    };
}

export interface ActivityLogDetail extends ActivityLogItem {
    impersonated_by: number | null;
    approved_by: number | null;
    user_email: string | null;
    user_show_url: string | null;
    ip_country: string | null;
    user_agent: string | null;
    session_id: string | null;
    device_id: string | null;
    trace_id: string | null;
    span_id: string | null;
    url: string | null;
    query_params: Record<string, unknown> | null;
    old_values: Record<string, unknown> | null;
    new_values: Record<string, unknown> | null;
    diff_data: Record<string, unknown> | null;
    changed_fields: string[] | null;
    error_message: string | null;
    stack_trace: string | null;
    reason: string | null;
    metadata: Record<string, unknown> | null;
}

export interface ActivityLogFilters {
    search?: string | null;
    action?: string | null;
    severity?: string | null;
    status?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export interface ActivityLogIndexPageProps {
    logs: PaginatedData<ActivityLogItem>;
    filters: ActivityLogFilters;
    totalLogs: number;
    successLogs: number;
    failedLogs: number;
    securityLogs: number;
    actionOptions: SelectOption[];
    severityOptions: SelectOption[];
    statusOptions: SelectOption[];
    perPageOptions: number[];
    urls: {
        index: string;
    };
}
