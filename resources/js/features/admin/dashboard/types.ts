export interface NewsItem {
    id: number;
    title: string;
    category: string;
    author: string;
    status: string;
    views: number;
    createdAt: string | null;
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
}

export interface CategorySummary {
    name: string;
    count: number;
    percent: number;
}

export interface ActivityItem {
    type: string;
    title: string;
    userName: string;
    timeAgo: string;
}

export interface ScheduleItem {
    id: string;
    title: string;
    start: string;
}

export interface RegistrationSummary {
    total_users: number;
    this_week: number;
    this_month: number;
    active_rate: number;
    verified_rate: number;
}

export interface DashboardProps {
    dashboard: DashboardData;
    recentNews: NewsItem[];
    topNews: NewsItem[];
    categoryStats: CategorySummary[];
    recentActivities: ActivityItem[];
    calendarEvents: ScheduleItem[];
    userRegistrationData: {
        summary: RegistrationSummary;
    };
}
