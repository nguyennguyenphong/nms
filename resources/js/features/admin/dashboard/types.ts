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
    this_week: number;
    this_month: number;
    active_rate: number;
    verified_rate: number;
}

export type RegistrationPeriod = '7d' | '30d' | '90d' | '1y';

export interface RegistrationPeriodData {
    categories: string[];
    users: number[];
    buddhists: number[];
    total_users: number;
    total_buddhists: number;
    avg: number;
}

export interface QuickAction {
    key: 'history' | 'abbot' | 'event' | 'news' | 'scripture' | 'user';
    label: string;
    href: string;
}

export type TrafficPeriod = '7d' | '30d' | '90d' | '1y';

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
    chart: Record<TrafficPeriod, TrafficPeriodData>;
    summary: TrafficSummary;
}

export interface DashboardProps {
    dashboard: DashboardData;
    topNews: NewsItem[];
    recentActivities: ActivityItem[];
    activityLogUrl: string;
    quickActions: QuickAction[];
    userRegistrationData: {
        chart: Record<RegistrationPeriod, RegistrationPeriodData>;
        summary: RegistrationSummary;
    };
    siteTrafficData: SiteTrafficData;
}
