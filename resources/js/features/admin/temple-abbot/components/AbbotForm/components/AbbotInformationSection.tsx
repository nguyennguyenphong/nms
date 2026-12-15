import { Grid } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

import type {
    AbbotFormChange,
    AbbotFormData,
} from '@/features/admin/temple-abbot/components/AbbotForm/types';
import type { SelectOption } from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface AbbotInformationSectionProps {
    value: AbbotFormData;
    errors: Partial<Record<keyof AbbotFormData, string>>;
    monastics: SelectOption[];
    searchMonasticsUrl?: string;
    onChange: AbbotFormChange;
}

export default function AbbotInformationSection({
    value,
    errors,
    monastics,
    searchMonasticsUrl,
    onChange,
}: AbbotInformationSectionProps) {
    const { t } = useTranslation();
    const [remoteMonastics, setRemoteMonastics] = useState<SelectOption[] | null>(null);
    const [monasticSearch, setMonasticSearch] = useState('');
    const [loadingMonastics, setLoadingMonastics] = useState(false);
    const abortRef = useRef<AbortController | null>(null);
    const hasSearchedRef = useRef(false);

    const monasticOptions = remoteMonastics ?? monastics;

    useEffect(() => {
        if (!searchMonasticsUrl) {
            return;
        }

        const trimmed = monasticSearch.trim();
        if (trimmed === '' && !hasSearchedRef.current) {
            return;
        }

        hasSearchedRef.current = true;

        const timer = window.setTimeout(async () => {
            abortRef.current?.abort();
            const controller = new AbortController();
            abortRef.current = controller;
            setLoadingMonastics(true);

            try {
                const url = new URL(searchMonasticsUrl, window.location.origin);
                if (trimmed !== '') {
                    url.searchParams.set('search', trimmed);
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

                setRemoteMonastics((prev) => {
                    const source = prev ?? monastics;
                    const selected = value.monastic_id
                        ? source.find((option) => option.value === value.monastic_id)
                        : undefined;

                    if (selected && !fetched.some((option) => option.value === selected.value)) {
                        return [selected, ...fetched];
                    }

                    return fetched;
                });
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to search monastics:', error);
                }
            } finally {
                if (abortRef.current === controller) {
                    setLoadingMonastics(false);
                }
            }
        }, 300);

        return () => {
            window.clearTimeout(timer);
        };
    }, [monasticSearch, searchMonasticsUrl, value.monastic_id, monastics]);

    const handleMonasticChange = (nextValue: string | null) => {
        const nextId = nextValue ?? '';
        onChange('monastic_id', nextId);

        if (!nextId) {
            onChange('dharma_name', '');
            onChange('full_name', '');
            onChange('han_nom_name', '');
            onChange('lineage_sect', '');
            onChange('teacher_name', '');
            onChange('education', '');
            onChange('ordination_year', '');
            onChange('date_of_death', '');
            onChange('note', '');
            onChange('avatar', null);
            onChange('remove_avatar', false);

            return;
        }

        const selected = monasticOptions.find((option) => option.value === nextId);
        const prefill = selected?.prefill;
        if (!prefill) {
            return;
        }

        onChange('dharma_name', prefill.dharma_name || '');
        onChange('full_name', prefill.full_name || '');
        onChange('han_nom_name', prefill.han_nom_name || '');
        onChange('lineage_sect', prefill.lineage_sect || '');
        onChange('teacher_name', prefill.teacher_name || '');
        onChange('education', prefill.education || '');
        onChange(
            'ordination_year',
            prefill.ordination_year ? `${String(prefill.ordination_year).padStart(4, '0')}-01-01` : '',
        );
        onChange(
            'date_of_death',
            prefill.date_of_death ? `${String(prefill.date_of_death).padStart(4, '0')}-01-01` : '',
        );
        onChange('note', prefill.note || '');
        onChange('avatar', prefill.avatar ?? null);
        onChange('remove_avatar', false);
    };

    return (
        <SectionCard
            title={t('cards.templeAbbotInformation')}
            description={t('cards.templeAbbotInformationDescription')}
        >
            <Grid>
                <Grid.Col span={12}>
                    <AppCombobox
                        label={t('templeAbbot.monastic')}
                        placeholder={t('templeAbbot.monasticPlaceholder')}
                        data={monasticOptions}
                        value={value.monastic_id || null}
                        error={errors.monastic_id}
                        onChange={handleMonasticChange}
                        searchable
                        clearable
                        searchValue={monasticSearch}
                        onSearchChange={setMonasticSearch}
                        filterOptions={!searchMonasticsUrl}
                        loading={loadingMonastics}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        autoFocus
                        required
                        label={t('templeAbbot.dharmaName')}
                        placeholder={t('templeAbbot.dharmaNamePlaceholder')}
                        maxLength={255}
                        value={value.dharma_name}
                        error={errors.dharma_name}
                        onChange={(event) => onChange('dharma_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeAbbot.fullName')}
                        placeholder={t('templeAbbot.fullNamePlaceholder')}
                        maxLength={255}
                        value={value.full_name}
                        error={errors.full_name}
                        onChange={(event) => onChange('full_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeAbbot.hanNomName')}
                        placeholder={t('templeAbbot.hanNomNamePlaceholder')}
                        maxLength={150}
                        value={value.han_nom_name}
                        error={errors.han_nom_name}
                        onChange={(event) => onChange('han_nom_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeAbbot.homeTown')}
                        placeholder={t('templeAbbot.homeTownPlaceholder')}
                        maxLength={255}
                        value={value.home_town}
                        error={errors.home_town}
                        onChange={(event) => onChange('home_town', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TextField
                        label={t('templeAbbot.education')}
                        placeholder={t('templeAbbot.educationPlaceholder')}
                        maxLength={255}
                        value={value.education}
                        error={errors.education}
                        onChange={(event) => onChange('education', event.currentTarget.value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
