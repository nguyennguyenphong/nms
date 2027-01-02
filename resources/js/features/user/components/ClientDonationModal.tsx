import { notifications } from '@mantine/notifications';
import { useEffect } from 'react';

import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_DONATION_FUNDS,
    MOCK_TEMPLE_INFO,
} from '@/features/user/data/mockPortalData';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import { donationFormSchema } from '@/features/user/schemas/donationSchema';
import {
    AppBadge,
    AppGrid,
    AppGroup,
    AppModal,
    AppPaper,
    AppStack,
    FeedbackAlert,
    NumberField,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';
import { AppText } from '@/shared/ui/typography/AppText';

export interface ClientDonationModalProps {
    opened: boolean;
    onClose: () => void;
    initialFundId?: number;
}

const PRESET_AMOUNTS = [100000, 200000, 500000, 1000000, 2000000, 5000000];

const PAYMENT_METHODS = [
    { value: 'bank_transfer', label: 'Chuyển khoản Ngân hàng (VietQR)' },
    { value: 'vnpay', label: 'Cổng thanh toán VNPay QR' },
    { value: 'momo', label: 'Ví điện tử MoMo' },
    { value: 'zalopay', label: 'Ví điện tử ZaloPay' },
    { value: 'cash', label: 'Cúng dường trực tiếp tại Văn phòng Chùa' },
    {
        value: 'in_kind',
        label: 'Cúng dường Hiện vật (Gạo, kinh sách, vật phẩm)',
    },
];

export default function ClientDonationModal({
    opened,
    onClose,
    initialFundId,
}: ClientDonationModalProps) {
    const defaultFundId = String(
        initialFundId ?? MOCK_DONATION_FUNDS[0]?.id ?? 1,
    );

    const form = useClientValidatedForm({
        initialValues: {
            fund_id: defaultFundId,
            donor_name: '',
            dharma_name: '',
            phone: '',
            amount: 500000 as number | string,
            payment_method: 'bank_transfer',
            note: '',
        },
        schema: donationFormSchema,
    });

    useEffect(() => {
        if (opened) {
            form.setField(
                'fund_id',
                String(initialFundId ?? MOCK_DONATION_FUNDS[0]?.id ?? 1),
            );
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [initialFundId, opened]);

    const onSubmit = form.handleSubmit((data) => {
        notifications.show({
            title: 'Ghi nhận Phát tâm Cúng dường',
            message: `Tri ân công đức của quý Phật tử ${data.donor_name}. Mã biên nhận dự kiến đã được khởi tạo.`,
            color: 'teal',
        });
        form.reset({
            fund_id: defaultFundId,
            donor_name: '',
            dharma_name: '',
            phone: '',
            amount: 500000,
            payment_method: 'bank_transfer',
            note: '',
        });
        onClose();
    });

    return (
        <AppModal
            opened={opened}
            onClose={onClose}
            title="Phát tâm Cúng dường & Hộ trì Tam Bảo"
            size="lg"
        >
            <form onSubmit={onSubmit} noValidate>
                <AppStack gap="md">
                    <SelectField
                        label="Quỹ công đức tiếp nhận"
                        required
                        value={form.values.fund_id}
                        error={form.errors.fund_id}
                        aria-invalid={Boolean(form.errors.fund_id)}
                        onChange={(v) => form.setField('fund_id', v ?? '')}
                        data={MOCK_DONATION_FUNDS.map((f) => ({
                            value: String(f.id),
                            label: f.fund_name,
                        }))}
                    />

                    <AppGrid>
                        <AppGrid.Col span={{ base: 12, sm: 6 }}>
                            <TextField
                                label="Họ tên thí chủ"
                                placeholder="Nguyễn Văn A (hoặc Phật tử ẩn danh)"
                                required
                                value={form.values.donor_name}
                                error={form.errors.donor_name}
                                aria-invalid={Boolean(form.errors.donor_name)}
                                onChange={(e) =>
                                    form.setField(
                                        'donor_name',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, sm: 6 }}>
                            <TextField
                                label="Pháp danh (nếu có)"
                                placeholder="Ví dụ: Diệu Tâm"
                                value={form.values.dharma_name}
                                error={form.errors.dharma_name}
                                aria-invalid={Boolean(form.errors.dharma_name)}
                                onChange={(e) =>
                                    form.setField(
                                        'dharma_name',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </AppGrid>

                    <AppGrid>
                        <AppGrid.Col span={{ base: 12, sm: 6 }}>
                            <TextField
                                label="Số điện thoại liên hệ"
                                placeholder="0905 xxx xxx"
                                value={form.values.phone}
                                error={form.errors.phone}
                                aria-invalid={Boolean(form.errors.phone)}
                                onChange={(e) =>
                                    form.setField(
                                        'phone',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, sm: 6 }}>
                            <SelectField
                                label="Phương thức cúng dường"
                                required
                                value={form.values.payment_method}
                                error={form.errors.payment_method}
                                aria-invalid={Boolean(
                                    form.errors.payment_method,
                                )}
                                onChange={(v) =>
                                    form.setField(
                                        'payment_method',
                                        v ?? 'bank_transfer',
                                    )
                                }
                                data={PAYMENT_METHODS}
                            />
                        </AppGrid.Col>
                    </AppGrid>

                    {form.values.payment_method !== 'in_kind' && (
                        <div>
                            <NumberField
                                label="Số tiền phát tâm (VNĐ)"
                                min={10000}
                                step={50000}
                                thousandSeparator=","
                                value={form.values.amount}
                                error={form.errors.amount}
                                aria-invalid={Boolean(form.errors.amount)}
                                onChange={(val) => form.setField('amount', val)}
                            />
                            <div className="mt-2 flex flex-wrap gap-1.5">
                                {PRESET_AMOUNTS.map((preset) => (
                                    <button
                                        key={preset}
                                        type="button"
                                        onClick={() =>
                                            form.setField('amount', preset)
                                        }
                                        className="rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-900 transition hover:bg-amber-100"
                                    >
                                        {preset.toLocaleString('vi-VN')} đ
                                    </button>
                                ))}
                            </div>
                        </div>
                    )}

                    {form.values.payment_method === 'bank_transfer' && (
                        <AppPaper
                            p="sm"
                            radius="md"
                            withBorder
                            className="border-amber-200 bg-amber-50/50"
                        >
                            <AppStack gap={4}>
                                <AppGroup justify="space-between">
                                    <AppText size="xs" fw={700}>
                                        Thông tin Tài khoản Tự viện
                                    </AppText>
                                    <AppBadge color="amber" size="xs">
                                        VietQR
                                    </AppBadge>
                                </AppGroup>
                                <AppText size="xs">
                                    Ngân hàng:{' '}
                                    <strong>{MOCK_TEMPLE_INFO.bank_name}</strong>
                                </AppText>
                                <AppText size="xs">
                                    Số tài khoản:{' '}
                                    <strong>
                                        {MOCK_TEMPLE_INFO.bank_account_number}
                                    </strong>
                                </AppText>
                                <AppText size="xs">
                                    Chủ tài khoản:{' '}
                                    <strong>
                                        {MOCK_TEMPLE_INFO.bank_account_name}
                                    </strong>
                                </AppText>
                            </AppStack>
                        </AppPaper>
                    )}

                    <TextareaField
                        label="Lời nguyện hồi hướng / Ghi chú"
                        placeholder="Ví dụ: Cầu an gia đạo, hồi hướng cửu huyền thất tổ..."
                        minRows={2}
                        value={form.values.note}
                        error={form.errors.note}
                        aria-invalid={Boolean(form.errors.note)}
                        onChange={(e) =>
                            form.setField('note', e.currentTarget.value)
                        }
                    />

                    <FeedbackAlert color="teal" variant="light">
                        Mọi khoản đóng góp đều được công khai minh bạch trên sổ
                        công đức điện tử sau khi đối soát.
                    </FeedbackAlert>

                    <AppGroup justify="flex-end" gap="sm">
                        <ClientButton
                            variant="outline"
                            onClick={onClose}
                            disabled={form.isSubmitting}
                        >
                            Đóng
                        </ClientButton>
                        <ClientButton
                            type="submit"
                            variant="primary"
                            loading={form.isSubmitting}
                        >
                            Xác nhận Phát tâm
                        </ClientButton>
                    </AppGroup>
                </AppStack>
            </form>
        </AppModal>
    );
}
