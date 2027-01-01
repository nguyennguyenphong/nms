import { useCallback, useEffect, useMemo, useState } from 'react';

import type { VolunteerAssignmentFormData } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/types';
import { getVolunteerAssignmentFormData } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/utils/getVolunteerAssignmentFormData';
import { volunteerAssignmentSchema } from '@/features/admin/volunteer-assignments/schemas/volunteerAssignmentSchema';
import type {
    SelectOption,
    VolunteerAssignmentItem,
} from '@/features/admin/volunteer-assignments/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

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

    const form = useValidatedInertiaForm<VolunteerAssignmentFormData>({
        initialValues: getVolunteerAssignmentFormData(item),
        schema: volunteerAssignmentSchema,
    });

    const mergeTeams = useCallback(
        (incoming: SelectOption[]) =>
            setDynamicTeams((prev) => mergeOptions(prev, incoming)),
        [],
    );
    const mergeEvents = useCallback(
        (incoming: SelectOption[]) =>
            setDynamicEvents((prev) => mergeOptions(prev, incoming)),
        [],
    );
    const mergeBuddhists = useCallback(
        (incoming: SelectOption[]) =>
            setDynamicBuddhists((prev) => mergeOptions(prev, incoming)),
        [],
    );

    const buddhistExtraParams = useMemo(
        () => (form.data.team_id ? { team_id: form.data.team_id } : undefined),
        [form.data.team_id],
    );

    useAsyncSelectSearch(selectOptionsUrl, 'teams', teamSearch, mergeTeams);
    useAsyncSelectSearch(selectOptionsUrl, 'events', eventSearch, mergeEvents);
    useAsyncSelectSearch(
        selectOptionsUrl,
        'buddhists',
        buddhistSearch,
        mergeBuddhists,
        buddhistExtraParams,
    );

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
        dynamicEvents,
        dynamicBuddhists,
        setTeamSearch,
        setEventSearch,
        setBuddhistSearch,
        handleSubmit,
    };
}
