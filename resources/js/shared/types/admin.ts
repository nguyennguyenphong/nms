export interface AdminSharedProps extends Record<string, unknown> {
    admin: {
        user: {
            username: string;
            email: string;
        } | null;
        routes: {
            dashboard: string;
            news: string;
            newsCreate: string;
            events: string;
            retreats: string;
            logout: string;
        };
    };
    flash: {
        toast: {
            type: string;
            message: string;
        } | null;
    };
}
