import { router } from '@inertiajs/react';

import HeroBasicSection from '@/features/admin/temple-heroes/components/TempleHeroForm/components/HeroBasicSection';
import HeroItemsSection from '@/features/admin/temple-heroes/components/TempleHeroForm/components/HeroItemsSection';
import HeroStyleSection from '@/features/admin/temple-heroes/components/TempleHeroForm/components/HeroStyleSection';
import { useTempleHeroForm } from '@/features/admin/temple-heroes/components/TempleHeroForm/hooks/useTempleHeroForm';
import type { TempleHeroFormProps } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import { AppButton, AppGroup, AppStack } from '@/shared/ui';

export default function TempleHeroForm({
    item,
    menuOptions,
    heroModeOptions,
    sourceTypeOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleHeroFormProps) {
    const {
        data,
        setData,
        processing,
        errors,
        handleAddSlide,
        handleUpdateSlide,
        handleRemoveSlide,
        handleSubmit,
    } = useTempleHeroForm({ item, actionUrl, method });

    const isMarquee = data.hero_mode.startsWith('marquee_');
    const isCarousel = data.hero_mode === 'carousel';

    return (
        <form onSubmit={handleSubmit}>
            <AppStack>
                <HeroBasicSection
                    data={data}
                    errors={errors}
                    menuOptions={menuOptions}
                    heroModeOptions={heroModeOptions}
                    onChange={setData}
                />

                <HeroStyleSection
                    data={data}
                    errors={errors}
                    sourceTypeOptions={sourceTypeOptions}
                    isMarquee={isMarquee}
                    isCarousel={isCarousel}
                    onChange={setData}
                />

                {(isMarquee || isCarousel) && (
                    <HeroItemsSection
                        items={data.items}
                        onAdd={handleAddSlide}
                        onUpdate={handleUpdateSlide}
                        onRemove={handleRemoveSlide}
                    />
                )}

                <AppGroup justify="space-between">
                    <AppGroup>
                        <AppButton type="submit" loading={processing}>
                            {item ? 'Cập nhật' : 'Tạo mới'}
                        </AppButton>
                        <AppButton
                            variant="default"
                            onClick={() => router.visit(cancelUrl)}
                        >
                            Quay lại
                        </AppButton>
                    </AppGroup>

                    {deleteConfirmationUrl && (
                        <AppButton
                            color="red"
                            variant="light"
                            onClick={() => router.visit(deleteConfirmationUrl)}
                        >
                            Xóa bản ghi
                        </AppButton>
                    )}
                </AppGroup>
            </AppStack>
        </form>
    );
}
