import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useState } from 'react';

import type { VolunteerAssignmentFormData } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/types';
import { getVolunteerAssignmentFormData } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/utils/getVolunteerAssignmentFormData';
import type {
    SelectOption,
    VolunteerAssignmentItem,
} from '@/features/admin/volunteer-assignments/types';

interface UseVolunteerAssignmentFormOptions {
    item?: VolunteerAssignmentItem;
    teamOptions: SelectOption[];
    eventOptions: SelectOption[];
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

function useAsyncSelectSearch(
    selectOptionsUrl: string,
    type: 'teams' | 'events' | 'buddhists',
    search: string,
    onMerge: (incoming: SelectOption[]) => void,
    extraParams?: Record<string, string>,
) {
    useEffect(() => {
        if (!search.trim()) {
            return;
        }
        const controller = new AbortController();
        const timer = window.setTimeout(async () => {
            try {
                const params = new URLSearchParams({
                    type,
                    search,
                    ...extraParams,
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
                onMerge(json.data ?? []);
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error(`Failed to search ${type}:`, error);
                }
            }
        }, 250);

        return () => {
            controller.abort();
            window.clearTimeout(timer);
        };
    }, [selectOptionsUrl, type, search, onMerge, extraParams]);
}

export function useVolunteerAssignmentForm({
    item,
    teamOptions,
    eventOptions,
    buddhistOptions,
    selectOptionsUrl,
    actionUrl,
    method = 'post',
}: UseVolunteerAssignmentFormOptions) {
    const [dynamicTeams, setDynamicTeams] =
        useState<SelectOption[]>(teamOptions);
    const [dynamicEvents, setDynamicEvents] =
        useState<SelectOption[]>(eventOptions);
    const [dynamicBuddhists, setDynamicBuddhists] =
        useState<SelectOption[]>(buddhistOptions);
    const [teamSearch, setTeamSearch] = useState('');
    const [eventSearch, setEventSearch] = useState('');
    const [buddhistSearch, setBuddhistSearch] = useState('');

    const { data, setData, post, put, processing, errors } =
        useForm<VolunteerAssignmentFormData>(
            getVolunteerAssignmentFormData(item),
        );

    useAsyncSelectSearch(selectOptionsUrl, 'teams', teamSearch, (incoming) =>
        setDynamicTeams((prev) => mergeOptions(prev, incoming)),
    );
    useAsyncSelectSearch(selectOptionsUrl, 'events', eventSearch, (incoming) =>
        setDynamicEvents((prev) => mergeOptions(prev, incoming)),
    );
    useAsyncSelectSearch(
        selectOptionsUrl,
        'buddhists',
        buddhistSearch,
        (incoming) =>
            setDynamicBuddhists((prev) => mergeOptions(prev, incoming)),
        data.team_id ? { team_id: data.team_id } : undefined,
    );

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
        dynamicEvents,
        dynamicBuddhists,
        setTeamSearch,
        setEventSearch,
        setBuddhistSearch,
        handleSubmit,
    };
}
