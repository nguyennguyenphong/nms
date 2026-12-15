import { Grid } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

import type {
    MonasticFormChange,
    MonasticFormData,
} from '@/features/admin/monastic/components/MonasticForm/types';
import type { SelectOption } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import SelectField from '@/shared/ui/forms/SelectField';

interface MonasticInformationSectionProps {
    value: MonasticFormData;
    errors: Partial<Record<keyof MonasticFormData, string>>;
    users: SelectOption[];
    genders: SelectOption[];
    monasticId?: number;
    searchUsersUrl?: string;
    onChange: MonasticFormChange;
}

export default function MonasticInformationSection({
    value,
    errors,
    users,
    genders,
    monasticId,
    searchUsersUrl,
    onChange,
}: MonasticInformationSectionProps) {
    const { t } = useTranslation();
    const [remoteUsers, setRemoteUsers] = useState<SelectOption[] | null>(null);
    const [userSearch, setUserSearch] = useState('');
    const [loadingUsers, setLoadingUsers] = useState(false);
    const abortRef = useRef<AbortController | null>(null);
    const hasSearchedRef = useRef(false);

    const userOptions = remoteUsers ?? users;

    useEffect(() => {
        if (!searchUsersUrl) {
            return;
        }

        const trimmed = userSearch.trim();
        if (trimmed === '' && !hasSearchedRef.current) {
            return;
        }

        hasSearchedRef.current = true;

        const timer = window.setTimeout(async () => {
            abortRef.current?.abort();
            const controller = new AbortController();
            abortRef.current = controller;
            setLoadingUsers(true);

            try {
                const url = new URL(searchUsersUrl, window.location.origin);
                if (trimmed !== '') {
                    url.searchParams.set('search', trimmed);
                }
                if (monasticId) {
                    url.searchParams.set('excludeMonasticId', String(monasticId));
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

                setRemoteUsers((prev) => {
                    const source = prev ?? users;
                    const selected = value.user_id
                        ? source.find((option) => option.value === value.user_id)
                        : undefined;

                    if (selected && !fetched.some((option) => option.value === selected.value)) {
                        return [selected, ...fetched];
                    }

                    return fetched;
                });
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to search users:', error);
                }
            } finally {
                if (abortRef.current === controller) {
                    setLoadingUsers(false);
                }
            }
        }, 300);

        return () => {
            window.clearTimeout(timer);
        };
    }, [userSearch, searchUsersUrl, monasticId, value.user_id, users]);

    return (
        <SectionCard
            title={t('cards.monasticInformation')}
            description={t('cards.monasticInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        autoFocus
                        required
                        label={t('monastic.dharmaName')}
                        placeholder={t('monastic.dharmaNamePlaceholder')}
                        maxLength={100}
                        value={value.dharma_name}
                        error={errors.dharma_name}
                        onChange={(event) => onChange('dharma_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.fullName')}
                        placeholder={t('monastic.fullNamePlaceholder')}
                        maxLength={255}
                        value={value.full_name}
                        error={errors.full_name}
                        onChange={(event) => onChange('full_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.hanNomName')}
                        placeholder={t('monastic.hanNomNamePlaceholder')}
                        maxLength={150}
                        value={value.han_nom_name}
                        error={errors.han_nom_name}
                        onChange={(event) => onChange('han_nom_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('monastic.gender')}
                        placeholder={t('monastic.genderPlaceholder')}
                        data={genders}
                        value={value.gender || null}
                        error={errors.gender}
                        onChange={(nextValue) => onChange('gender', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <AppCombobox
                        required
                        label={t('monastic.userAccount')}
                        placeholder={t('monastic.userAccountPlaceholder')}
                        data={userOptions}
                        value={value.user_id || null}
                        error={errors.user_id}
                        onChange={(nextValue) => onChange('user_id', nextValue ?? '')}
                        searchable
                        searchValue={userSearch}
                        onSearchChange={setUserSearch}
                        filterOptions={!searchUsersUrl}
                        loading={loadingUsers}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.rankTitle')}
                        placeholder={t('monastic.rankTitlePlaceholder')}
                        maxLength={150}
                        value={value.rank_title}
                        error={errors.rank_title}
                        onChange={(event) => onChange('rank_title', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.roleAtTemple')}
                        placeholder={t('monastic.roleAtTemplePlaceholder')}
                        maxLength={150}
                        value={value.role_at_temple}
                        error={errors.role_at_temple}
                        onChange={(event) =>
                            onChange('role_at_temple', event.currentTarget.value)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
