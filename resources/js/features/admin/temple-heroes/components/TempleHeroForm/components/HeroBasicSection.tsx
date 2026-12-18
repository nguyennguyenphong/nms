import type { TempleHeroFormValues } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import type { SelectOption } from '@/features/admin/temple-heroes/types';
import {
    AppGrid,
    SectionCard,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';

interface HeroBasicSectionProps {
    data: TempleHeroFormValues;
    errors: Partial<Record<keyof TempleHeroFormValues, string>>;
    menuOptions: SelectOption[];
    heroModeOptions: SelectOption[];
    onChange: <K extends keyof TempleHeroFormValues>(
        key: K,
        value: TempleHeroFormValues[K],
    ) => void;
}

export default function HeroBasicSection({
    data,
    errors,
    menuOptions,
    heroModeOptions,
    onChange,
}: HeroBasicSectionProps) {
    return (
        <SectionCard title="Cấu hình chung">
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label="Tiêu đề Hero"
                        value={data.title}
                        error={errors.title}
                        onChange={(e) => onChange('title', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label="Mã định danh (Slug)"
                        value={data.slug}
                        error={errors.slug}
                        onChange={(e) => onChange('slug', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label="Chế độ hiển thị (Hero Mode)"
                        placeholder="Chọn chế độ hiển thị"
                        data={heroModeOptions}
                        value={data.hero_mode}
                        error={errors.hero_mode}
                        onChange={(value) => onChange('hero_mode', value ?? 'image_text')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        searchable
                        clearable
                        label="Menu / Trang áp dụng (để trống = toàn trang)"
                        placeholder="Chọn menu"
                        data={menuOptions}
                        value={data.menu_id || null}
                        error={errors.menu_id}
                        onChange={(value) => onChange('menu_id', value ?? '')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <TextareaField
                        autosize
                        minRows={2}
                        label="Mô tả / Phụ đề"
                        value={data.description}
                        error={errors.description}
                        onChange={(e) => onChange('description', e.currentTarget.value)}
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
