import { AppShell, Avatar, Badge, Breadcrumbs, Burger, Center, Container, Group, Menu, NavLink, Paper, Progress, ScrollArea, SimpleGrid, Skeleton, Stack, Table, Text, ThemeIcon, Title, UnstyledButton } from "@mantine/core";
import { IconActivity, IconArticle, IconCalendarEvent, IconChevronDown, IconDashboard, IconEye, IconInbox, IconLogout, IconMessageCircle, IconNews, IconPhoto, IconPray, IconUsers, IconUsersGroup, IconYoga } from "@tabler/icons-react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { useDisclosure } from "@mantine/hooks";
import { n as FlashNotifications, t as LanguageSwitcher } from "./LanguageSwitcher-CIHTRlKx.js";
// resources/js/features/admin/dashboard/components/CategorySummaryCard.tsx
var numberFormat$3 = new Intl.NumberFormat("vi-VN");
function CategorySummaryCard({ categories }) {
	return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "lg",
		p: "lg",
		className: "bg-white",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
				order: 4,
				children: "Phân bổ tin tức"
			}), /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				mt: 4,
				children: "Số lượng theo danh mục"
			})] }), categories.length > 0 ? categories.slice(0, 5).map((category) => /* @__PURE__ */ jsxs(Stack, {
				gap: 6,
				children: [/* @__PURE__ */ jsxs("div", {
					className: "flex items-center justify-between gap-3",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "sm",
						lineClamp: 1,
						children: category.name
					}), /* @__PURE__ */ jsx(Text, {
						size: "sm",
						fw: 600,
						className: "shrink-0 tabular-nums",
						children: numberFormat$3.format(category.count)
					})]
				}), /* @__PURE__ */ jsx(Progress, {
					value: category.percent,
					color: "blue",
					size: "sm",
					radius: "xl"
				})]
			}, category.name)) : /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				ta: "center",
				py: "md",
				children: "Chưa có dữ liệu danh mục."
			})]
		})
	});
}
// resources/js/features/admin/dashboard/components/MetricCard.tsx
function MetricCard({ label, value, detail, color, icon: Icon }) {
	return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "lg",
		p: "lg",
		className: "h-full bg-white",
		children: /* @__PURE__ */ jsxs(Group, {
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
					size: 22,
					stroke: 1.8
				})
			})]
		})
	});
}
// resources/js/features/admin/dashboard/components/PopularNewsCard.tsx
var numberFormat$2 = new Intl.NumberFormat("vi-VN");
function PopularNewsCard({ items }) {
	return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "lg",
		p: "lg",
		className: "bg-white",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
				order: 4,
				children: "Tin được quan tâm"
			}), /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				mt: 4,
				children: "Xếp theo lượt xem"
			})] }), items.length > 0 ? items.slice(0, 5).map((item, index) => /* @__PURE__ */ jsxs(Group, {
				align: "flex-start",
				wrap: "nowrap",
				children: [
					/* @__PURE__ */ jsx(Text, {
						size: "sm",
						fw: 700,
						c: "dimmed",
						w: 20,
						children: index + 1
					}),
					/* @__PURE__ */ jsxs(Stack, {
						gap: 3,
						className: "min-w-0 flex-1",
						children: [/* @__PURE__ */ jsx(Text, {
							size: "sm",
							fw: 600,
							lineClamp: 2,
							children: item.title
						}), /* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							children: item.category
						})]
					}),
					/* @__PURE__ */ jsxs(Group, {
						gap: 4,
						wrap: "nowrap",
						children: [/* @__PURE__ */ jsx(IconEye, { size: 14 }), /* @__PURE__ */ jsx(Text, {
							size: "xs",
							className: "tabular-nums",
							children: numberFormat$2.format(item.views)
						})]
					})
				]
			}, item.id)) : /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				ta: "center",
				py: "md",
				children: "Chưa có dữ liệu lượt xem."
			})]
		})
	});
}
// resources/js/features/admin/dashboard/components/RecentActivityCard.tsx
function RecentActivityCard({ items }) {
	return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "lg",
		p: "lg",
		className: "bg-white",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
				order: 4,
				children: "Hoạt động gần đây"
			}), /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				mt: 4,
				children: "Các cập nhật mới nhất trong hệ thống"
			})] }), items.length > 0 ? items.slice(0, 6).map((item, index) => /* @__PURE__ */ jsxs(Group, {
				align: "flex-start",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(Avatar, {
					color: "blue",
					variant: "light",
					radius: "xl",
					size: "sm",
					children: /* @__PURE__ */ jsx(IconActivity, { size: 15 })
				}), /* @__PURE__ */ jsxs(Stack, {
					gap: 2,
					className: "min-w-0 flex-1",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "sm",
						lineClamp: 2,
						children: item.title
					}), /* @__PURE__ */ jsxs(Text, {
						size: "xs",
						c: "dimmed",
						children: [
							item.userName,
							" · ",
							item.timeAgo
						]
					})]
				})]
			}, `${item.type}-${item.timeAgo}-${index}`)) : /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				ta: "center",
				py: "md",
				children: "Chưa có hoạt động nào."
			})]
		})
	});
}
// resources/js/shared/ui/feedback/EmptyState.tsx
function EmptyState({ title, description, icon = /* @__PURE__ */ jsx(IconInbox, { size: 22 }) }) {
	return /* @__PURE__ */ jsx(Center, {
		py: "xl",
		px: "md",
		children: /* @__PURE__ */ jsxs(Stack, {
			align: "center",
			gap: "xs",
			maw: 360,
			children: [
				/* @__PURE__ */ jsx(ThemeIcon, {
					size: 48,
					radius: "xl",
					variant: "light",
					color: "gray",
					children: icon
				}),
				/* @__PURE__ */ jsx(Title, {
					order: 5,
					ta: "center",
					children: title
				}),
				description && /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					ta: "center",
					children: description
				})
			]
		})
	});
}
// resources/js/shared/ui/data-display/DataTable.tsx
function DataTable({ columns, rows, getRowKey, emptyTitle, emptyDescription, isLoading = false, minWidth = 640 }) {
	if (isLoading) return /* @__PURE__ */ jsx("div", {
		className: "space-y-4 p-4",
		"aria-label": "Đang tải dữ liệu",
		children: Array.from({ length: 4 }, (_, index) => /* @__PURE__ */ jsx(Skeleton, {
			height: 36,
			radius: "sm"
		}, index))
	});
	if (rows.length === 0) return /* @__PURE__ */ jsx(EmptyState, {
		title: emptyTitle,
		description: emptyDescription
	});
	return /* @__PURE__ */ jsx(ScrollArea, { children: /* @__PURE__ */ jsxs(Table, {
		miw: minWidth,
		verticalSpacing: "sm",
		highlightOnHover: true,
		children: [/* @__PURE__ */ jsx(Table.Thead, { children: /* @__PURE__ */ jsx(Table.Tr, { children: columns.map((column) => /* @__PURE__ */ jsx(Table.Th, {
			ta: column.align ?? "left",
			children: column.label
		}, column.key)) }) }), /* @__PURE__ */ jsx(Table.Tbody, { children: rows.map((row) => /* @__PURE__ */ jsx(Table.Tr, { children: columns.map((column) => /* @__PURE__ */ jsx(Table.Td, {
			ta: column.align ?? "left",
			children: column.render(row)
		}, column.key)) }, getRowKey(row))) })]
	}) });
}
// resources/js/features/admin/dashboard/components/RecentNewsTable.tsx
var numberFormat$1 = new Intl.NumberFormat("vi-VN");
function getStatus(status) {
	switch (status.toLowerCase()) {
		case "published": return {
			label: "Đã xuất bản",
			color: "green"
		};
		case "draft": return {
			label: "Bản nháp",
			color: "gray"
		};
		case "pending": return {
			label: "Chờ duyệt",
			color: "yellow"
		};
		default: return {
			label: status,
			color: "blue"
		};
	}
}
function formatDate$1(value) {
	return value ? new Date(value).toLocaleDateString("vi-VN") : "—";
}
var columns = [
	{
		key: "title",
		label: "Tiêu đề",
		render: (item) => /* @__PURE__ */ jsxs(Stack, {
			gap: 2,
			children: [/* @__PURE__ */ jsx(Text, {
				size: "sm",
				fw: 600,
				lineClamp: 1,
				children: item.title
			}), /* @__PURE__ */ jsx(Text, {
				size: "xs",
				c: "dimmed",
				children: item.category
			})]
		})
	},
	{
		key: "author",
		label: "Tác giả",
		render: (item) => /* @__PURE__ */ jsx(Text, {
			size: "sm",
			children: item.author
		})
	},
	{
		key: "status",
		label: "Trạng thái",
		render: (item) => {
			const status = getStatus(item.status);
			return /* @__PURE__ */ jsx(Badge, {
				color: status.color,
				variant: "light",
				children: status.label
			});
		}
	},
	{
		key: "views",
		label: "Lượt xem",
		align: "right",
		render: (item) => /* @__PURE__ */ jsx(Text, {
			size: "sm",
			className: "tabular-nums",
			children: numberFormat$1.format(item.views)
		})
	},
	{
		key: "createdAt",
		label: "Ngày tạo",
		render: (item) => /* @__PURE__ */ jsx(Text, {
			size: "sm",
			c: "dimmed",
			children: formatDate$1(item.createdAt)
		})
	}
];
function RecentNewsTable({ items }) {
	return /* @__PURE__ */ jsxs(Paper, {
		withBorder: true,
		radius: "lg",
		className: "overflow-hidden bg-white",
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: 4,
			p: "lg",
			children: [/* @__PURE__ */ jsx(Title, {
				order: 4,
				children: "Tin tức gần đây"
			}), /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				children: "Nội dung mới được cập nhật trong hệ thống"
			})]
		}), /* @__PURE__ */ jsx(DataTable, {
			columns,
			rows: items,
			getRowKey: (item) => item.id,
			emptyTitle: "Chưa có tin tức để hiển thị.",
			minWidth: 680
		})]
	});
}
// resources/js/features/admin/dashboard/components/RegistrationSummaryCard.tsx
function RegistrationSummaryCard({ summary }) {
	return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "lg",
		p: "lg",
		className: "bg-white",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
					order: 4,
					children: "Tài khoản cộng đồng"
				}), /* @__PURE__ */ jsxs(Text, {
					size: "sm",
					c: "dimmed",
					mt: 4,
					children: [summary.total_users.toLocaleString("vi-VN"), " tài khoản đã đăng ký"]
				})] }),
				/* @__PURE__ */ jsxs("div", {
					className: "flex items-center justify-between gap-3",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "sm",
						c: "dimmed",
						children: "Đăng ký tuần này"
					}), /* @__PURE__ */ jsx(Text, {
						size: "sm",
						fw: 700,
						children: summary.this_week.toLocaleString("vi-VN")
					})]
				}),
				/* @__PURE__ */ jsxs("div", {
					className: "flex items-center justify-between gap-3",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "sm",
						c: "dimmed",
						children: "Đăng ký tháng này"
					}), /* @__PURE__ */ jsx(Text, {
						size: "sm",
						fw: 700,
						children: summary.this_month.toLocaleString("vi-VN")
					})]
				}),
				/* @__PURE__ */ jsxs(Stack, {
					gap: 5,
					children: [/* @__PURE__ */ jsxs("div", {
						className: "flex justify-between gap-3",
						children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							children: "Tài khoản hoạt động"
						}), /* @__PURE__ */ jsxs(Text, {
							size: "xs",
							fw: 600,
							children: [summary.active_rate, "%"]
						})]
					}), /* @__PURE__ */ jsx(Progress, {
						value: summary.active_rate,
						color: "teal",
						size: "sm",
						radius: "xl"
					})]
				}),
				/* @__PURE__ */ jsxs(Stack, {
					gap: 5,
					children: [/* @__PURE__ */ jsxs("div", {
						className: "flex justify-between gap-3",
						children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							children: "Đã xác thực email"
						}), /* @__PURE__ */ jsxs(Text, {
							size: "xs",
							fw: 600,
							children: [summary.verified_rate, "%"]
						})]
					}), /* @__PURE__ */ jsx(Progress, {
						value: summary.verified_rate,
						color: "blue",
						size: "sm",
						radius: "xl"
					})]
				})
			]
		})
	});
}
// resources/js/features/admin/dashboard/components/UpcomingScheduleCard.tsx
function formatDate(value) {
	const date = new Date(value);
	return Number.isNaN(date.getTime()) ? value : date.toLocaleString("vi-VN", {
		dateStyle: "medium",
		timeStyle: "short"
	});
}
function UpcomingScheduleCard({ items }) {
	return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "lg",
		p: "lg",
		className: "bg-white",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
				order: 4,
				children: "Lịch hoạt động"
			}), /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				mt: 4,
				children: "Sự kiện và khóa tu đã lên lịch"
			})] }), items.length > 0 ? items.slice(0, 5).map((item) => /* @__PURE__ */ jsxs(Group, {
				align: "flex-start",
				wrap: "nowrap",
				children: [/* @__PURE__ */ jsx(IconCalendarEvent, {
					size: 18,
					className: "mt-1 shrink-0 text-blue-600"
				}), /* @__PURE__ */ jsxs(Stack, {
					gap: 4,
					className: "min-w-0 flex-1",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "sm",
						fw: 600,
						lineClamp: 2,
						children: item.title
					}), /* @__PURE__ */ jsx(Badge, {
						variant: "light",
						color: "gray",
						w: "fit-content",
						children: formatDate(item.start)
					})]
				})]
			}, item.id)) : /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				ta: "center",
				py: "md",
				children: "Chưa có sự kiện hoặc khóa tu."
			})]
		})
	});
}
// resources/js/shared/layouts/admin/AdminHeader.tsx
function AdminHeader({ admin, title, mobileOpened, onToggleMobile }) {
	const { locale, localeOptions, translations } = usePage().props;
	const username = admin.user?.username ?? translations.admin.common.administrator;
	const initials = username.slice(0, 2).toLocaleUpperCase(locale);
	return /* @__PURE__ */ jsxs(Group, {
		h: "100%",
		px: {
			base: "sm",
			md: "lg"
		},
		justify: "space-between",
		wrap: "nowrap",
		children: [/* @__PURE__ */ jsxs(Group, {
			gap: "md",
			wrap: "nowrap",
			children: [/* @__PURE__ */ jsx(Burger, {
				opened: mobileOpened,
				onClick: onToggleMobile,
				hiddenFrom: "md",
				size: "sm",
				"aria-label": translations.admin.header.open_navigation
			}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
				fw: 700,
				size: "sm",
				children: "NMS"
			}), /* @__PURE__ */ jsx(Text, {
				size: "xs",
				c: "dimmed",
				visibleFrom: "sm",
				children: title
			})] })]
		}), /* @__PURE__ */ jsxs(Group, {
			gap: "xs",
			wrap: "nowrap",
			children: [/* @__PURE__ */ jsx(LanguageSwitcher, {
				locale,
				options: localeOptions,
				switchUrl: admin.routes.localeSwitch,
				label: translations.admin.header.language
			}), /* @__PURE__ */ jsxs(Menu, {
				position: "bottom-end",
				shadow: "md",
				width: 220,
				children: [/* @__PURE__ */ jsx(Menu.Target, { children: /* @__PURE__ */ jsx(UnstyledButton, { children: /* @__PURE__ */ jsxs(Group, {
					gap: "xs",
					wrap: "nowrap",
					children: [
						/* @__PURE__ */ jsx(Avatar, {
							color: "blue",
							radius: "xl",
							size: 34,
							children: initials
						}),
						/* @__PURE__ */ jsx(Text, {
							size: "sm",
							fw: 600,
							visibleFrom: "sm",
							children: username
						}),
						/* @__PURE__ */ jsx(IconChevronDown, { size: 14 })
					]
				}) }) }), /* @__PURE__ */ jsxs(Menu.Dropdown, { children: [admin.user?.email && /* @__PURE__ */ jsx(Menu.Label, { children: admin.user.email }), /* @__PURE__ */ jsx(Menu.Item, {
					color: "red",
					leftSection: /* @__PURE__ */ jsx(IconLogout, { size: 16 }),
					onClick: () => router.post(admin.routes.logout),
					children: translations.admin.header.logout
				})] })]
			})]
		})]
	});
}
// resources/js/shared/layouts/admin/AdminSidebar.tsx
function AdminSidebar({ onNavigate }) {
	const { admin, translations } = usePage().props;
	const currentPath = usePage().url.split("?")[0];
	const isActive = (href) => {
		return currentPath === new URL(href, "http://localhost").pathname;
	};
	return /* @__PURE__ */ jsxs(Stack, {
		h: "100%",
		justify: "space-between",
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "xs",
			children: [
				/* @__PURE__ */ jsx(Text, {
					size: "xs",
					fw: 700,
					c: "dimmed",
					tt: "uppercase",
					px: "sm",
					py: "xs",
					children: translations.admin.navigation.workspace
				}),
				/* @__PURE__ */ jsx(NavLink, {
					component: Link,
					href: admin.routes.dashboard,
					prefetch: true,
					label: translations.admin.navigation.overview,
					leftSection: /* @__PURE__ */ jsx(IconDashboard, { size: 18 }),
					active: isActive(admin.routes.dashboard),
					onClick: onNavigate
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xs",
					fw: 700,
					c: "dimmed",
					tt: "uppercase",
					px: "sm",
					pt: "lg",
					pb: "xs",
					children: translations.admin.navigation.content_management
				}),
				/* @__PURE__ */ jsx(NavLink, {
					label: translations.admin.navigation.news,
					leftSection: /* @__PURE__ */ jsx(IconNews, { size: 18 }),
					description: translations.admin.navigation.converting,
					disabled: true
				}),
				/* @__PURE__ */ jsx(NavLink, {
					label: translations.admin.navigation.events,
					leftSection: /* @__PURE__ */ jsx(IconCalendarEvent, { size: 18 }),
					description: translations.admin.navigation.converting,
					disabled: true
				}),
				/* @__PURE__ */ jsx(NavLink, {
					label: translations.admin.navigation.retreats,
					leftSection: /* @__PURE__ */ jsx(IconPray, { size: 18 }),
					description: translations.admin.navigation.converting,
					disabled: true
				})
			]
		}), /* @__PURE__ */ jsx(ThemeIcon, {
			variant: "light",
			color: "teal",
			size: "xl",
			radius: "md",
			children: /* @__PURE__ */ jsx(IconPray, { size: 21 })
		})]
	});
}
// resources/js/shared/layouts/admin/AdminLayout.tsx
function AdminLayout({ title, children }) {
	const [mobileOpened, { close, toggle }] = useDisclosure();
	const { admin } = usePage().props;
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Head, { title }), /* @__PURE__ */ jsxs(AppShell, {
		header: { height: 68 },
		navbar: {
			width: 270,
			breakpoint: "md",
			collapsed: { mobile: !mobileOpened }
		},
		padding: {
			base: "sm",
			md: "lg"
		},
		children: [
			/* @__PURE__ */ jsx(AppShell.Header, { children: /* @__PURE__ */ jsx(AdminHeader, {
				admin,
				title,
				mobileOpened,
				onToggleMobile: toggle
			}) }),
			/* @__PURE__ */ jsx(AppShell.Navbar, {
				p: "md",
				className: "border-r border-slate-200 bg-white",
				children: /* @__PURE__ */ jsx(AdminSidebar, { onNavigate: close })
			}),
			/* @__PURE__ */ jsx(AppShell.Main, {
				className: "min-h-screen bg-slate-50",
				children: /* @__PURE__ */ jsxs(Container, {
					size: "xl",
					py: {
						base: "md",
						md: "xl"
					},
					children: [/* @__PURE__ */ jsx(FlashNotifications, {}), children]
				})
			})
		]
	})] });
}
// resources/js/shared/ui/navigation/PageBreadcrumbs.tsx
function PageBreadcrumbs({ items }) {
	return /* @__PURE__ */ jsx(Breadcrumbs, {
		separator: "›",
		"aria-label": "Đường dẫn trang",
		children: items.map((item, index) => item.href && index < items.length - 1 ? /* @__PURE__ */ jsx(Link, {
			href: item.href,
			className: "text-sm text-slate-500 transition hover:text-blue-700",
			children: item.label
		}, `${item.label}-${index}`) : /* @__PURE__ */ jsx(Text, {
			size: "sm",
			c: index === items.length - 1 ? "dark" : "dimmed",
			fw: index === items.length - 1 ? 600 : 400,
			children: item.label
		}, `${item.label}-${index}`))
	});
}
// resources/js/shared/ui/navigation/PageHeader.tsx
function PageHeader({ title, description, breadcrumbs = [], actions }) {
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		children: [breadcrumbs.length > 0 && /* @__PURE__ */ jsx(PageBreadcrumbs, { items: breadcrumbs }), /* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "flex-end",
			wrap: "wrap",
			gap: "md",
			children: [/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
				order: 2,
				children: title
			}), description && /* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				mt: 5,
				children: description
			})] }), actions && /* @__PURE__ */ jsx(Group, {
				gap: "sm",
				children: actions
			})]
		})]
	});
}
// resources/js/features/admin/dashboard/pages/DashboardPage.tsx
var numberFormat = new Intl.NumberFormat("vi-VN");
function Dashboard({ dashboard, recentNews, topNews, categoryStats, recentActivities, calendarEvents, userRegistrationData }) {
	const communityCount = dashboard.totalBuddhists + dashboard.totalMonastics;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: "Tổng quan",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "xl",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: "Tổng quan",
					description: "Theo dõi nội dung, độc giả và hoạt động mới nhất.",
					breadcrumbs: [{ label: "Quản trị" }, { label: "Tổng quan" }]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						xs: 2,
						lg: 4
					},
					spacing: "md",
					children: [
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Tổng số tin",
							value: numberFormat.format(dashboard.totalNews),
							detail: `${numberFormat.format(dashboard.publishedNewsCount)} đã xuất bản · ${numberFormat.format(dashboard.draftNewsCount)} bản nháp`,
							color: "blue",
							icon: IconArticle
						}),
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Lượt xem",
							value: numberFormat.format(dashboard.totalNewsViews),
							detail: `Trung bình ${numberFormat.format(dashboard.averageViews)} lượt / tin`,
							color: "violet",
							icon: IconEye
						}),
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Cộng đồng",
							value: numberFormat.format(communityCount),
							detail: `${numberFormat.format(dashboard.totalBuddhists)} Phật tử · ${numberFormat.format(dashboard.totalMonastics)} Tăng chúng`,
							color: "teal",
							icon: IconUsers
						}),
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Bình luận chờ duyệt",
							value: numberFormat.format(dashboard.pendingCommentsCount),
							detail: `${numberFormat.format(dashboard.totalComments)} bình luận tổng cộng`,
							color: "orange",
							icon: IconMessageCircle
						}),
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Sự kiện",
							value: numberFormat.format(dashboard.totalEvents),
							detail: "Sự kiện Phật sự",
							color: "cyan",
							icon: IconCalendarEvent
						}),
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Khóa tu",
							value: numberFormat.format(dashboard.totalRetreats),
							detail: "Chương trình tu học",
							color: "grape",
							icon: IconYoga
						}),
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Độc giả đăng ký",
							value: numberFormat.format(dashboard.totalSubscribers),
							detail: "Đang nhận bản tin",
							color: "teal",
							icon: IconUsersGroup
						}),
						/* @__PURE__ */ jsx(MetricCard, {
							label: "Thư viện ảnh",
							value: numberFormat.format(dashboard.totalMedia),
							detail: "Tài nguyên truyền thông",
							color: "pink",
							icon: IconPhoto
						})
					]
				}),
				/* @__PURE__ */ jsxs("div", {
					className: "grid gap-6 xl:grid-cols-[minmax(0,1.7fr)_minmax(300px,1fr)]",
					children: [/* @__PURE__ */ jsx(RecentNewsTable, { items: recentNews }), /* @__PURE__ */ jsxs(Stack, {
						gap: "md",
						children: [/* @__PURE__ */ jsx(CategorySummaryCard, { categories: categoryStats }), /* @__PURE__ */ jsx(RecentActivityCard, { items: recentActivities })]
					})]
				}),
				/* @__PURE__ */ jsxs("div", {
					className: "grid gap-6 lg:grid-cols-2 2xl:grid-cols-3",
					children: [
						/* @__PURE__ */ jsx(PopularNewsCard, { items: topNews }),
						/* @__PURE__ */ jsx(UpcomingScheduleCard, { items: calendarEvents }),
						/* @__PURE__ */ jsx(RegistrationSummaryCard, { summary: userRegistrationData.summary })
					]
				})
			]
		})
	});
}
export { Dashboard as default };

//# sourceMappingURL=dashboard-DadK9TRt.js.map