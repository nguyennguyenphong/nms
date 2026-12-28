import { Head } from '@inertiajs/react';
import clsx from 'clsx';
import { lazy, useState } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientAvatar,
    ClientBadge,
    ClientButton,
    ClientCard,
} from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_BUDDHIST_PROFILE } from '@/features/user/data/mockPortalData';
import type { ClientBuddhistProfile } from '@/features/user/types';
import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';
import LazySection from '@/shared/ui/feedback/LazySection';
import { Icon } from '@/shared/ui/icons/Icon';
import type { IconName } from '@/shared/ui/icons/types';

const LazyAccountProfileTab = lazy(
    () => import('@/pages/user/account/components/AccountProfileTab'),
);
const LazyAccountRefugeCardTab = lazy(
    () => import('@/pages/user/account/components/AccountRefugeCardTab'),
);
const LazyAccountRetreatsTab = lazy(
    () => import('@/pages/user/account/components/AccountRetreatsTab'),
);
const LazyAccountDonationsTab = lazy(
    () => import('@/pages/user/account/components/AccountDonationsTab'),
);
const LazyAccountAssignmentsTab = lazy(
    () => import('@/pages/user/account/components/AccountAssignmentsTab'),
);
const LazyAccountSecurityTab = lazy(
    () => import('@/pages/user/account/components/AccountSecurityTab'),
);
const LazyAccountCommentsTab = lazy(
    () => import('@/pages/user/account/components/AccountCommentsTab'),
);
const LazyAccountFavoritesTab = lazy(
    () => import('@/pages/user/account/components/AccountFavoritesTab'),
);

const ACCOUNT_TABS: Array<{ id: string; label: string; icon: IconName }> = [
    { id: 'thong-tin-ca-nhan', label: 'Thông tin Cá nhân', icon: 'user' },
    {
        id: 'the-chung-nhan-quy-y',
        label: 'Điệp Quy y',
        icon: 'certificate',
    },
    {
        id: 'khoa-tu-da-dang-ky',
        label: 'Khóa tu Đã đăng ký',
        icon: 'calendarEvent',
    },
    { id: 'lich-su-cung-duong', label: 'Lịch sử Cúng dường', icon: 'cash' },
    { id: 'hoat-dong-phung-su', label: 'Lịch Phụng sự', icon: 'users' },
    { id: 'cac-y-kien-cua-toi', label: 'Các ý kiến của tôi', icon: 'messageCircle' },
    { id: 'bai-viet-yeu-thich', label: 'Bài lưu yêu thích', icon: 'heart' },
    {
        id: 'mat-khau-bao-mat',
        label: 'Mật khẩu & Bảo mật',
        icon: 'shieldCheck',
    },
];

export function AccountView() {
    const { params, setIsAuthenticated, navigate } = useClientNavigation();
    const [selectedTab, setSelectedTab] = useState<string | null>(null);
    const activeTab = selectedTab ?? params.tab ?? 'thong-tin-ca-nhan';
    const [profile, setProfile] = useState<ClientBuddhistProfile>(
        MOCK_BUDDHIST_PROFILE,
    );

    const renderTabPanel = () => {
        switch (activeTab) {
            case 'the-chung-nhan-quy-y':
                return <LazyAccountRefugeCardTab profile={profile} />;
            case 'khoa-tu-da-dang-ky':
                return <LazyAccountRetreatsTab />;
            case 'lich-su-cung-duong':
                return <LazyAccountDonationsTab />;
            case 'hoat-dong-phung-su':
                return <LazyAccountAssignmentsTab />;
            case 'cac-y-kien-cua-toi':
                return <LazyAccountCommentsTab />;
            case 'bai-viet-yeu-thich':
                return <LazyAccountFavoritesTab />;
            case 'mat-khau-bao-mat':
                return <LazyAccountSecurityTab />;
            default:
                return (
                    <LazyAccountProfileTab
                        profile={profile}
                        onChange={setProfile}
                    />
                );
        }
    };

    return (
        <>
            <Head title="Tài khoản Phật tử" />

            <ClientContainer>
                <div className="space-y-6">
                    {/* Profile Header */}
                    <ClientCard
                        padding="lg"
                        className="border-amber-200 bg-gradient-to-r from-amber-50/80 via-white to-stone-50"
                    >
                        <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div className="flex items-center gap-4">
                                <ClientAvatar size={64}>DT</ClientAvatar>
                                <div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <h1 className="text-lg font-bold text-stone-900 sm:text-xl">
                                            {profile.full_name}
                                        </h1>
                                        <ClientBadge tone="amber" variant="filled">
                                            Pháp danh: {profile.dharma_name}
                                        </ClientBadge>
                                    </div>
                                    <p className="mt-1 text-xs text-stone-500">
                                        {profile.email} · {profile.phone} · Mã Quy y:{' '}
                                        {profile.refuge_certificate_number}
                                    </p>
                                </div>
                            </div>

                            <ClientButton
                                variant="outline"
                                size="xs"
                                className="border-red-200 text-red-700 hover:bg-red-50"
                                leftIcon={<Icon name="logout" size={14} />}
                                onClick={() => {
                                    setIsAuthenticated(false);
                                    navigate('login');
                                }}
                            >
                                Đăng xuất
                            </ClientButton>
                        </div>
                    </ClientCard>

                    {/* Pure Tailwind Accessible Tab Bar */}
                    <div
                        role="tablist"
                        aria-label="Danh mục tài khoản Phật tử"
                        className="flex flex-wrap gap-2"
                    >
                        {ACCOUNT_TABS.map((tab) => {
                            const isSelected = activeTab === tab.id;
                            return (
                                <button
                                    key={tab.id}
                                    type="button"
                                    role="tab"
                                    aria-selected={isSelected}
                                    onClick={() => setSelectedTab(tab.id)}
                                    className={clsx(
                                        'inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition',
                                        isSelected
                                            ? 'bg-[#7c2d12] text-white shadow-xs'
                                            : 'border border-stone-200 bg-white text-stone-700 hover:border-[#7c2d12]/40 hover:text-[#7c2d12]',
                                    )}
                                >
                                    <Icon name={tab.icon} size={15} />
                                    <span>{tab.label}</span>
                                </button>
                            );
                        })}
                    </div>

                    <LazySection height={360}>{renderTabPanel()}</LazySection>
                </div>
            </ClientContainer>
        </>
    );
}

export default function AccountPage() {
    return (
        <ClientPortalShell initialRoute="account">
            <AccountView />
        </ClientPortalShell>
    );
}
