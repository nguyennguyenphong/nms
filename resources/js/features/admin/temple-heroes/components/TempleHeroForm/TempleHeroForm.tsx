import {
    HeroBasicSection,
    HeroItemsSection,
    HeroStyleSection,
} from '@/features/admin/temple-heroes/components/TempleHeroForm/components';
import { useTempleHeroForm } from '@/features/admin/temple-heroes/components/TempleHeroForm/hooks';
import type { TempleHeroFormProps } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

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
    const { t } = useTranslation();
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

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl
                            ? {
                                  show: true,
                                  href: deleteConfirmationUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
