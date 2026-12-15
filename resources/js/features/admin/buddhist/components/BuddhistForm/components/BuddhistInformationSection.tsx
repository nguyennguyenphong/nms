import { Grid } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

import type {
    BuddhistFormChange,
    BuddhistFormData,
} from '@/features/admin/buddhist/components/BuddhistForm/types';
import type { SelectOption } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import DateField from '@/shared/ui/forms/DateField';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface BuddhistInformationSectionProps {
    value: BuddhistFormData;
    errors: Partial<Record<keyof BuddhistFormData, string>>;
    users: SelectOption[];
    genders: SelectOption[];
    buddhistId?: number;
    searchUsersUrl?: string;
    onChange: BuddhistFormChange;
}

export default function BuddhistInformationSection({
    value,
    errors,
    users,
    genders,
    buddhistId,
    searchUsersUrl,
    onChange,
}: BuddhistInformationSectionProps) {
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
                if (value.user_id) {
                    url.searchParams.set('selectedUserId', value.user_id);
                }
                if (buddhistId) {
                    url.searchParams.set('excludeBuddhistId', String(buddhistId));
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
    }, [userSearch, searchUsersUrl, buddhistId, users, value.user_id]);

    return (
        <SectionCard
            title={t('cards.buddhistInformation')}
            description={t('cards.buddhistInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        autoFocus
                        required
                        label={t('buddhist.fullName')}
                        placeholder={t('buddhist.fullNamePlaceholder')}
                        maxLength={255}
                        value={value.full_name}
                        error={errors.full_name}
                        onChange={(event) => onChange('full_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('buddhist.dharmaName')}
                        placeholder={t('buddhist.dharmaNamePlaceholder')}
                        maxLength={100}
                        value={value.dharma_name}
                        error={errors.dharma_name}
                        onChange={(event) => onChange('dharma_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        required
                        label={t('buddhist.userId')}
                        placeholder={t('buddhist.userIdPlaceholder')}
                        data={userOptions}
                        value={value.user_id || null}
                        error={errors.user_id}
                        searchable
                        clearable
                        loading={loadingUsers}
                        searchValue={userSearch}
                        onSearchChange={setUserSearch}
                        onChange={(nextValue) => onChange('user_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 3 }}>
                    <SelectField
                        label={t('buddhist.gender')}
                        placeholder={t('buddhist.genderPlaceholder')}
                        data={genders}
                        value={value.gender || null}
                        error={errors.gender}
                        clearable
                        onChange={(nextValue) => onChange('gender', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 3 }}>
                    <DateField
                        mode="date"
                        clearable
                        label={t('buddhist.dateOfBirth')}
                        placeholder={t('buddhist.dateOfBirthPlaceholder')}
                        value={value.date_of_birth || null}
                        error={errors.date_of_birth}
                        datePickerProps={{
                            maxDate: new Date(),
                        }}
                        onChange={(nextValue) => onChange('date_of_birth', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <SwitchField
                        label={t('buddhist.memberStatus')}
                        description={t('buddhist.memberStatusDescription')}
                        checked={value.member_status}
                        error={errors.member_status}
                        onChange={(event) =>
                            onChange('member_status', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
