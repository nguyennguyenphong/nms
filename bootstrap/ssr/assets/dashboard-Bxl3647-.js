import { Button, SimpleGrid, Stack } from "@mantine/core";
import { router } from "@inertiajs/react";
import { lazy, useState } from "react";
import { n as AdminLayout, r as Icon, t as PageHeader } from "./PageHeader-j1BkaPNM.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/pages/DashboardPage.tsx
var numberFormat = new Intl.NumberFormat("vi-VN");
var MetricCard = lazy(() => import("./MetricCard-BKxU0k9i.js"));
var MemberRatioCard = lazy(() => import("./MemberRatioCard-BxIyn3PX.js"));
var QuickActionsModal = lazy(() => import("./QuickActionsModal-DZceApp3.js"));
var RecentActivityCard = lazy(() => import("./RecentActivityCard-Bi-3QhQA.js"));
var TopNewsTable = lazy(() => import("./TopNewsTable-BKzSFln5.js"));
var UserRegistrationChart = lazy(() => import("./UserRegistrationChart-IDpf969a.js"));
function Dashboard({ dashboard, topNews, recentActivities, activityLogUrl, quickActions, userRegistrationData }) {
	const [quickActionsOpened, setQuickActionsOpened] = useState(false);
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: "Tổng quan",
		children: [/* @__PURE__ */ jsxs(Stack, { children: [
			/* @__PURE__ */ jsx(PageHeader, {
				title: "Tổng quan",
				description: "Tổng quan nội dung, thống kê hoạt động và tình trạng hệ thống.",
				breadcrumbs: [{ label: "Quản trị" }, { label: "Tổng quan" }],
				actions: /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Button, {
					"aria-label": "Truy cập nhanh",
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "settings",
						size: 17
					}),
					onClick: () => setQuickActionsOpened(true),
					variant: "light",
					children: /* @__PURE__ */ jsx("span", {
						className: "hidden sm:inline",
						children: "Truy cập nhanh"
					})
				}), /* @__PURE__ */ jsx(Button, {
					"aria-label": "Tải lại dashboard",
					color: "yellow",
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "refresh",
						size: 17
					}),
					onClick: () => router.reload(),
					variant: "light",
					children: /* @__PURE__ */ jsx("span", {
						className: "hidden sm:inline",
						children: "Tải lại"
					})
				})] })
			}),
			/* @__PURE__ */ jsxs(SimpleGrid, {
				cols: {
					base: 1,
					xs: 2,
					xl: 4
				},
				spacing: "md",
				children: [
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Bài viết Phật sự",
						value: numberFormat.format(dashboard.totalNews),
						detail: `${numberFormat.format(dashboard.publishedNewsCount)} đã đăng · ${numberFormat.format(dashboard.draftNewsCount)} nháp`,
						color: "blue",
						icon: "article"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Lượt đọc toàn trang",
						value: numberFormat.format(dashboard.totalNewsViews),
						detail: `~${numberFormat.format(dashboard.averageViews)} lượt / bài viết`,
						color: "cyan",
						icon: "eye"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Bình luận độc giả",
						value: numberFormat.format(dashboard.totalComments),
						detail: `${numberFormat.format(dashboard.pendingCommentsCount)} chờ duyệt · ${numberFormat.format(dashboard.totalShares)} chia sẻ`,
						color: "yellow",
						icon: "messageCircle"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Chuyên mục tin",
						value: numberFormat.format(dashboard.totalCategories),
						detail: "Chủ đề tin tức Phật sự",
						color: "gray",
						icon: "folder"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Tổng Phật tử",
						value: numberFormat.format(dashboard.totalBuddhists),
						detail: "Danh sách đã quy y",
						color: "blue",
						icon: "users"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Tăng chúng",
						value: numberFormat.format(dashboard.totalMonastics),
						detail: "Ban Trị sự & thường trú",
						color: "green",
						icon: "user"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Sự kiện & khóa tu",
						value: `${numberFormat.format(dashboard.totalEvents)} / ${numberFormat.format(dashboard.totalRetreats)}`,
						detail: "Sự kiện / khóa tu đang quản lý",
						color: "yellow",
						icon: "calendarEvent"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Đăng ký nhận tin",
						value: numberFormat.format(dashboard.totalSubscribers),
						detail: "Độc giả theo dõi",
						color: "cyan",
						icon: "mail"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Kho tư liệu media",
						value: numberFormat.format(dashboard.totalMedia),
						detail: "Hình ảnh, video & pháp âm",
						color: "blue",
						icon: "photo"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Tình nguyện viên",
						value: numberFormat.format(dashboard.totalVolunteerTeams),
						detail: "Ban hộ trì & công quả",
						color: "red",
						icon: "heart"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Cầu an & cầu siêu",
						value: numberFormat.format(dashboard.totalPrayerRequests),
						detail: "Phiếu đăng ký trực tuyến",
						color: "yellow",
						icon: "flower"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: "Bài vị hương linh",
						value: numberFormat.format(dashboard.totalMemorialTablets),
						detail: "Đang thờ tự tại chùa",
						color: "gray",
						icon: "article"
					})
				]
			}),
			/* @__PURE__ */ jsx(UserRegistrationChart, {
				chart: userRegistrationData.chart,
				summary: userRegistrationData.summary
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "grid gap-6 xl:grid-cols-2",
				children: [/* @__PURE__ */ jsx(MemberRatioCard, {
					buddhists: dashboard.totalBuddhists,
					monastics: dashboard.totalMonastics,
					volunteers: dashboard.totalVolunteerTeams,
					subscribers: dashboard.totalSubscribers
				}), /* @__PURE__ */ jsx(RecentActivityCard, {
					items: recentActivities,
					viewAllUrl: activityLogUrl
				})]
			}),
			/* @__PURE__ */ jsx(TopNewsTable, { items: topNews })
		] }), /* @__PURE__ */ jsx(QuickActionsModal, {
			actions: quickActions,
			opened: quickActionsOpened,
			onClose: () => setQuickActionsOpened(false)
		})]
	});
}
export { Dashboard as default };

//# sourceMappingURL=dashboard-Bxl3647-.js.map