import { Deferred } from "@inertiajs/react";
import { Group, SimpleGrid, Skeleton, Stack, Text, ThemeIcon } from "@mantine/core";
import { Suspense, lazy, useMemo } from "react";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/dashboard/components/MetricCard.tsx
function MetricCard({ label, value, detail, color, icon }) {
	return /* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Group, {
		justify: "space-between",
		align: "flex-start",
		wrap: "nowrap",
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: 6,
			children: [
				/* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					fw: 500,
					children: label
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xl",
					fw: 700,
					className: "tabular-nums",
					children: value
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: detail
				})
			]
		}), /* @__PURE__ */ jsx(ThemeIcon, {
			size: 46,
			radius: "md",
			variant: "light",
			color,
			children: /* @__PURE__ */ jsx(Icon, {
				name: icon,
				size: 22,
				stroke: 1.8
			})
		})]
	}) });
}
// resources/js/features/admin/dashboard/pages/DashboardPage.tsx
var MemberRatioCard = lazy(() => import("./MemberRatioCard-Jlo1rdzK.js"));
var RecentActivityCard = lazy(() => import("./RecentActivityCard-BgGTn5gy.js"));
var TopNewsTable = lazy(() => import("./TopNewsTable-CrWYdozk.js"));
var SiteTrafficChart = lazy(() => import("./SiteTrafficChart-DcdRMBPO.js"));
var UserRegistrationChart = lazy(() => import("./UserRegistrationChart-DP-ZE7gv.js"));
var EmailSubscriberChart = lazy(() => import("./EmailSubscriberChart-CYX3jj79.js"));
function Dashboard({ dashboard, topNews, recentActivities, activityLogUrl, userRegistrationData, emailSubscriberData, siteTrafficData }) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	const metricCards = useMemo(() => [
		{
			key: "news",
			label: t("cards.totalNews"),
			value: numberFormat.format(dashboard.totalNews),
			detail: `${numberFormat.format(dashboard.publishedNewsCount)} ${t("stats.published")} · ${numberFormat.format(dashboard.draftNewsCount)} ${t("stats.draft")}`,
			color: "blue",
			icon: "article"
		},
		{
			key: "views",
			label: t("cards.totalNewsViews"),
			value: numberFormat.format(dashboard.totalNewsViews),
			detail: `~${numberFormat.format(dashboard.averageViews)} ${t("cards.averagePerNews")}`,
			color: "cyan",
			icon: "eye"
		},
		{
			key: "comments",
			label: t("cards.totalComments"),
			value: numberFormat.format(dashboard.totalComments),
			detail: `${numberFormat.format(dashboard.pendingCommentsCount)} ${t("stats.pending")} · ${numberFormat.format(dashboard.totalShares)} ${t("stats.shared")}`,
			color: "yellow",
			icon: "messageCircle"
		},
		{
			key: "categories",
			label: t("cards.totalNewsCategories"),
			value: numberFormat.format(dashboard.totalCategories),
			detail: t("cards.categoriesManaged"),
			color: "gray",
			icon: "folder"
		},
		{
			key: "buddhists",
			label: t("cards.totalBuddhists"),
			value: numberFormat.format(dashboard.totalBuddhists),
			detail: t("cards.listBuddhistTakeRefuge"),
			color: "blue",
			icon: "users"
		},
		{
			key: "monastics",
			label: t("cards.totalMonastics"),
			value: numberFormat.format(dashboard.totalMonastics),
			detail: t("cards.administeringMonastics"),
			color: "green",
			icon: "user"
		},
		{
			key: "events",
			label: t("cards.totalEvents"),
			value: `${numberFormat.format(dashboard.totalEvents)} / ${numberFormat.format(dashboard.totalRetreats)}`,
			detail: t("cards.eventsRetreats"),
			color: "yellow",
			icon: "calendarEvent"
		},
		{
			key: "subscribers",
			label: t("cards.totalSubscribers"),
			value: numberFormat.format(dashboard.totalSubscribers),
			detail: t("cards.subscribersReceiveNotifications"),
			color: "cyan",
			icon: "mail"
		},
		{
			key: "media",
			label: t("cards.totalMedia"),
			value: numberFormat.format(dashboard.totalMedia),
			detail: t("cards.imagesVideosAudios"),
			color: "blue",
			icon: "photo"
		},
		{
			key: "volunteers",
			label: t("cards.totalVolunteerTeams"),
			value: numberFormat.format(dashboard.totalVolunteerTeams),
			detail: t("cards.supportingVolunteers"),
			color: "red",
			icon: "heart"
		},
		{
			key: "prayers",
			label: t("cards.totalPrayerRequests"),
			value: numberFormat.format(dashboard.totalPrayerRequests),
			detail: t("cards.onlineRegistrationForm"),
			color: "yellow",
			icon: "flower"
		},
		{
			key: "tablets",
			label: t("cards.totalMemorialTablets"),
			value: numberFormat.format(dashboard.totalMemorialTablets),
			detail: t("cards.currentlyManagedMemorialTablets"),
			color: "gray",
			icon: "article"
		}
	], [
		dashboard,
		numberFormat,
		t
	]);
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.overview"),
		children: /* @__PURE__ */ jsxs(Stack, { children: [
			/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.dashboardTitle"),
				description: t("pageHeader.dashboardDescription"),
				breadcrumbs: [{ label: t("pageHeader.breadcrumbs.dashboard") }]
			}),
			/* @__PURE__ */ jsx(SimpleGrid, {
				cols: {
					base: 1,
					xs: 2,
					xl: 4
				},
				spacing: "md",
				children: metricCards.map((card) => /* @__PURE__ */ jsx(MetricCard, {
					label: card.label,
					value: card.value,
					detail: card.detail,
					color: card.color,
					icon: card.icon
				}, card.key))
			}),
			/* @__PURE__ */ jsx(Deferred, {
				data: "siteTrafficData",
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					h: 430,
					radius: "md",
					animate: true
				}),
				children: /* @__PURE__ */ jsx(Suspense, {
					fallback: /* @__PURE__ */ jsx(Skeleton, {
						h: 430,
						radius: "md",
						animate: true
					}),
					children: siteTrafficData ? /* @__PURE__ */ jsx(SiteTrafficChart, { data: siteTrafficData }) : null
				})
			}),
			/* @__PURE__ */ jsx(Deferred, {
				data: "userRegistrationData",
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					h: 410,
					radius: "md",
					animate: true
				}),
				children: /* @__PURE__ */ jsx(Suspense, {
					fallback: /* @__PURE__ */ jsx(Skeleton, {
						h: 410,
						radius: "md",
						animate: true
					}),
					children: userRegistrationData ? /* @__PURE__ */ jsx(UserRegistrationChart, {
						chart: userRegistrationData.chart,
						summary: userRegistrationData.summary
					}) : null
				})
			}),
			/* @__PURE__ */ jsx(Deferred, {
				data: "emailSubscriberData",
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					h: 410,
					radius: "md",
					animate: true
				}),
				children: /* @__PURE__ */ jsx(Suspense, {
					fallback: /* @__PURE__ */ jsx(Skeleton, {
						h: 410,
						radius: "md",
						animate: true
					}),
					children: emailSubscriberData ? /* @__PURE__ */ jsx(EmailSubscriberChart, {
						chart: emailSubscriberData.chart,
						summary: emailSubscriberData.summary
					}) : null
				})
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "grid gap-4 xl:grid-cols-2",
				children: [/* @__PURE__ */ jsx(Suspense, {
					fallback: /* @__PURE__ */ jsx(Skeleton, {
						h: 380,
						radius: "md",
						animate: true
					}),
					children: /* @__PURE__ */ jsx(MemberRatioCard, {
						buddhists: dashboard.totalBuddhists,
						monastics: dashboard.totalMonastics,
						volunteers: dashboard.totalVolunteerTeams,
						subscribers: dashboard.totalSubscribers
					})
				}), /* @__PURE__ */ jsx(Deferred, {
					data: "recentActivities",
					fallback: /* @__PURE__ */ jsx(Skeleton, {
						h: 380,
						radius: "md",
						animate: true
					}),
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							h: 380,
							radius: "md",
							animate: true
						}),
						children: recentActivities ? /* @__PURE__ */ jsx(RecentActivityCard, {
							items: recentActivities,
							viewAllUrl: activityLogUrl
						}) : null
					})
				})]
			}),
			/* @__PURE__ */ jsx(Deferred, {
				data: "topNews",
				fallback: /* @__PURE__ */ jsx(Skeleton, {
					h: 360,
					radius: "md",
					animate: true
				}),
				children: /* @__PURE__ */ jsx(Suspense, {
					fallback: /* @__PURE__ */ jsx(Skeleton, {
						h: 360,
						radius: "md",
						animate: true
					}),
					children: topNews ? /* @__PURE__ */ jsx(TopNewsTable, { items: topNews }) : null
				})
			})
		] })
	});
}
export { Dashboard as default };

//# sourceMappingURL=dashboard-CjrpaUTG.js.map