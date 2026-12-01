import { SimpleGrid, Stack } from '@mantine/core';
import {
    IconArticle,
    IconCalendarEvent,
    IconEye,
    IconMessageCircle,
    IconPhoto,
    IconUsers,
    IconUsersGroup,
    IconYoga,
} from '@tabler/icons-react';

import CategorySummaryCard from '@/features/admin/dashboard/components/CategorySummaryCard';
import MetricCard from '@/features/admin/dashboard/components/MetricCard';
import PopularNewsCard from '@/features/admin/dashboard/components/PopularNewsCard';
import RecentActivityCard from '@/features/admin/dashboard/components/RecentActivityCard';
import RecentNewsTable from '@/features/admin/dashboard/components/RecentNewsTable';
import RegistrationSummaryCard from '@/features/admin/dashboard/components/RegistrationSummaryCard';
import UpcomingScheduleCard from '@/features/admin/dashboard/components/UpcomingScheduleCard';
import type { DashboardProps } from '@/features/admin/dashboard/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const numberFormat = new Intl.NumberFormat('vi-VN');

export default function Dashboard({
    dashboard,
    recentNews,
    topNews,
    categoryStats,
    recentActivities,
    calendarEvents,
    userRegistrationData,
}: DashboardProps) {
    const communityCount = dashboard.totalBuddhists + dashboard.totalMonastics;

    return (
        <AdminLayout
            title="Tổng quan"
        >
            <Stack gap="xl">
                <PageHeader
                    title="Tổng quan"
                    description="Theo dõi nội dung, độc giả và hoạt động mới nhất."
                    breadcrumbs={[
                        { label: 'Quản trị' },
                        { label: 'Tổng quan' },
                    ]}
                />

                <SimpleGrid cols={{ base: 1, xs: 2, lg: 4 }} spacing="md">
                    <MetricCard
                        label="Tổng số tin"
                        value={numberFormat.format(dashboard.totalNews)}
                        detail={`${numberFormat.format(dashboard.publishedNewsCount)} đã xuất bản · ${numberFormat.format(dashboard.draftNewsCount)} bản nháp`}
                        color="blue"
                        icon={IconArticle}
                    />
                    <MetricCard
                        label="Lượt xem"
                        value={numberFormat.format(dashboard.totalNewsViews)}
                        detail={`Trung bình ${numberFormat.format(dashboard.averageViews)} lượt / tin`}
                        color="violet"
                        icon={IconEye}
                    />
                    <MetricCard
                        label="Cộng đồng"
                        value={numberFormat.format(communityCount)}
                        detail={`${numberFormat.format(dashboard.totalBuddhists)} Phật tử · ${numberFormat.format(dashboard.totalMonastics)} Tăng chúng`}
                        color="teal"
                        icon={IconUsers}
                    />
                    <MetricCard
                        label="Bình luận chờ duyệt"
                        value={numberFormat.format(dashboard.pendingCommentsCount)}
                        detail={`${numberFormat.format(dashboard.totalComments)} bình luận tổng cộng`}
                        color="orange"
                        icon={IconMessageCircle}
                    />
                    <MetricCard
                        label="Sự kiện"
                        value={numberFormat.format(dashboard.totalEvents)}
                        detail="Sự kiện Phật sự"
                        color="cyan"
                        icon={IconCalendarEvent}
                    />
                    <MetricCard
                        label="Khóa tu"
                        value={numberFormat.format(dashboard.totalRetreats)}
                        detail="Chương trình tu học"
                        color="grape"
                        icon={IconYoga}
                    />
                    <MetricCard
                        label="Độc giả đăng ký"
                        value={numberFormat.format(dashboard.totalSubscribers)}
                        detail="Đang nhận bản tin"
                        color="teal"
                        icon={IconUsersGroup}
                    />
                    <MetricCard
                        label="Thư viện ảnh"
                        value={numberFormat.format(dashboard.totalMedia)}
                        detail="Tài nguyên truyền thông"
                        color="pink"
                        icon={IconPhoto}
                    />
                </SimpleGrid>

                <div className="grid gap-6 xl:grid-cols-[minmax(0,1.7fr)_minmax(300px,1fr)]">
                    <RecentNewsTable items={recentNews} />
                    <Stack gap="md">
                        <CategorySummaryCard categories={categoryStats} />
                        <RecentActivityCard items={recentActivities} />
                    </Stack>
                </div>

                <div className="grid gap-6 lg:grid-cols-2 2xl:grid-cols-3">
                    <PopularNewsCard items={topNews} />
                    <UpcomingScheduleCard items={calendarEvents} />
                    <RegistrationSummaryCard summary={userRegistrationData.summary} />
                </div>
            </Stack>
        </AdminLayout>
    );
}
