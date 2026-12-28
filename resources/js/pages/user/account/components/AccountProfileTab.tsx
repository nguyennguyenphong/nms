import { notifications } from '@mantine/notifications';
import type { SyntheticEvent } from 'react';

import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_GENDER_OPTIONS } from '@/features/user/data/mockPortalData';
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
    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        notifications.show({
            title: 'Cập nhật Hồ sơ Thành công',
            message: 'Thông tin Phật tử của quý vị đã được lưu.',
            color: 'teal',
        });
    };

    return (
        <SectionCard
            title="Hồ sơ Phật tử"
            description="Thông tin cá nhân đồng bộ với hệ thống quản lý Phật tử Tự viện."
        >
            <form onSubmit={handleSubmit} className="space-y-4">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <TextField
                        label="Họ và tên (Thế danh)"
                        required
                        value={profile.full_name}
                        onChange={(e) =>
                            onChange({
                                ...profile,
                                full_name: e.currentTarget.value,
                            })
                        }
                    />
                    <TextField
                        label="Pháp danh"
                        value={profile.dharma_name}
                        onChange={(e) =>
                            onChange({
                                ...profile,
                                dharma_name: e.currentTarget.value,
                            })
                        }
                    />
                </div>

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <SelectField
                        label="Giới tính"
                        value={profile.gender}
                        onChange={(v) =>
                            onChange({
                                ...profile,
                                gender: (v as 'male' | 'female') ?? 'female',
                            })
                        }
                        data={MOCK_GENDER_OPTIONS}
                    />
                    <TextField
                        label="Số điện thoại"
                        value={profile.phone}
                        onChange={(e) =>
                            onChange({
                                ...profile,
                                phone: e.currentTarget.value,
                            })
                        }
                    />
                    <TextField
                        label="Nghề nghiệp"
                        value={profile.occupation}
                        onChange={(e) =>
                            onChange({
                                ...profile,
                                occupation: e.currentTarget.value,
                            })
                        }
                    />
                </div>

                <TextareaField
                    label="Địa chỉ liên hệ"
                    minRows={2}
                    value={profile.address}
                    onChange={(e) =>
                        onChange({
                            ...profile,
                            address: e.currentTarget.value,
                        })
                    }
                />

                <MultiSelectField
                    label="Sở trường / Kỹ năng Phụng sự"
                    data={VOLUNTEER_SKILL_OPTIONS}
                    value={profile.volunteer_skills}
                    onChange={(val) =>
                        onChange({
                            ...profile,
                            volunteer_skills: val,
                        })
                    }
                />

                <div className="flex justify-end">
                    <ClientButton type="submit" variant="primary">
                        Lưu thay đổi Hồ sơ
                    </ClientButton>
                </div>
            </form>
        </SectionCard>
    );
}
