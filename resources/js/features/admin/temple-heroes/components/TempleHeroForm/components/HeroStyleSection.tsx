import type { TempleHeroFormValues } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import type { SelectOption } from '@/features/admin/temple-heroes/types';
import {
    AppGrid,
    NumberField,
    SectionCard,
    SelectField,
    SwitchField,
    TextField,
} from '@/shared/ui';

interface HeroStyleSectionProps {
    data: TempleHeroFormValues;
    errors: Partial<Record<keyof TempleHeroFormValues, string>>;
    sourceTypeOptions: SelectOption[];
    isMarquee: boolean;
    isCarousel: boolean;
    onChange: <K extends keyof TempleHeroFormValues>(
        key: K,
        value: TempleHeroFormValues[K],
    ) => void;
}

export default function HeroStyleSection({
    data,
    errors,
    sourceTypeOptions,
    isMarquee,
    isCarousel,
    onChange,
}: HeroStyleSectionProps) {
    return (
        <SectionCard title="Giao diện & Hiệu ứng">
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label="Ảnh nền mặc định (URL)"
                        value={data.background_image}
                        error={errors.background_image}
                        onChange={(e) => onChange('background_image', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 3 }}>
                    <TextField
                        label="Màu nền (Hex/CSS)"
                        value={data.background_color}
                        error={errors.background_color}
                        onChange={(e) => onChange('background_color', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 3 }}>
                    <TextField
                        label="Màu chữ (Hex/CSS)"
                        value={data.text_color}
                        error={errors.text_color}
                        onChange={(e) => onChange('text_color', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label="Nút hành động (CTA Text)"
                        value={data.cta_text}
                        error={errors.cta_text}
                        onChange={(e) => onChange('cta_text', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label="Liên kết nút (CTA Link)"
                        value={data.cta_link}
                        error={errors.cta_link}
                        onChange={(e) => onChange('cta_link', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <NumberField
                        label="Độ mờ lớp phủ nền (%)"
                        min={0}
                        max={95}
                        value={data.overlay_opacity}
                        error={errors.overlay_opacity}
                        onChange={(v) => onChange('overlay_opacity', Number(v || 0))}
                    />
                </AppGrid.Col>
                {isMarquee && (
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <NumberField
                            label="Tốc độ Marquee (giây/vòng)"
                            min={5}
                            max={120}
                            value={data.marquee_speed}
                            error={errors.marquee_speed}
                            onChange={(v) => onChange('marquee_speed', Number(v || 30))}
                        />
                    </AppGrid.Col>
                )}
                {isCarousel && (
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <NumberField
                            label="Chuyển slide tự động (ms)"
                            min={1500}
                            max={20000}
                            step={500}
                            value={data.autoplay_interval}
                            error={errors.autoplay_interval}
                            onChange={(v) => onChange('autoplay_interval', Number(v || 5000))}
                        />
                    </AppGrid.Col>
                )}
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        label="Nguồn dữ liệu tự động"
                        data={sourceTypeOptions}
                        value={data.source_type}
                        error={errors.source_type}
                        onChange={(v) => onChange('source_type', v ?? 'manual')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <NumberField
                        label="Giới hạn mục tự động"
                        min={1}
                        max={20}
                        value={data.source_limit}
                        error={errors.source_limit}
                        onChange={(v) => onChange('source_limit', Number(v || 5))}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <NumberField
                        label="Thứ tự ưu tiên"
                        min={0}
                        max={9999}
                        value={data.display_order}
                        error={errors.display_order}
                        onChange={(v) => onChange('display_order', Number(v || 0))}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <SwitchField
                        label="Kích hoạt hiển thị trên website"
                        checked={data.is_active}
                        error={errors.is_active}
                        onChange={(e) => onChange('is_active', e.currentTarget.checked)}
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
