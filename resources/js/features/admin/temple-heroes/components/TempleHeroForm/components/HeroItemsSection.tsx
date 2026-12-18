import type { TempleHeroSlideItem } from '@/features/admin/temple-heroes/types';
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
    return (
        <SectionCard title="Danh sách Slide / Mục Marquee (tùy chọn)">
            <AppStack gap="sm">
                {items.map((slide, index) => (
                    <AppPaper key={index} p="sm">
                        <AppGroup justify="space-between" mb="xs">
                            <AppText size="sm" fw={600}>
                                Mục #{index + 1}
                            </AppText>
                            <AppActionIcon
                                color="red"
                                variant="subtle"
                                onClick={() => onRemove(index)}
                                aria-label="Xóa mục"
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppGroup>
                        <AppGrid>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label="Tiêu đề"
                                    value={slide.title}
                                    onChange={(e) =>
                                        onUpdate(index, 'title', e.currentTarget.value)
                                    }
                                />
                            </AppGrid.Col>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label="Mô tả ngắn"
                                    value={slide.subtitle}
                                    onChange={(e) =>
                                        onUpdate(index, 'subtitle', e.currentTarget.value)
                                    }
                                />
                            </AppGrid.Col>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label="Đường dẫn ảnh"
                                    value={slide.image}
                                    onChange={(e) =>
                                        onUpdate(index, 'image', e.currentTarget.value)
                                    }
                                />
                            </AppGrid.Col>
                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label="Liên kết khi nhấp"
                                    value={slide.link}
                                    onChange={(e) =>
                                        onUpdate(index, 'link', e.currentTarget.value)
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
                        Thêm Slide / Mục Marquee
                    </AppButton>
                </AppGroup>
            </AppStack>
        </SectionCard>
    );
}
