import { router } from '@inertiajs/react';
import { Group, Modal, SimpleGrid, Stack, Text } from '@mantine/core';

import RefugeCardBackSide from '@/features/admin/buddhist/components/BuddhistExportRefugeCardModal/components/RefugeCardBackSide';
import RefugeCardFrontSide from '@/features/admin/buddhist/components/BuddhistExportRefugeCardModal/components/RefugeCardFrontSide';
import type { BuddhistFormData } from '@/features/admin/buddhist/components/BuddhistForm/types';
import type {
    BuddhistPdfAssets,
    BuddhistTempleInfo,
} from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

interface BuddhistExportRefugeCardModalProps {
    opened: boolean;
    onClose: () => void;
    templeInfo?: BuddhistTempleInfo | null;
    pdfAssets?: BuddhistPdfAssets;
    formData: BuddhistFormData;
    exportRefugeCardUrl: string;
}

export default function BuddhistExportRefugeCardModal({
    opened,
    onClose,
    templeInfo,
    pdfAssets,
    formData,
    exportRefugeCardUrl,
}: BuddhistExportRefugeCardModalProps) {
    const { t } = useTranslation();

    const templeName = (templeInfo?.name?.trim() || 'Chùa Long Khánh').toUpperCase();
    const templeAddress =
        templeInfo?.address?.trim() || 'Địa chỉ nơi thờ tự đang được cập nhật';
    const abbotName = templeInfo?.contact_person?.trim() || '';

    function handleConfirmExport() {
        window.open(exportRefugeCardUrl, '_blank', 'noopener,noreferrer');
        onClose();
        window.setTimeout(() => {
            router.reload({ only: ['item'] });
        }, 800);
    }

    return (
        <Modal
            opened={opened}
            onClose={onClose}
            title={t('buddhist.exportRefugeCardModalTitle')}
            size="min(1200px, 95vw)"
            centered
        >
            <Stack gap="md">
                <SimpleGrid cols={{ base: 1, lg: 2 }} spacing="md">
                    <Stack gap="xs">
                        <Text size="xs" fw={600} c="dimmed" tt="uppercase">
                            Mặt trước (Bìa ngoài — Khổ A5 / 1/2 A4)
                        </Text>
                        <RefugeCardFrontSide
                            templeName={templeName}
                            templeAddress={templeAddress}
                            pdfAssets={pdfAssets}
                        />
                    </Stack>

                    <Stack gap="xs">
                        <Text size="xs" fw={600} c="dimmed" tt="uppercase">
                            Mặt sau (Chứng nhận Quy y — Khổ A5 / 1/2 A4)
                        </Text>
                        <RefugeCardBackSide
                            templeName={templeName}
                            templeAddress={templeAddress}
                            abbotName={abbotName}
                            pdfAssets={pdfAssets}
                            formData={formData}
                        />
                    </Stack>
                </SimpleGrid>

                <Text size="xs" c="dimmed">
                    {t('buddhist.exportRefugeCardHint')}
                </Text>

                <Group justify="flex-end" gap="sm">
                    <AppButton variant="default" onClick={onClose}>
                        {t('actions.cancel')}
                    </AppButton>
                    <AppButton
                        color="teal"
                        leftSection={<Icon name="fileText" size={16} />}
                        onClick={handleConfirmExport}
                    >
                        {t('buddhist.confirmExportRefugeCard')}
                    </AppButton>
                </Group>
            </Stack>
        </Modal>
    );
}
