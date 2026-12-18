import { router, useForm } from '@inertiajs/react';
import { AppGrid, AppGroup, AppStack } from '@/shared/ui';
import type { FormEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import SelectField from '@/shared/ui/forms/SelectField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { TempleRefugeRegistrationItem, SelectOption } from '@/features/admin/temple-refuge-registrations/types';

interface TempleRefugeRegistrationFormProps {
    item?: TempleRefugeRegistrationItem;
    buddhistOptions: SelectOption[];
    genderOptions: SelectOption[];
    statusOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function TempleRefugeRegistrationForm({
    item,
    buddhistOptions,
    genderOptions,
    statusOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleRefugeRegistrationFormProps) {
    const { data, setData, post, put, processing, errors } = useForm<Record<string, string | number | boolean>>({
        slug: item?.slug != null ? String(item.slug) : '',
        buddhist_id: item?.buddhist_id != null ? String(item.buddhist_id) : '',
        full_name: item?.full_name != null ? String(item.full_name) : '',
        gender: item?.gender != null ? String(item.gender) : '',
        date_of_birth: item?.date_of_birth != null ? String(item.date_of_birth) : '',
        phone: item?.phone != null ? String(item.phone) : '',
        email: item?.email != null ? String(item.email) : '',
        address: item?.address != null ? String(item.address) : '',
        desired_dharma_name: item?.desired_dharma_name != null ? String(item.desired_dharma_name) : '',
        assigned_dharma_name: item?.assigned_dharma_name != null ? String(item.assigned_dharma_name) : '',
        refuge_master: item?.refuge_master != null ? String(item.refuge_master) : '',
        certificate_number: item?.certificate_number != null ? String(item.certificate_number) : '',
        ceremony_date: item?.ceremony_date != null ? String(item.ceremony_date) : '',
        status: item?.status != null ? String(item.status) : '',
        note: item?.note != null ? String(item.note) : '',
    });

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        if (method === 'put') {
            put(actionUrl);
            return;
        }
        post(actionUrl);
    };

    return (
        <form onSubmit={handleSubmit}>
            <AppStack gap="md">
                <SectionCard title="Thông tin chi tiết">
                    <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField required
                            label="Mã hồ sơ (Slug)"
                            value={String(data.slug ?? '')}
                            error={errors.slug}
                            onChange={(event) => setData('slug', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            searchable
                            clearable
                            label="Hồ sơ Phật tử"
                            placeholder="Chọn hồ sơ phật tử"
                            data={buddhistOptions}
                            value={data.buddhist_id ? String(data.buddhist_id) : null}
                            error={errors.buddhist_id}
                            onChange={(value) => setData('buddhist_id', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField required
                            label="Họ và tên"
                            value={String(data.full_name ?? '')}
                            error={errors.full_name}
                            onChange={(event) => setData('full_name', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            searchable
                            clearable
                            label="Giới tính"
                            placeholder="Chọn giới tính"
                            data={genderOptions}
                            value={data.gender ? String(data.gender) : null}
                            error={errors.gender}
                            onChange={(value) => setData('gender', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Ngày sinh (YYYY-MM-DD)"
                            value={String(data.date_of_birth ?? '')}
                            error={errors.date_of_birth}
                            onChange={(event) => setData('date_of_birth', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Số điện thoại"
                            value={String(data.phone ?? '')}
                            error={errors.phone}
                            onChange={(event) => setData('phone', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Email"
                            value={String(data.email ?? '')}
                            error={errors.email}
                            onChange={(event) => setData('email', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Địa chỉ"
                            value={String(data.address ?? '')}
                            error={errors.address}
                            onChange={(event) => setData('address', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Pháp danh mong muốn"
                            value={String(data.desired_dharma_name ?? '')}
                            error={errors.desired_dharma_name}
                            onChange={(event) => setData('desired_dharma_name', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Pháp danh chính thức"
                            value={String(data.assigned_dharma_name ?? '')}
                            error={errors.assigned_dharma_name}
                            onChange={(event) => setData('assigned_dharma_name', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Thầy truyền giới"
                            value={String(data.refuge_master ?? '')}
                            error={errors.refuge_master}
                            onChange={(event) => setData('refuge_master', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Số chứng nhận"
                            value={String(data.certificate_number ?? '')}
                            error={errors.certificate_number}
                            onChange={(event) => setData('certificate_number', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            label="Ngày làm lễ (YYYY-MM-DD)"
                            value={String(data.ceremony_date ?? '')}
                            error={errors.ceremony_date}
                            onChange={(event) => setData('ceremony_date', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField required
                            searchable
                            clearable
                            label="Trạng thái"
                            placeholder="Chọn trạng thái"
                            data={statusOptions}
                            value={data.status ? String(data.status) : null}
                            error={errors.status}
                            onChange={(value) => setData('status', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            autosize
                            minRows={3}
                            label="Ghi chú"
                            value={String(data.note ?? '')}
                            error={errors.note}
                            onChange={(event) => setData('note', event.currentTarget.value)}
                        />
                    </AppGrid.Col>
                    </AppGrid>
                </SectionCard>

                <AppGroup justify="space-between">
                    <AppGroup>
                        <AppButton type="submit" loading={processing}>
                            {item ? 'Cập nhật' : 'Tạo mới'}
                        </AppButton>
                        <AppButton variant="default" onClick={() => router.visit(cancelUrl)}>
                            Quay lại
                        </AppButton>
                    </AppGroup>

                    {deleteConfirmationUrl && (
                        <AppButton color="red" variant="light" onClick={() => router.visit(deleteConfirmationUrl)}>
                            Xóa bản ghi
                        </AppButton>
                    )}
                </AppGroup>
            </AppStack>
        </form>
    );
}
