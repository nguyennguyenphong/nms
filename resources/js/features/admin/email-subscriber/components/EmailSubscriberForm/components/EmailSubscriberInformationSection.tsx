import { Grid } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

import type {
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
    const hasSearchedRef = useRef(false);

    useEffect(() => {
        if (!searchUrl) {
            return;
        }

        const trimmed = searchText.trim();
        if (trimmed === '' && !hasSearchedRef.current) {
            return;
        }

        hasSearchedRef.current = true;

        const timer = window.setTimeout(async () => {
            abortRef.current?.abort();
            const controller = new AbortController();
            abortRef.current = controller;
            setLoading(true);

            try {
                const url = new URL(searchUrl, window.location.origin);
                if (trimmed !== '') {
                    url.searchParams.set('search', trimmed);
                }
                if (selectedValue) {
                    url.searchParams.set(selectedParamKey, selectedValue);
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

                setRemoteOptions((prev) => {
                    const source = prev ?? initialOptions;
                    const selected = selectedValue
                        ? source.find((option) => option.value === selectedValue)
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
    }, [searchText, searchUrl, selectedValue, selectedParamKey, initialOptions]);

    return {
        options: remoteOptions ?? initialOptions,
        searchText,
        setSearchText,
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
}

export default function EmailSubscriberInformationSection({
    value,
    errors,
    users,
    buddhists,
    searchUsersUrl,
    searchBuddhistsUrl,
    onChange,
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

    return (
        <SectionCard
            title={t('cards.emailSubscriberInformation')}
            description={t('cards.emailSubscriberInformationDescription')}
        >
            <Grid>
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

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        label={t('emailSubscriber.buddhistId')}
                        placeholder={t('emailSubscriber.buddhistIdPlaceholder')}
                        data={buddhistSearchState.options}
                        value={value.buddhist_id || null}
                        error={errors.buddhist_id}
                        searchable
                        clearable
                        loading={buddhistSearchState.loading}
                        searchValue={buddhistSearchState.searchText}
                        onSearchChange={buddhistSearchState.setSearchText}
                        onChange={(nextValue) => onChange('buddhist_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        label={t('emailSubscriber.userId')}
                        placeholder={t('emailSubscriber.userIdPlaceholder')}
                        data={userSearchState.options}
                        value={value.user_id || null}
                        error={errors.user_id}
                        searchable
                        clearable
                        loading={userSearchState.loading}
                        searchValue={userSearchState.searchText}
                        onSearchChange={userSearchState.setSearchText}
                        onChange={(nextValue) => onChange('user_id', nextValue ?? '')}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
