import { Group, Modal, SimpleGrid, Stack, Text } from '@mantine/core';

import CertificateBackSide from '@/features/admin/donation/components/DonationExportPdfModal/components/CertificateBackSide';
import CertificateFrontSide from '@/features/admin/donation/components/DonationExportPdfModal/components/CertificateFrontSide';
import { buildCertificateDisplayData } from '@/features/admin/donation/components/DonationExportPdfModal/utils/certificateFormatters';
import type {
    Donation,
    DonationPdfAssets,
    DonationTempleInfo,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

interface DonationExportPdfModalProps {
    opened: boolean;
    onClose: () => void;
    item: Donation;
    templeInfo?: DonationTempleInfo | null;
    pdfAssets?: DonationPdfAssets;
    exportPdfUrl: string;
    locale: string;
}

export default function DonationExportPdfModal({
    opened,
    onClose,
    item,
    templeInfo,
    pdfAssets,
    exportPdfUrl,
    locale,
}: DonationExportPdfModalProps) {
    const { t } = useTranslation();
    const displayData = buildCertificateDisplayData(
        item,
        templeInfo,
        locale,
        t('donation.inKindBadge'),
    );

    function handleConfirmExport() {
        window.open(exportPdfUrl, '_blank', 'noopener,noreferrer');
        onClose();
    }

    return (
        <Modal
            opened={opened}
            onClose={onClose}
            title={t('donation.exportPdfPreviewTitle')}
            size="min(1200px, 95vw)"
            centered
        >
            <Stack gap="md">
                <SimpleGrid cols={{ base: 1, lg: 2 }} spacing="md">
                    <Stack gap="xs">
                        <Text size="xs" fw={600} c="dimmed" tt="uppercase">
                            Mặt trước (Bìa ngoài)
                        </Text>
                        <CertificateFrontSide
                            templeName={displayData.templeName}
                            templeAddress={displayData.templeAddress}
                            pdfAssets={pdfAssets}
                        />
                    </Stack>

                    <Stack gap="xs">
                        <Text size="xs" fw={600} c="dimmed" tt="uppercase">
                            Mặt sau (Phiếu công đức)
                        </Text>
                        <CertificateBackSide
                            donationId={item.id}
                            dedicationNote={item.dedication_note}
                            data={displayData}
                        />
                    </Stack>
                </SimpleGrid>

                <Group justify="flex-end" gap="sm">
                    <AppButton variant="default" onClick={onClose}>
                        {t('actions.cancel')}
                    </AppButton>
                    <AppButton
                        color="teal"
                        leftSection={<Icon name="fileText" size={16} />}
                        onClick={handleConfirmExport}
                    >
                        {t('donation.confirmExportPdf')}
                    </AppButton>
                </Group>
            </Stack>
        </Modal>
    );
}
