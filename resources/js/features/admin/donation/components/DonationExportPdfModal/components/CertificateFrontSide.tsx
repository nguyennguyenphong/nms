import { Box, Image, SimpleGrid, Stack, Text } from '@mantine/core';

import CertificateFrame from '@/features/admin/donation/components/DonationExportPdfModal/components/CertificateFrame';
import type { DonationPdfAssets } from '@/features/admin/donation/types';

interface CertificateFrontSideProps {
    templeName: string;
    templeAddress: string;
    pdfAssets?: DonationPdfAssets;
}

export default function CertificateFrontSide({
    templeName,
    templeAddress,
    pdfAssets,
}: CertificateFrontSideProps) {
    return (
        <CertificateFrame>
            <SimpleGrid cols={{ base: 1, sm: 2 }} spacing={0} style={{ height: '100%', minHeight: 380 }}>
                <Stack
                    align="center"
                    justify="space-between"
                    p="md"
                    gap="sm"
                    style={{
                        borderRight: '1px solid #111827',
                        height: '100%',
                    }}
                >
                    <Box h={20} />
                    {pdfAssets?.quanAmImageUrl && (
                        <Image
                            src={pdfAssets.quanAmImageUrl}
                            alt="Quan Thế Âm Bồ Tát"
                            maw={500}
                            mah={700}
                            fit="contain"
                        />
                    )}
                    <Text fw={700} size="sm" c="#111827" ta="center">
                        NAM MÔ QUAN THẾ ÂM BỒ TÁT
                    </Text>
                </Stack>

                <Stack
                    align="center"
                    justify="space-between"
                    p="md"
                    gap="sm"
                    style={{ height: '100%' }}
                >
                    <Text fw={700} size="sm" c="#111827" ta="center">
                        GIÁO HỘI PHẬT GIÁO VIỆT NAM
                    </Text>
                    <Stack align="center" gap="md">
                        <Text fw={800} size="xl" c="#111827" ta="center" lh={1.3}>
                            {templeName}
                        </Text>
                        {pdfAssets?.templeLogoUrl && (
                            <Image
                                src={pdfAssets.templeLogoUrl}
                                alt={templeName}
                                maw={115}
                                mah={115}
                                fit="contain"
                            />
                        )}
                    </Stack>
                    <Text size="xs" fw={700} c="#111827" ta="center">
                        {templeAddress}
                    </Text>
                </Stack>
            </SimpleGrid>
        </CertificateFrame>
    );
}
