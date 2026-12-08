import { Box, Group, Stack, Text } from '@mantine/core';

import CertificateFrame from '@/features/admin/donation/components/DonationExportPdfModal/components/CertificateFrame';
import type { CertificateDisplayData } from '@/features/admin/donation/components/DonationExportPdfModal/utils/certificateFormatters';

interface CertificateBackSideProps {
    donationId: number;
    dedicationNote?: string | null;
    data: CertificateDisplayData;
}

function DottedLineField({ label, value }: { label: string; value: string }) {
    return (
        <Group gap={6} wrap="nowrap" align="flex-end">
            <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap' }}>
                {label}
            </Text>
            <Text
                size="sm"
                fw={700}
                style={{ flex: 1, borderBottom: '1px dotted #111827', paddingLeft: 4 }}
            >
                {value}
            </Text>
        </Group>
    );
}

export default function CertificateBackSide({
    donationId,
    dedicationNote,
    data,
}: CertificateBackSideProps) {
    return (
        <CertificateFrame>
            <Stack justify="space-between" p="md" style={{ color: '#111827', minHeight: 380, height: '100%' }}>
                <Stack gap={2} align="center">
                    <Text fw={700} size="xs" ta="center">
                        GIÁO HỘI PHẬT GIÁO VIỆT NAM
                    </Text>
                    <Text fw={800} size="md" ta="center">
                        {data.templeName}
                    </Text>
                    <Text size="xs" ta="center">
                        {data.templeAddress}
                    </Text>
                    <Text fw={900} size="xl" ta="center" mt={4}>
                        PHIẾU CÔNG ĐỨC
                    </Text>
                </Stack>

                <Stack gap={6} px="xs">
                    <DottedLineField label="Ghi nhận công đức của Phật tử:" value={data.donorDisplay} />
                    <DottedLineField label="Địa chỉ / Liên hệ:" value={data.contactDisplay || '\u00A0'} />
                    <DottedLineField label="Đã phát tâm công đức vào việc:" value={data.purposeDisplay} />

                    {data.isMonetary ? (
                        <Group gap={6} wrap="nowrap" align="flex-end">
                            <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap' }}>
                                Số tiền là:
                            </Text>
                            <Text
                                size="sm"
                                fw={700}
                                style={{ width: '32%', borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                            >
                                {data.amountDisplay}
                            </Text>
                            <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap', marginLeft: 8 }}>
                                Bằng chữ:
                            </Text>
                            <Text
                                size="sm"
                                fw={600}
                                style={{ flex: 1, borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                            >
                                {data.amountInWords}
                            </Text>
                        </Group>
                    ) : (
                        <DottedLineField label="Hiện vật / Hình thức:" value={data.amountDisplay} />
                    )}

                    {dedicationNote && <DottedLineField label="Lời hồi hướng:" value={dedicationNote} />}

                    <Stack gap={2} align="center" mt="xs">
                        <Text size="sm" ta="center">
                            Nguyện cầu Phật Tổ chứng minh, độ trì tín chủ Gia Đình
                        </Text>
                        <Text size="lg" fw={700} fs="italic" ta="center">
                            An Khang Thịnh Vượng!
                        </Text>
                        <Text size="xs" fw={700} ta="center">
                            NAM MÔ CÔNG ĐỨC LÂM BỒ TÁT MA HA TÁT TÁC ĐẠI CHỨNG MINH
                        </Text>
                    </Stack>
                </Stack>

                <Box
                    pt={4}
                    style={{
                        display: 'grid',
                        gridTemplateColumns: '1fr auto 1fr',
                        alignItems: 'end',
                        gap: 8,
                    }}
                >
                    <Text fz={11} lh={1.35}>
                        Đã ghi vào Sổ Vàng Công Đức số <Text span fw={700}>#{donationId}</Text>/{data.year}
                    </Text>

                    <Box
                        px="sm"
                        py={3}
                        style={{
                            border: '1.5px solid #111827',
                            whiteSpace: 'nowrap',
                        }}
                    >
                        <Text size="sm" fw={700} fs="italic">
                            Phúc Tuệ Song Tu
                        </Text>
                    </Box>

                    <Stack align="center" gap={2} style={{ justifySelf: 'end' }}>
                        <Text fz={11} fs="italic" ta="center">
                            {data.templeTitleName}, ngày {data.day} tháng {data.month} năm {data.year}
                        </Text>
                        <Text size="xs" fw={700} ta="center">
                            TRỤ TRÌ
                        </Text>
                        <Box mih={64} />
                        {data.abbotName && (
                            <Text size="xs" fw={700} fs="italic" ta="center">
                                {data.abbotName}
                            </Text>
                        )}
                    </Stack>
                </Box>
            </Stack>
        </CertificateFrame>
    );
}
