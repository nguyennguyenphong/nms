import { SimpleGrid, Stack } from "@mantine/core";
import { lazy } from "react";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-CzB0NSoe.js";
import { c as useTranslation } from "./LanguageSwitcher-Dfh3BNa4.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/pages/DashboardPage.tsx
var numberFormat = new Intl.NumberFormat("vi-VN");
var MetricCard = lazy(() => import("./MetricCard-111nN65r.js"));
var MemberRatioCard = lazy(() => import("./MemberRatioCard-BkzQMG74.js"));
var RecentActivityCard = lazy(() => import("./RecentActivityCard-CELbPOzU.js"));
var TopNewsTable = lazy(() => import("./TopNewsTable-BwDADc5F.js"));
var UserRegistrationChart = lazy(() => import("./UserRegistrationChart-rOv06n_v.js"));
function Dashboard({ dashboard, topNews, recentActivities, activityLogUrl, userRegistrationData }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.overview"),
		children: /* @__PURE__ */ jsxs(Stack, { children: [
			/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.dashboardTitle"),
				description: t("pageHeader.dashboardDescription"),
				breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }]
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
						label: t("cards.totalNews"),
						value: numberFormat.format(dashboard.totalNews),
						detail: `${numberFormat.format(dashboard.publishedNewsCount)} ${t("stats.published")} · ${numberFormat.format(dashboard.draftNewsCount)} ${t("stats.draft")}`,
						color: "blue",
						icon: "article"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalNewsViews"),
						value: numberFormat.format(dashboard.totalNewsViews),
						detail: `~${numberFormat.format(dashboard.averageViews)} ${t("cards.averagePerNews")}`,
						color: "cyan",
						icon: "eye"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalComments"),
						value: numberFormat.format(dashboard.totalComments),
						detail: `${numberFormat.format(dashboard.pendingCommentsCount)} ${t("stats.pending")} · ${numberFormat.format(dashboard.totalShares)} ${t("stats.shared")}`,
						color: "yellow",
						icon: "messageCircle"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalNewsCategories"),
						value: numberFormat.format(dashboard.totalCategories),
						detail: t("cards.categoriesManaged"),
						color: "gray",
						icon: "folder"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalBuddhists"),
						value: numberFormat.format(dashboard.totalBuddhists),
						detail: t("cards.listBuddhistTakeRefuge"),
						color: "blue",
						icon: "users"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalMonastics"),
						value: numberFormat.format(dashboard.totalMonastics),
						detail: t("cards.administeringMonastics"),
						color: "green",
						icon: "user"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalEvents"),
						value: `${numberFormat.format(dashboard.totalEvents)} / ${numberFormat.format(dashboard.totalRetreats)}`,
						detail: t("cards.eventsRetreats"),
						color: "yellow",
						icon: "calendarEvent"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalSubscribers"),
						value: numberFormat.format(dashboard.totalSubscribers),
						detail: t("cards.subscribersReceiveNotifications"),
						color: "cyan",
						icon: "mail"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalMedia"),
						value: numberFormat.format(dashboard.totalMedia),
						detail: t("cards.imagesVideosAudios"),
						color: "blue",
						icon: "photo"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalVolunteerTeams"),
						value: numberFormat.format(dashboard.totalVolunteerTeams),
						detail: t("cards.supportingVolunteers"),
						color: "red",
						icon: "heart"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalPrayerRequests"),
						value: numberFormat.format(dashboard.totalPrayerRequests),
						detail: t("cards.onlineRegistrationForm"),
						color: "yellow",
						icon: "flower"
					}),
					/* @__PURE__ */ jsx(MetricCard, {
						label: t("cards.totalMemorialTablets"),
						value: numberFormat.format(dashboard.totalMemorialTablets),
						detail: t("cards.currentlyManagedMemorialTablets"),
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
				className: "grid gap-4 xl:grid-cols-2",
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
		] })
	});
}
export { Dashboard as default };

//# sourceMappingURL=dashboard-BrnATf2u.js.map