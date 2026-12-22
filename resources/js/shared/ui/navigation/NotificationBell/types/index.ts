export interface InboxNotificationItem {
    id: number;
    recipient_id: number;
    title: string;
    summary: string | null;
    content: string | null;
    priority: string | null;
    action_url: string | null;
    is_read: boolean;
    delivered_at: string | null;
}
