import { useEffect, useState } from 'react';

import type { VolunteerTeamMemberFormData } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/types';
import { getVolunteerTeamMemberFormData } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/utils/getVolunteerTeamMemberFormData';
import { volunteerTeamMemberSchema } from '@/features/admin/volunteer-team-members/schemas/volunteerTeamMemberSchema';
import type {
    SelectOption,
    VolunteerTeamMemberItem,
} from '@/features/admin/volunteer-team-members/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseVolunteerTeamMemberFormOptions {
    item?: VolunteerTeamMemberItem;
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    selectOptionsUrl: string;
    actionUrl: string;
    method?: 'post' | 'put';
}

function mergeOptions(
    current: SelectOption[],
    incoming: SelectOption[],
): SelectOption[] {
    const map = new Map<string, SelectOption>();
    for (const row of current) map.set(row.value, row);
    for (const row of incoming) map.set(row.value, row);

    return Array.from(map.values());
}

export function useVolunteerTeamMemberForm({
    item,
    teamOptions,
    buddhistOptions,
    selectOptionsUrl,
    actionUrl,
    method = 'post',
}: UseVolunteerTeamMemberFormOptions) {
    const [dynamicTeams, setDynamicTeams] =
        useState<SelectOption[]>(teamOptions);
    const [dynamicBuddhists, setDynamicBuddhists] =
        useState<SelectOption[]>(buddhistOptions);
    const [teamSearch, setTeamSearch] = useState('');
    const [buddhistSearch, setBuddhistSearch] = useState('');

    const form = useValidatedInertiaForm<VolunteerTeamMemberFormData>({
        initialValues: getVolunteerTeamMemberFormData(item),
        schema: volunteerTeamMemberSchema,
    });

    useEffect(() => {
        if (!teamSearch.trim()) {
            return;
        }
        const controller = new AbortController();
        const timer = window.setTimeout(async () => {
            try {
                const params = new URLSearchParams({
                    type: 'teams',
                    search: teamSearch,
                });
                const res = await fetch(
                    `${selectOptionsUrl}?${params.toString()}`,
                    {
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    },
                );
                if (!res.ok) return;
                const json = (await res.json()) as { data?: SelectOption[] };
                setDynamicTeams((prev) => mergeOptions(prev, json.data ?? []));
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to search teams:', error);
                }
            }
        }, 250);

        return () => {
            controller.abort();
            window.clearTimeout(timer);
        };
    }, [selectOptionsUrl, teamSearch]);

    useEffect(() => {
        if (!buddhistSearch.trim()) {
            return;
        }
        const controller = new AbortController();
        const timer = window.setTimeout(async () => {
            try {
                const params = new URLSearchParams({
                    type: 'buddhists',
                    search: buddhistSearch,
                });
                const res = await fetch(
                    `${selectOptionsUrl}?${params.toString()}`,
                    {
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    },
                );
                if (!res.ok) return;
                const json = (await res.json()) as { data?: SelectOption[] };
                setDynamicBuddhists((prev) =>
                    mergeOptions(prev, json.data ?? []),
                );
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to search buddhists:', error);
                }
            }
        }, 250);

        return () => {
            controller.abort();
            window.clearTimeout(timer);
        };
    }, [selectOptionsUrl, buddhistSearch]);

    const handleSubmit = form.submitWithValidation({
        actionUrl,
        method,
    });

    return {
        data: form.data,
        setData: form.setData,
        processing: form.processing,
        errors: form.errors,
        dynamicTeams,
        dynamicBuddhists,
        setTeamSearch,
        setBuddhistSearch,
        handleSubmit,
    };
}
