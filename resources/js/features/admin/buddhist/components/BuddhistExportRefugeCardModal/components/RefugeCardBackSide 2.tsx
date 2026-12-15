import { Box, Group, SimpleGrid, Stack, Text } from '@mantine/core';

import type { BuddhistFormData } from '@/features/admin/buddhist/components/BuddhistForm/types';
import type { BuddhistPdfAssets } from '@/features/admin/buddhist/types';

interface RefugeCardBackSideProps {
    templeName: string;
    templeAddress: string;
    abbotName: string;
    pdfAssets?: BuddhistPdfAssets;
    formData: BuddhistFormData;
}

function DottedField({ label, value }: { label: string; value: string }) {
    return (
        <Group gap={4} wrap="nowrap" align="flex-end" style={{ flex: 1, minWidth: 0 }}>
            <Text size="9.5px" fw={700} c="#991b1b" style={{ whiteSpace: 'nowrap' }}>
                {label}
            </Text>
            <Text
                size="9.5px"
                fw={700}
                c="#111827"
                truncate
                style={{
                    flex: 1,
                    borderBottom: '1px dotted #111827',
                    paddingLeft: 3,
                    lineHeight: 1.15,
                }}
            >
                {value || '\u00A0'}
            </Text>
        </Group>
    );
}

export default function RefugeCardBackSide({
    templeName,
    templeAddress,
    abbotName,
    pdfAssets,
    formData,
}: RefugeCardBackSideProps) {
    const birthYear = formData.date_of_birth ? formData.date_of_birth.slice(0, 4) : '';
    const fullAddress = [formData.address, formData.ward, formData.city]
        .filter(Boolean)
        .join(', ');
    const refugeMaster = formData.refuge_master || abbotName || '';
    const bgUrl = pdfAssets?.refugeCardBgUrl ?? '/assets/images/refuge-card-bg.jpg';

    return (
        <Box
            style={{
                position: 'relative',
                width: '100%',
                aspectRatio: '1024 / 722',
                backgroundImage: `url(${bgUrl})`,
                backgroundSize: '100% 100%',
                backgroundRepeat: 'no-repeat',
                fontFamily: "'Times New Roman', Times, serif",
                color: '#111827',
                overflow: 'hidden',
            }}
        >
            <Stack
                gap={2}
                style={{
                    position: 'absolute',
                    top: '20.5%',
                    left: '12.5%',
                    right: '12.5%',
                    bottom: '11%',
                }}
            >
                <Stack gap={0} align="center">
                    <Text size="9.5px" fw={700} c="#991b1b" ta="center" lh={1.15}>
                        GIÁO HỘI PHẬT GIÁO VIỆT NAM
                    </Text>
                    <Text size="12px" fw={800} c="#b91c1c" ta="center" lh={1.15}>
                        {templeName}
                    </Text>
                    <Text size="8px" fw={700} c="#111827" ta="center" lh={1.15}>
                        {templeAddress}
                    </Text>
                    <Text size="13px" fw={900} c="#991b1b" ta="center" mt={1} lh={1.15}>
                        CHỨNG ĐIỆP QUY Y TAM BẢO
                    </Text>
                </Stack>

                <Stack gap={1} mx="auto" maw="86%" mt={1}>
                    <Text size="8.5px" c="#111827" lh={1.2}>
                        <Text span fw={700} c="#991b1b">
                            1. QUY Y PHẬT:
                        </Text>{' '}
                        Đệ tử nguyện trọn đời tôn thờ Bậc Chánh Giác.
                    </Text>
                    <Text size="8.5px" c="#111827" lh={1.2}>
                        <Text span fw={700} c="#991b1b">
                            2. QUY Y PHÁP:
                        </Text>{' '}
                        Đệ tử nguyện trọn đời tôn thờ lời Phật dạy.
                    </Text>
                    <Text size="8.5px" c="#111827" lh={1.2}>
                        <Text span fw={700} c="#991b1b">
                            3. QUY Y TĂNG:
                        </Text>{' '}
                        Đệ tử nguyện trọn đời tôn thờ những vị xuất gia tu hành chân chính.
                    </Text>
                </Stack>

                <Stack gap={2} px="sm" mt={2}>
                    <Group gap="xs" wrap="nowrap">
                        <DottedField label="Đệ tử:" value={formData.full_name} />
                        <DottedField label="Pháp danh:" value={formData.dharma_name} />
                        <Box w={88}>
                            <DottedField label="Sinh năm:" value={birthYear} />
                        </Box>
                    </Group>
                    <Group gap="xs" wrap="nowrap">
                        <Box style={{ flex: 1, minWidth: 0 }}>
                            <DottedField label="Địa chỉ:" value={fullAddress} />
                        </Box>
                        <Box w={120}>
                            <DottedField label="Ngày quy y:" value={formData.refuge_date} />
                        </Box>
                    </Group>
                </Stack>

                <SimpleGrid cols={2} spacing={4} mt={2}>
                    <Stack gap={0.5} align="center">
                        <Text size="8.5px" fw={700} c="#991b1b" ta="center">
                            NĂM GIỚI CẤM
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            1. Không sát nhân, hại vật. 2. Không gian tham trộm cướp.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            3. Không tà dâm. 4. Không nói dối.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            5. Không dùng chất gây say, nghiện
                        </Text>
                    </Stack>

                    <Stack gap={0.5} align="center">
                        <Text size="8.5px" fw={700} c="#991b1b" ta="center">
                            BẢY ĐIỀU NGUYỆN
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            1. Cố gắng tập ăn chay. 2. Siêng năng học hỏi giáo pháp.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            3. Thường xuyên tọa thiền, lễ phật. 4. Nỗ lực làm việc thiện.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            5. Nguyện Phật hóa gia đình. 6. Nguyện giúp mọi người hiểu Phật pháp.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            7. Nguyện suốt đời giữ đạo.
                        </Text>
                    </Stack>
                </SimpleGrid>

                <Text size="8px" fw={700} c="#b91c1c" ta="center" mt={1} lh={1.15}>
                    XIN NGUYỆN TRỌN ĐỜI QUY Y TAM BẢO, THỌ TRÌ NĂM GIỚI CẤM VÀ BẢY ĐIỀU NGUYỆN
                </Text>

                <Group justify="space-between" align="flex-start" px="xs" mt={1}>
                    <Stack gap={0} align="center" style={{ flex: 1 }}>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            Cúi xin mười phương Phật, chư Bồ tát, Thánh hiền.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            Đem chánh pháp thiêng liêng, sáng soi nghìn thế giới.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            Cho chúng con mãi mãi, dù sinh về nơi đâu.
                        </Text>
                        <Text size="7.2px" fw={600} c="#111827" ta="center" lh={1.2}>
                            Đều gặp Pháp nhiệm màu, để nương theo tu tập.
                        </Text>
                    </Stack>

                    <Stack gap={2} align="center" w={120}>
                        <Text size="8.5px" fw={700} c="#111827" ta="center">
                            Bổn sư truyền giới
                        </Text>
                        <Text size="8px" fw={700} c="#111827" ta="center" mt="xs">
                            {refugeMaster}
                        </Text>
                    </Stack>
                </Group>
            </Stack>
        </Box>
    );
}
