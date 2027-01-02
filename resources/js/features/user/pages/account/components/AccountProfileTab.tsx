import { notifications } from '@mantine/notifications';

import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_GENDER_OPTIONS } from '@/features/user/data/mockPortalData';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import { accountProfileSchema } from '@/features/user/schemas/accountSchemas';
import type { ClientBuddhistProfile } from '@/features/user/types';
import {
    SectionCard,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';
import MultiSelectField from '@/shared/ui/forms/MultiSelectField';

const VOLUNTEER_SKILL_OPTIONS = [
    { value: 'Tiếp đón Phật tử', label: 'Tiếp đón Phật tử' },
    { value: 'Trai soạn', label: 'Trai soạn & Hành đường' },
    { value: 'Biên tập nội dung', label: 'Biên tập nội dung' },
    { value: 'Chụp ảnh / Quay phim', label: 'Chụp ảnh / Quay phim' },
    { value: 'Y tế / Sơ cứu', label: 'Y tế / Sơ cứu' },
    { value: 'Hậu cần', label: 'Hậu cần & Thiết trí' },
];

export default function AccountProfileTab({
    profile,
    onChange,
}: {
    profile: ClientBuddhistProfile;
    onChange: (next: ClientBuddhistProfile) => void;
}) {
    const form = useClientValidatedForm({
        initialValues: {
            full_name: profile.full_name,
            dharma_name: profile.dharma_name,
            gender: profile.gender,
            phone: profile.phone,
            occupation: profile.occupation,
            address: profile.address,
            volunteer_skills: profile.volunteer_skills,
        },
        schema: accountProfileSchema,
    });

    const handleSubmit = form.handleSubmit((data) => {
        onChange({
            ...profile,
            full_name: data.full_name,
            dharma_name: data.dharma_name ?? '',
            gender: data.gender,
            phone: data.phone,
            occupation: data.occupation ?? '',
            address: data.address ?? '',
            volunteer_skills: data.volunteer_skills,
        });
        notifications.show({
            title: 'Cập nhật Hồ sơ Thành công',
            message: 'Thông tin Phật tử của quý vị đã được lưu.',
            color: 'teal',
        });
    });

    return (
        <SectionCard
            title="Hồ sơ Phật tử"
            description="Thông tin cá nhân đồng bộ với hệ thống quản lý Phật tử Tự viện."
        >
            <form onSubmit={handleSubmit} noValidate className="space-y-4">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <TextField
                        label="Họ và tên (Thế danh)"
                        required
                        value={form.values.full_name}
                        error={form.errors.full_name}
                        aria-invalid={Boolean(form.errors.full_name)}
                        onChange={(e) =>
                            form.setField('full_name', e.currentTarget.value)
                        }
                    />
                    <TextField
                        label="Pháp danh"
                        value={form.values.dharma_name}
                        error={form.errors.dharma_name}
                        aria-invalid={Boolean(form.errors.dharma_name)}
                        onChange={(e) =>
                            form.setField('dharma_name', e.currentTarget.value)
                        }
                    />
                </div>

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <SelectField
                        label="Giới tính"
                        value={form.values.gender}
                        error={form.errors.gender}
                        aria-invalid={Boolean(form.errors.gender)}
                        onChange={(v) =>
                            form.setField(
                                'gender',
                                (v === 'male' ? 'male' : 'female') as
                                    | 'male'
                                    | 'female',
                            )
                        }
                        data={MOCK_GENDER_OPTIONS}
                    />
                    <TextField
                        label="Số điện thoại"
                        required
                        value={form.values.phone}
                        error={form.errors.phone}
                        aria-invalid={Boolean(form.errors.phone)}
                        onChange={(e) =>
                            form.setField('phone', e.currentTarget.value)
                        }
                    />
                    <TextField
                        label="Nghề nghiệp"
                        value={form.values.occupation}
                        error={form.errors.occupation}
                        aria-invalid={Boolean(form.errors.occupation)}
                        onChange={(e) =>
                            form.setField('occupation', e.currentTarget.value)
                        }
                    />
                </div>

                <TextareaField
                    label="Địa chỉ liên hệ"
                    minRows={2}
                    value={form.values.address}
                    error={form.errors.address}
                    aria-invalid={Boolean(form.errors.address)}
                    onChange={(e) =>
                        form.setField('address', e.currentTarget.value)
                    }
                />

                <MultiSelectField
                    label="Sở trường / Kỹ năng Phụng sự"
                    data={VOLUNTEER_SKILL_OPTIONS}
                    value={form.values.volunteer_skills}
                    error={form.errors.volunteer_skills}
                    aria-invalid={Boolean(form.errors.volunteer_skills)}
                    onChange={(val) => form.setField('volunteer_skills', val)}
                />

                <div className="flex justify-end">
                    <ClientButton
                        type="submit"
                        variant="primary"
                        loading={form.isSubmitting}
                    >
                        Lưu thay đổi Hồ sơ
                    </ClientButton>
                </div>
            </form>
        </SectionCard>
    );
}
