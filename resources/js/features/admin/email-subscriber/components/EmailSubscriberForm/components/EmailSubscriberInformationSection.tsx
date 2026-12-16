import { Grid } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

import type {
    EmailSubscriberFormBatchChange,
    EmailSubscriberFormChange,
    EmailSubscriberFormData,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/types';
import type { SelectOption } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

function useRemoteSearchOptions(
    initialOptions: SelectOption[],
    searchUrl: string | undefined,
    selectedValue: string,
    selectedParamKey: string,
) {
    const [remoteOptions, setRemoteOptions] = useState<SelectOption[] | null>(null);
    const [searchText, setSearchText] = useState('');
    const [loading, setLoading] = useState(false);
    const abortRef = useRef<AbortController | null>(null);
    const cacheRef = useRef<Map<string, SelectOption[]>>(new Map());
    const selectedValueRef = useRef(selectedValue);
    const initialOptionsRef = useRef(initialOptions);

    useEffect(() => {
        selectedValueRef.current = selectedValue;
    }, [selectedValue]);

    useEffect(() => {
        initialOptionsRef.current = initialOptions;
        cacheRef.current.set('', initialOptions);
    }, [initialOptions]);

    const handleSearchChange = (nextSearch: string) => {
        setSearchText(nextSearch);
        const trimmed = nextSearch.trim();
        if (trimmed === '') {
            abortRef.current?.abort();
            setLoading(false);
            setRemoteOptions(null);
            return;
        }

        const cached = cacheRef.current.get(trimmed.toLocaleLowerCase());
        if (cached) {
            abortRef.current?.abort();
            setLoading(false);
            setRemoteOptions(cached);
        }
    };

    useEffect(() => {
        if (!searchUrl) {
            return;
        }

        const trimmed = searchText.trim();
        const cacheKey = trimmed.toLocaleLowerCase();

        if (trimmed === '' || cacheRef.current.has(cacheKey)) {
            return;
        }

        const timer = window.setTimeout(async () => {
            abortRef.current?.abort();
            const controller = new AbortController();
            abortRef.current = controller;
            setLoading(true);

            try {
                const url = new URL(searchUrl, window.location.origin);
                url.searchParams.set('search', trimmed);
                if (selectedValueRef.current) {
                    url.searchParams.set(selectedParamKey, selectedValueRef.current);
                }

                const response = await fetch(url.toString(), {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    return;
                }

                const payload = (await response.json()) as { data?: SelectOption[] };
                const fetched = payload.data ?? [];
                cacheRef.current.set(cacheKey, fetched);

                setRemoteOptions((prev) => {
                    const currentSelected = selectedValueRef.current;
                    const source = prev ?? initialOptionsRef.current;
                    const selected = currentSelected
                        ? source.find((option) => option.value === currentSelected)
                        : undefined;

                    if (selected && !fetched.some((option) => option.value === selected.value)) {
                        return [selected, ...fetched];
                    }

                    return fetched;
                });
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to search options:', error);
                }
            } finally {
                if (abortRef.current === controller) {
                    setLoading(false);
                }
            }
        }, 300);

        return () => {
            window.clearTimeout(timer);
        };
    }, [searchText, searchUrl, selectedParamKey]);

    return {
        options: remoteOptions ?? initialOptions,
        searchText,
        setSearchText: handleSearchChange,
        loading,
    };
}

interface EmailSubscriberInformationSectionProps {
    value: EmailSubscriberFormData;
    errors: Partial<Record<keyof EmailSubscriberFormData, string>>;
    users: SelectOption[];
    buddhists: SelectOption[];
    searchUsersUrl?: string;
    searchBuddhistsUrl?: string;
    onChange: EmailSubscriberFormChange;
    onBatchChange?: EmailSubscriberFormBatchChange;
}

export default function EmailSubscriberInformationSection({
    value,
    errors,
    users,
    buddhists,
    searchUsersUrl,
    searchBuddhistsUrl,
    onChange,
    onBatchChange,
}: EmailSubscriberInformationSectionProps) {
    const { t } = useTranslation();

    const userSearchState = useRemoteSearchOptions(
        users,
        searchUsersUrl,
        value.user_id,
        'selectedUserId',
    );
    const buddhistSearchState = useRemoteSearchOptions(
        buddhists,
        searchBuddhistsUrl,
        value.buddhist_id,
        'selectedBuddhistId',
    );

    const selectedUserWithBuddhist = value.user_id
        ? userSearchState.options.find(
              (option) => option.value === value.user_id && option.buddhist_id,
          )
        : undefined;

    const buddhistOptions =
        selectedUserWithBuddhist?.buddhist_id &&
        selectedUserWithBuddhist.buddhist_label &&
        !buddhistSearchState.options.some(
            (option) => option.value === selectedUserWithBuddhist.buddhist_id,
        )
            ? [
                  {
                      value: selectedUserWithBuddhist.buddhist_id,
                      label: selectedUserWithBuddhist.buddhist_label,
                  },
                  ...buddhistSearchState.options,
              ]
            : buddhistSearchState.options;

    const applyPatch = (patch: Partial<EmailSubscriberFormData>) => {
        if (onBatchChange) {
            onBatchChange(patch);
            return;
        }

        (
            Object.entries(patch) as [
                keyof EmailSubscriberFormData,
                EmailSubscriberFormData[keyof EmailSubscriberFormData],
            ][]
        ).forEach(([field, fieldValue]) => {
            onChange(field, fieldValue);
        });
    };

    const handleUserChange = (nextValue: string | null) => {
        const nextUserId = nextValue ?? '';

        if (!nextUserId) {
            applyPatch({
                user_id: '',
                buddhist_id: '',
                email: '',
                phone: '',
                name: '',
            });
            return;
        }

        const matchedUser = userSearchState.options.find(
            (option) => option.value === nextUserId,
        );

        if (!matchedUser) {
            applyPatch({ user_id: nextUserId });
            return;
        }

        applyPatch({
            user_id: nextUserId,
            buddhist_id: matchedUser.buddhist_id ?? '',
            email: matchedUser.email ?? '',
            phone: matchedUser.phone ?? '',
            name: matchedUser.name ?? '',
        });
    };

    return (
        <SectionCard
            title={t('cards.emailSubscriberInformation')}
            description={t('cards.emailSubscriberInformationDescription')}
        >
            <Grid>
                <Grid.Col span={12}>
                    <AppCombobox
                        label={t('emailSubscriber.userId')}
                        placeholder={t('emailSubscriber.userIdPlaceholder')}
                        data={userSearchState.options}
                        value={value.user_id || null}
                        error={errors.user_id}
                        searchable
                        clearable
                        filterOptions={false}
                        loading={userSearchState.loading}
                        searchValue={userSearchState.searchText}
                        onSearchChange={userSearchState.setSearchText}
                        onChange={handleUserChange}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <AppCombobox
                        label={t('emailSubscriber.buddhistId')}
                        placeholder={t('emailSubscriber.buddhistIdPlaceholder')}
                        data={buddhistOptions}
                        value={value.buddhist_id || null}
                        error={errors.buddhist_id}
                        searchable
                        clearable
                        filterOptions={false}
                        loading={buddhistSearchState.loading}
                        searchValue={buddhistSearchState.searchText}
                        onSearchChange={buddhistSearchState.setSearchText}
                        onChange={(nextValue) => onChange('buddhist_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        autoFocus
                        required
                        type="email"
                        label={t('emailSubscriber.email')}
                        placeholder={t('emailSubscriber.emailPlaceholder')}
                        maxLength={255}
                        value={value.email}
                        error={errors.email}
                        onChange={(event) => onChange('email', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label={t('emailSubscriber.name')}
                        placeholder={t('emailSubscriber.namePlaceholder')}
                        maxLength={255}
                        value={value.name}
                        error={errors.name}
                        onChange={(event) => onChange('name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label={t('emailSubscriber.phone')}
                        placeholder={t('emailSubscriber.phonePlaceholder')}
                        maxLength={20}
                        value={value.phone}
                        error={errors.phone}
                        onChange={(event) => onChange('phone', event.currentTarget.value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
