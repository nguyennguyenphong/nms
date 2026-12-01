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
            authLogin: string;
            authLoginPost: string;
            authForgotPassword: string;
            authForgotPasswordPost: string;
            authVerifyOtp: string;
            authVerifyOtpPost: string;
            authConfirmPassword: string;
            authConfirmPasswordPost: string;
            authResendOtp: string;
        };
    };
    flash: {
        toast: {
            type: string;
            message: string;
        } | null;
    };
}
