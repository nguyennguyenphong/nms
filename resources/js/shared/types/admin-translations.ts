// This file is generated from lang/**/admin.php. Do not edit directly.

export interface AdminTranslations {
    common: {
        system: string;
        administrator: string;
        footer: string;
    };
    login: {
        title: string;
        description: string;
        email: string;
        email_placeholder: string;
        password: string;
        password_placeholder: string;
        remember: string;
        forgot_password: string;
        submit: string;
        session_expired: string;
        rate_limited: string;
        validation: {
            email_required: string;
            email_invalid: string;
            password_required: string;
            password_min: string;
        };
        errors: {
            email_not_found: string;
            account_locked: string;
            password_incorrect: string;
            account_inactive: string;
            access_denied: string;
            login_failed: string;
            generic: string;
        };
        toast: {
            success: string;
        };
    };
    forgot_password: {
        eyebrow: string;
        title: string;
        description: string;
        email: string;
        email_placeholder: string;
        back_to_login: string;
        send_otp: string;
    };
    verify_otp: {
        eyebrow: string;
        title: string;
        description: string;
        code: string;
        change_email: string;
        resend: string;
        confirm: string;
    };
    confirm_password: {
        eyebrow: string;
        title: string;
        description: string;
        new_password: string;
        confirm_new_password: string;
        back_to_login: string;
        save: string;
    };
    header: {
        open_navigation: string;
        language: string;
        logout: string;
        logout_success: string;
        settings: string;
        appearance: string;
        security: string;
        search: string;
    };
    navigation: {
        workspace: string;
        overview: string;
        content_management: string;
        news: string;
        events: string;
        retreats: string;
        converting: string;
        settings: string;
        groups: {
            workspace: string;
            dharma_education: string;
            merit_charity: string;
            media_news: string;
            temple_community: string;
            system_management: string;
        };
        items: {
            overview: string;
            events_title: string;
            events_list: string;
            events_create: string;
            event_categories: string;
            retreats_title: string;
            retreats_list: string;
            retreats_create: string;
            retreat_categories: string;
            dharma_voices_title: string;
            dharma_voices_list: string;
            dharma_voices_create: string;
            dharma_voice_categories: string;
            scriptures_title: string;
            scriptures_list: string;
            scriptures_create: string;
            scripture_categories: string;
            donations_title: string;
            donations_list: string;
            donations_create: string;
            donation_funds_title: string;
            donation_funds_list: string;
            donation_funds_create: string;
            charity_activities_title: string;
            charity_activities_list: string;
            charity_activities_create: string;
            news_title: string;
            news_list: string;
            news_create: string;
            news_categories: string;
            media_title: string;
            gallery_categories: string;
            galleries: string;
            gallery_create: string;
            notifications_title: string;
            notifications_list: string;
            notifications_create: string;
            notification_categories: string;
            notification_templates: string;
            temple_information: string;
            monastics: string;
            abbots_title: string;
            abbots_list: string;
            abbots_create: string;
            temple_rules: string;
            buddhists: string;
            email_subscribers: string;
            users_title: string;
            users_list: string;
            users_create: string;
            user_permissions: string;
            logs_title: string;
            activity_logs: string;
            security_logs: string;
            settings_title: string;
            general_settings: string;
            policy_terms: string;
            export_templates: string;
            menu_configuration: string;
        };
    };
    temple_event_categories: {
        admin_area: string;
        title: string;
        description: string;
        create: string;
        search: string;
        search_placeholder: string;
        reset: string;
        column_visibility: string;
        reset_columns: string;
        name: string;
        slug: string;
        display_order: string;
        status: string;
        updated_at: string;
        created_at: string;
        created_name: string;
        updated_name: string;
        actions: string;
        empty_title: string;
        empty_description: string;
        total: string;
        active_count: string;
        hidden_count: string;
        deleted_count: string;
        count_label: string;
        per_page: string;
        create_title: string;
        edit_title: string;
        form_description: string;
        form_section: string;
        name_placeholder: string;
        slug_placeholder: string;
        slug_help: string;
        description_label: string;
        description_placeholder: string;
        active_label: string;
        active_help: string;
        display_order_placeholder: string;
        save: string;
        cancel: string;
        edit: string;
        delete: string;
        delete_title: string;
        delete_description: string;
        delete_warning: string;
        delete_events: string;
        delete_empty: string;
        delete_confirm: string;
        delete_cancel: string;
        status_active: string;
        status_hidden: string;
        back_to_list: string;
    };
    notifications: {
        success: string;
        default: string;
    };
    actions: {
        back: string;
        back_to_list: string;
        save: string;
        create: string;
        edit: string;
        delete: string;
        reference: string;
        scroll_top: string;
        search: string;
        reset: string;
        cancel: string;
        confirm: string;
        scroll_to_top: string;
    };
    table: {
        index: string;
        actions: string;
        per_page: string;
        column_visibility: string;
        reset_columns: string;
        empty_title: string;
        empty_description: string;
        created_at: string;
        updated_at: string;
        created_by: string;
        updated_by: string;
    };
    status: {
        label: string;
        active: string;
        hidden: string;
        inactive: string;
        deleted: string;
    };
    message: {
        success: {
            created: string;
            updated: string;
            deleted: string;
            saved: string;
        };
        error: {
            not_found: string;
            concurrency: string;
            validation_failed: string;
            create_failed: string;
            update_failed: string;
            delete_failed: string;
            load_failed: string;
        };
        warning: {
            delete_confirm: string;
            unsaved_changes: string;
        };
        info: {
            no_changes: string;
            loading: string;
        };
    };
    input: {
        labels: {
            name: string;
            slug: string;
            description: string;
            display_order: string;
            status: string;
            email: string;
            password: string;
            password_confirmation: string;
            otp: string;
        };
        placeholders: {
            name: string;
            slug: string;
            description: string;
            display_order: string;
            email: string;
            password: string;
            otp: string;
        };
        help: {
            slug: string;
            active: string;
        };
        validation: {
            required: string;
            string: string;
            integer: string;
            boolean: string;
            min: string;
            max: string;
            unique: string;
        };
    };
    modal: {
        confirm_delete_title: string;
        confirm_delete_message: string;
        confirm: string;
        cancel: string;
        close: string;
    };
    stats: {
        total: string;
        active: string;
        hidden: string;
        deleted: string;
    };
    page: {
        admin_area: string;
        list: string;
        create: string;
        edit: string;
        delete: string;
        detail: string;
    };
}
