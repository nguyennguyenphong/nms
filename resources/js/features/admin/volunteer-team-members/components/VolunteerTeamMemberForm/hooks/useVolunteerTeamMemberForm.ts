import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useState } from 'react';

import type { VolunteerTeamMemberFormData } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/types';
import { getVolunteerTeamMemberFormData } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/utils/getVolunteerTeamMemberFormData';
import type {
    SelectOption,
    VolunteerTeamMemberItem,
} from '@/features/admin/volunteer-team-members/types';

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

    const { data, setData, post, put, processing, errors } =
        useForm<VolunteerTeamMemberFormData>(
            getVolunteerTeamMemberFormData(item),
        );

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
    }, [selectOptionsUrl, teamSearch, data]);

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
    }, [selectOptionsUrl, buddhistSearch, data]);

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (method === 'put') {
            put(actionUrl, { preserveScroll: true });
            return;
        }
        post(actionUrl, { preserveScroll: true });
    };

    return {
        data,
        setData,
        processing,
        errors,
        dynamicTeams,
        dynamicBuddhists,
        setTeamSearch,
        setBuddhistSearch,
        handleSubmit,
    };
}
