import { Button, SimpleGrid, Stack } from '@mantine/core';
import { router } from '@inertiajs/react';
import { useState, lazy } from 'react';

import type { DashboardProps } from '@/features/admin/dashboard/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { Icon } from "@/shared/ui/icons/Icon";

const numberFormat = new Intl.NumberFormat('vi-VN');

const MetricCard = lazy(() => import('@/features/admin/dashboard/components/MetricCard'));
const MemberRatioCard = lazy(() => import('@/features/admin/dashboard/components/MemberRatioCard'));
const QuickActionsModal = lazy(() => import('@/features/admin/dashboard/components/QuickActionsModal'));
const RecentActivityCard = lazy(() => import('@/features/admin/dashboard/components/RecentActivityCard'));
const TopNewsTable = lazy(() => import('@/features/admin/dashboard/components/TopNewsTable'));
const UserRegistrationChart = lazy(() => import('@/features/admin/dashboard/components/UserRegistrationChart'));

export default function Dashboard({
    dashboard,
    topNews,
    recentActivities,
    activityLogUrl,
    quickActions,
    userRegistrationData,
}: DashboardProps) {
    const [quickActionsOpened, setQuickActionsOpened] = useState(false);

    return (
        <AdminLayout title="Tổng quan">
            <Stack>
                <PageHeader
                    title="Tổng quan"
                    description="Tổng quan nội dung, thống kê hoạt động và tình trạng hệ thống."
                    breadcrumbs={[
                        { label: 'Quản trị' },
                        { label: 'Tổng quan' },
                    ]}
                    actions={
                        <>
                            <Button
                                aria-label="Truy cập nhanh"
                                leftSection={<Icon name="settings" size={17} />}
                                onClick={() => setQuickActionsOpened(true)}
                                variant="light"
                            >
                                <span className="hidden sm:inline">Truy cập nhanh</span>
                            </Button>
                            <Button
                                aria-label="Tải lại dashboard"
                                color="yellow"
                                leftSection={<Icon name="refresh" size={17} />}
                                onClick={() => router.reload()}
                                variant="light"
                            >
                                <span className="hidden sm:inline">Tải lại</span>
                            </Button>
                        </>
                    }
                />

                <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
                    <MetricCard
                        label="Bài viết Phật sự"
                        value={numberFormat.format(dashboard.totalNews)}
                        detail={`${numberFormat.format(dashboard.publishedNewsCount)} đã đăng · ${numberFormat.format(dashboard.draftNewsCount)} nháp`}
                        color="blue"
                        icon="article"
                    />
                    <MetricCard
                        label="Lượt đọc toàn trang"
                        value={numberFormat.format(dashboard.totalNewsViews)}
                        detail={`~${numberFormat.format(dashboard.averageViews)} lượt / bài viết`}
                        color="cyan"
                        icon="eye"
                    />
                    <MetricCard
                        label="Bình luận độc giả"
                        value={numberFormat.format(dashboard.totalComments)}
                        detail={`${numberFormat.format(dashboard.pendingCommentsCount)} chờ duyệt · ${numberFormat.format(dashboard.totalShares)} chia sẻ`}
                        color="yellow"
                        icon="messageCircle"
                    />
                    <MetricCard
                        label="Chuyên mục tin"
                        value={numberFormat.format(dashboard.totalCategories)}
                        detail="Chủ đề tin tức Phật sự"
                        color="gray"
                        icon="folder"
                    />
                    <MetricCard
                        label="Tổng Phật tử"
                        value={numberFormat.format(dashboard.totalBuddhists)}
                        detail="Danh sách đã quy y"
                        color="blue"
                        icon="users"
                    />
                    <MetricCard
                        label="Tăng chúng"
                        value={numberFormat.format(dashboard.totalMonastics)}
                        detail="Ban Trị sự & thường trú"
                        color="green"
                        icon="user"
                    />
                    <MetricCard
                        label="Sự kiện & khóa tu"
                        value={`${numberFormat.format(dashboard.totalEvents)} / ${numberFormat.format(dashboard.totalRetreats)}`}
                        detail="Sự kiện / khóa tu đang quản lý"
                        color="yellow"
                        icon="calendarEvent"
                    />
                    <MetricCard
                        label="Đăng ký nhận tin"
                        value={numberFormat.format(dashboard.totalSubscribers)}
                        detail="Độc giả theo dõi"
                        color="cyan"
                        icon="mail"
                    />
                    <MetricCard
                        label="Kho tư liệu media"
                        value={numberFormat.format(dashboard.totalMedia)}
                        detail="Hình ảnh, video & pháp âm"
                        color="blue"
                        icon="photo"
                    />
                    <MetricCard
                        label="Tình nguyện viên"
                        value={numberFormat.format(dashboard.totalVolunteerTeams)}
                        detail="Ban hộ trì & công quả"
                        color="red"
                        icon="heart"
                    />
                    <MetricCard
                        label="Cầu an & cầu siêu"
                        value={numberFormat.format(dashboard.totalPrayerRequests)}
                        detail="Phiếu đăng ký trực tuyến"
                        color="yellow"
                        icon="flower"
                    />
                    <MetricCard
                        label="Bài vị hương linh"
                        value={numberFormat.format(dashboard.totalMemorialTablets)}
                        detail="Đang thờ tự tại chùa"
                        color="gray"
                        icon="article"
                    />
                </SimpleGrid>

                <UserRegistrationChart
                    chart={userRegistrationData.chart}
                    summary={userRegistrationData.summary}
                />

                <div className="grid gap-6 xl:grid-cols-2">
                    <MemberRatioCard
                        buddhists={dashboard.totalBuddhists}
                        monastics={dashboard.totalMonastics}
                        volunteers={dashboard.totalVolunteerTeams}
                        subscribers={dashboard.totalSubscribers}
                    />
                    <RecentActivityCard
                        items={recentActivities}
                        viewAllUrl={activityLogUrl}
                    />
                </div>

                <TopNewsTable items={topNews} />
            </Stack>
            <QuickActionsModal
                actions={quickActions}
                opened={quickActionsOpened}
                onClose={() => setQuickActionsOpened(false)}
            />
        </AdminLayout>
    );
}
