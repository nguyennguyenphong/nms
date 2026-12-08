import { Box, Center, Group, Image, Modal, SimpleGrid, Stack, Text } from '@mantine/core';
import type { ReactNode } from 'react';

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

function toVietnameseWords(amount: number): string {
    const rounded = Math.round(amount);
    if (rounded <= 0) {
        return 'Không đồng';
    }

    const digits = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];
    const units = ['', 'nghìn', 'triệu', 'tỷ', 'nghìn tỷ', 'triệu tỷ'];

    const readTriple = (num: number, readZeroHundred: boolean): string => {
        const hundred = Math.floor(num / 100);
        const ten = Math.floor((num % 100) / 10);
        const unit = num % 10;
        const parts: string[] = [];

        if (hundred > 0 || readZeroHundred) {
            parts.push(`${digits[hundred]} trăm`);
        }

        if (ten > 1) {
            parts.push(`${digits[ten]} mươi`);
            if (unit === 1) {
                parts.push('mốt');
            } else if (unit === 5) {
                parts.push('lăm');
            } else if (unit > 0) {
                parts.push(digits[unit] ?? '');
            }
        } else if (ten === 1) {
            parts.push('mười');
            if (unit === 5) {
                parts.push('lăm');
            } else if (unit > 0) {
                parts.push(digits[unit] ?? '');
            }
        } else if (unit > 0) {
            if (hundred > 0 || readZeroHundred) {
                parts.push('lẻ');
            }
            parts.push(digits[unit] ?? '');
        }

        return parts.join(' ');
    };

    const groups: number[] = [];
    let temp = rounded;
    while (temp > 0) {
        groups.push(temp % 1000);
        temp = Math.floor(temp / 1000);
    }

    const words: string[] = [];
    for (let i = groups.length - 1; i >= 0; i--) {
        const groupVal = groups[i] ?? 0;
        if (groupVal === 0) {
            continue;
        }
        const hasHigher = i < groups.length - 1;
        const text = readTriple(groupVal, hasHigher);
        words.push(units[i] ? `${text} ${units[i]}` : text);
    }

    const result = `${words.join(' ').trim()} đồng`;
    return result.charAt(0).toUpperCase() + result.slice(1);
}

function parseDateParts(rawDate: string | null | undefined) {
    if (rawDate) {
        const ddmmyyyy = rawDate.match(/^(\d{2})-(\d{2})-(\d{4})/);
        if (ddmmyyyy) {
            return { day: ddmmyyyy[1], month: ddmmyyyy[2], year: ddmmyyyy[3] };
        }
        const parsed = new Date(rawDate);
        if (!Number.isNaN(parsed.getTime())) {
            return {
                day: String(parsed.getDate()).padStart(2, '0'),
                month: String(parsed.getMonth() + 1).padStart(2, '0'),
                year: String(parsed.getFullYear()),
            };
        }
    }
    const now = new Date();
    return {
        day: String(now.getDate()).padStart(2, '0'),
        month: String(now.getMonth() + 1).padStart(2, '0'),
        year: String(now.getFullYear()),
    };
}

function CertificateFrame({ children }: { children: ReactNode }) {
    return (
        <Box
            p={4}
            style={{
                backgroundColor: '#ffffff',
                border: '3px solid #111827',
                height: '100%',
                fontFamily: "'Times New Roman', Times, serif",
            }}
        >
            <Box
                style={{
                    border: '1px solid #111827',
                    backgroundColor: '#ffffff',
                    height: '100%',
                    fontFamily: "'Times New Roman', Times, serif",
                }}
            >
                {children}
            </Box>
        </Box>
    );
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
    const numberFormat = new Intl.NumberFormat(locale);

    const templeName = (templeInfo?.name || 'CHÙA LONG KHÁNH').toUpperCase();
    const templeAddress = templeInfo?.address?.trim() || 'Địa chỉ nơi thờ tự đang được cập nhật';
    const abbotName = templeInfo?.contact_person || '';

    const donorDisplay = item.is_anonymous
        ? 'Phật tử ẩn danh'
        : `${item.donor_name}${item.buddhist_phap_danh ? ` (Pháp danh: ${item.buddhist_phap_danh})` : ''}`;

    const contactDisplay = [item.donor_phone, item.donor_email].filter(Boolean).join(' - ');

    const purposeParts = [
        item.fund_name,
        item.event_title ? `Sự kiện: ${item.event_title}` : null,
        item.charity_activity_title ? `Hoạt động: ${item.charity_activity_title}` : null,
    ].filter(Boolean);
    const purposeDisplay = purposeParts.length > 0 ? purposeParts.join(' — ') : 'Xây dựng tôn tạo nhà chùa';

    const amountDisplay =
        item.amount > 0
            ? `${numberFormat.format(item.amount)} ${item.currency || 'VNĐ'}`
            : item.payment_reference || t('donation.inKindBadge');

    const amountInWords =
        item.amount > 0
            ? toVietnameseWords(item.amount)
            : item.payment_reference || t('donation.inKindBadge');

    const { day, month, year } = parseDateParts(item.confirmed_at || item.created_at);

    function handleConfirmExport() {
        window.open(exportPdfUrl, '_blank', 'noopener,noreferrer');
        onClose();
    }

    const frontSide = (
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
                    {pdfAssets?.quanAmImageUrl ? (
                        <Image
                            src={pdfAssets.quanAmImageUrl}
                            alt="Quan Thế Âm Bồ Tát"
                            maw={170}
                            mah={220}
                            fit="contain"
                        />
                    ) : (
                        <Center
                            w={155}
                            h={215}
                            p="xs"
                            style={{ border: '1px dashed #9ca3af', borderRadius: 4 }}
                        >
                            <Text size="xs" c="dimmed" ta="center">
                                Hình Quan Thế Âm Bồ Tát
                                <br />
                                (/assets/images/quan-am-bo-tat.png)
                            </Text>
                        </Center>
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

    const backSide = (
        <CertificateFrame>
            <Stack justify="space-between" p="md" style={{ color: '#111827', minHeight: 380, height: '100%' }}>
                <Stack gap={2} align="center">
                    <Text fw={700} size="xs" ta="center">
                        GIÁO HỘI PHẬT GIÁO VIỆT NAM
                    </Text>
                    <Text fw={800} size="md" ta="center">
                        {templeName}
                    </Text>
                    <Text size="xs" ta="center">
                        {templeAddress}
                    </Text>
                    <Text fw={900} size="xl" ta="center" mt={4}>
                        PHIẾU CÔNG ĐỨC
                    </Text>
                </Stack>

                <Stack gap={6} px="xs">
                    <Group gap={6} wrap="nowrap" align="flex-end">
                        <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap' }}>
                            Ghi nhận công đức của Phật tử:
                        </Text>
                        <Text
                            size="sm"
                            fw={700}
                            style={{ flex: 1, borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                        >
                            {donorDisplay}
                        </Text>
                    </Group>

                    <Group gap={6} wrap="nowrap" align="flex-end">
                        <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap' }}>
                            Địa chỉ / Liên hệ:
                        </Text>
                        <Text
                            size="sm"
                            fw={600}
                            style={{ flex: 1, borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                        >
                            {contactDisplay || '\u00A0'}
                        </Text>
                    </Group>

                    <Group gap={6} wrap="nowrap" align="flex-end">
                        <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap' }}>
                            Đã phát tâm công đức vào việc:
                        </Text>
                        <Text
                            size="sm"
                            fw={700}
                            style={{ flex: 1, borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                        >
                            {purposeDisplay}
                        </Text>
                    </Group>

                    <Group gap={6} wrap="nowrap" align="flex-end">
                        <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap' }}>
                            Số tiền là:
                        </Text>
                        <Text
                            size="sm"
                            fw={700}
                            style={{ width: '32%', borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                        >
                            {amountDisplay}
                        </Text>
                        <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap', marginLeft: 8 }}>
                            Bằng chữ:
                        </Text>
                        <Text
                            size="sm"
                            fw={600}
                            style={{ flex: 1, borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                        >
                            {amountInWords}
                        </Text>
                    </Group>

                    {item.dedication_note && (
                        <Group gap={6} wrap="nowrap" align="flex-end">
                            <Text size="sm" fw={700} style={{ whiteSpace: 'nowrap' }}>
                                Lời hồi hướng:
                            </Text>
                            <Text
                                size="sm"
                                fw={600}
                                style={{ flex: 1, borderBottom: '1px dotted #111827', paddingLeft: 4 }}
                            >
                                {item.dedication_note}
                            </Text>
                        </Group>
                    )}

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

                <Group justify="space-between" align="flex-end" wrap="nowrap" gap="sm" pt={4}>
                    <Text size="xs" style={{ width: '34%' }}>
                        Đã ghi vào Sổ Vàng Công Đức số <Text span fw={700}>#{item.id}</Text>/{year}
                    </Text>

                    <Center style={{ width: '32%' }}>
                        <Box
                            px="md"
                            py={4}
                            style={{
                                border: '1.5px solid #111827',
                            }}
                        >
                            <Text size="sm" fw={700} fs="italic">
                                Phúc Tuệ Song Tu
                            </Text>
                        </Box>
                    </Center>

                    <Stack align="center" gap={2} style={{ width: '34%' }}>
                        <Text size="xs" fs="italic" ta="center">
                            Ngày {day} tháng {month} năm {year}
                        </Text>
                        <Text size="xs" fw={700} ta="center">
                            TRỤ TRÌ
                        </Text>
                        <Box mih={64} />
                        {abbotName && (
                            <Text size="xs" fw={700} fs="italic" ta="center">
                                {abbotName}
                            </Text>
                        )}
                    </Stack>
                </Group>
            </Stack>
        </CertificateFrame>
    );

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
                        {frontSide}
                    </Stack>

                    <Stack gap="xs">
                        <Text size="xs" fw={600} c="dimmed" tt="uppercase">
                            Mặt sau (Phiếu công đức)
                        </Text>
                        {backSide}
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
