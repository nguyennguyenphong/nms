import { Image, SimpleGrid, Stack, Text } from '@mantine/core';

import RefugeCardFrame from '@/features/admin/buddhist/components/BuddhistExportRefugeCardModal/components/RefugeCardFrame';
import type { BuddhistPdfAssets } from '@/features/admin/buddhist/types';

interface RefugeCardFrontSideProps {
    templeName: string;
    templeAddress: string;
    pdfAssets?: BuddhistPdfAssets;
}

export default function RefugeCardFrontSide({
    templeName,
    templeAddress,
    pdfAssets,
}: RefugeCardFrontSideProps) {
    return (
        <RefugeCardFrame>
            <SimpleGrid cols={{ base: 1, sm: 2 }} spacing={0} style={{ height: '100%' }}>
                <Stack
                    align="center"
                    justify="center"
                    p="md"
                    gap="xs"
                    style={{
                        borderRight: '1.5px solid #c99a49',
                        height: '100%',
                    }}
                >
                    {pdfAssets?.quanAmImageUrl && (
                        <Image
                            src={pdfAssets.quanAmImageUrl}
                            alt="Quan Thế Âm Bồ Tát"
                            maw={200}
                            mah={230}
                            fit="contain"
                        />
                    )}
                    <Text fw={700} size="xs" c="#991b1b" ta="center">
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
                    <Text fw={700} size="xs" c="#991b1b" ta="center">
                        GIÁO HỘI PHẬT GIÁO VIỆT NAM
                    </Text>
                    <Stack align="center" gap="sm">
                        <Text fw={800} size="lg" c="#b91c1c" ta="center" lh={1.3}>
                            {templeName}
                        </Text>
                        {pdfAssets?.templeLogoUrl && (
                            <Image
                                src={pdfAssets.templeLogoUrl}
                                alt={templeName}
                                maw={90}
                                mah={90}
                                fit="contain"
                            />
                        )}
                    </Stack>
                    <Text size="xs" fw={700} c="#111827" ta="center">
                        {templeAddress}
                    </Text>
                </Stack>
            </SimpleGrid>
        </RefugeCardFrame>
    );
}
