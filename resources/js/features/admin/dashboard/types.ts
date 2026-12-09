export type ChartPeriod = '7d' | '30d' | '90d' | '1y';

export interface NewsItem {
    id: number;
    title: string;
    category: string;
    author: string;
    status: string;
    views: number;
    createdAt: string | null;
    publishedAt: string | null;
    detailUrl: string;
}

export interface DashboardData {
    totalNews: number;
    publishedNewsCount: number;
    draftNewsCount: number;
    totalNewsViews: number;
    averageViews: number;
    totalComments: number;
    pendingCommentsCount: number;
    totalBuddhists: number;
    totalMonastics: number;
    totalEvents: number;
    totalRetreats: number;
    totalSubscribers: number;
    totalMedia: number;
    totalShares: number;
    totalCategories: number;
    totalVolunteerTeams: number;
    totalPrayerRequests: number;
    totalMemorialTablets: number;
}

export interface ActivityItem {
    type: string;
    title: string;
    userName: string;
    timeAgo: string;
    href: string | null;
}

export interface RegistrationSummary {
    total_users: number;
    active_rate: number;
}

export interface RegistrationPeriodData {
    categories: string[];
    users: number[];
    buddhists: number[];
    total_users: number;
    total_buddhists: number;
    avg: number;
}

export interface TrafficPeriodData {
    categories: string[];
    visitors: number[];
    pageviews: number[];
    total_visitors: number;
    total_pageviews: number;
    avg: number;
}

export interface TrafficSummary {
    online_now: number;
    today_visitors: number;
    today_pageviews: number;
    total_visitors: number;
    total_pageviews: number;
}

export interface SiteTrafficData {
    chart: Record<ChartPeriod, TrafficPeriodData>;
    summary: TrafficSummary;
}

export interface SubscriberPeriodData {
    categories: string[];
    subscribed: number[];
    unsubscribed: number[];
    total_subscribed: number;
    total_unsubscribed: number;
    avg: number;
}

export interface SubscriberSummary {
    total: number;
    active: number;
    pending: number;
    unsubscribed: number;
    active_rate: number;
}

export interface EmailSubscriberData {
    chart: Record<ChartPeriod, SubscriberPeriodData>;
    summary: SubscriberSummary;
}

export interface DashboardProps {
    dashboard: DashboardData;
    activityLogUrl: string;
    topNews?: NewsItem[];
    recentActivities?: ActivityItem[];
    userRegistrationData?: {
        chart: Record<ChartPeriod, RegistrationPeriodData>;
        summary: RegistrationSummary;
    };
    emailSubscriberData?: EmailSubscriberData;
    siteTrafficData?: SiteTrafficData;
}
