import type { TempleHeroSlideItem } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppActionIcon,
    AppButton,
    AppGrid,
    AppGroup,
    AppPaper,
    AppStack,
    SectionCard,
    TextField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';

interface HeroItemsSectionProps {
    items: TempleHeroSlideItem[];
    onAdd: () => void;
    onUpdate: (
        index: number,
        key: keyof TempleHeroSlideItem,
        value: string,
    ) => void;
    onRemove: (index: number) => void;
}

export default function HeroItemsSection({
    items,
    onAdd,
    onUpdate,
    onRemove,
}: HeroItemsSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeHeroItemsTitle')}
            description={t('cards.templeHeroItemsDescription')}
        >
            <AppStack gap="sm">
                {items.map((slide, index) => (
                    <AppPaper key={index} p="sm">
                        <AppGroup justify="space-between" mb="xs">
                            <AppText size="sm" fw={600}>
                                {t('templeHeroes.itemLabel', {
                                    index: String(index + 1),
                                })}
                            </AppText>
                            <AppActionIcon
                                color="red"
                                variant="subtle"
                                onClick={() => onRemove(index)}
                                aria-label={t('templeHeroes.removeItem')}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppGroup>
                        <AppGrid>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label={t('templeHeroes.itemTitle')}
                                    placeholder={t('templeHeroes.itemTitlePlaceholder')}
                                    value={slide.title}
                                    onChange={(e) =>
                                        onUpdate(
                                            index,
                                            'title',
                                            e.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label={t('templeHeroes.itemSubtitle')}
                                    placeholder={t('templeHeroes.itemSubtitlePlaceholder')}
                                    value={slide.subtitle}
                                    onChange={(e) =>
                                        onUpdate(
                                            index,
                                            'subtitle',
                                            e.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label={t('templeHeroes.itemImage')}
                                    placeholder={t('templeHeroes.itemImagePlaceholder')}
                                    value={slide.image}
                                    onChange={(e) =>
                                        onUpdate(
                                            index,
                                            'image',
                                            e.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label={t('templeHeroes.itemLink')}
                                    placeholder={t('templeHeroes.itemLinkPlaceholder')}
                                    value={slide.link}
                                    onChange={(e) =>
                                        onUpdate(
                                            index,
                                            'link',
                                            e.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>
                        </AppGrid>
                    </AppPaper>
                ))}

                <AppGroup>
                    <AppButton
                        type="button"
                        variant="light"
                        leftSection={<Icon name="plus" size={16} />}
                        onClick={onAdd}
                    >
                        {t('templeHeroes.addItem')}
                    </AppButton>
                </AppGroup>
            </AppStack>
        </SectionCard>
    );
}
