import { n as FlashNotifications, r as SectionCard, t as LanguageSwitcher } from "./LanguageSwitcher-BjQO-oJJ.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { ActionIcon, AppShell, Avatar, Breadcrumbs, Burger, Container, Group, Image, Menu, Modal, NavLink, ScrollArea, Stack, Text, Title, Tooltip } from "@mantine/core";
import { useEffect, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { IconActivity, IconAlertTriangle, IconArrowLeft, IconArrowRight, IconArticle, IconBell, IconBook, IconBuilding, IconCalendarEvent, IconCash, IconCategory, IconCheck, IconChevronDown, IconClock, IconDashboard, IconEye, IconEyeOff, IconFileText, IconFlower, IconFolder, IconHeart, IconId, IconList, IconLogout, IconMail, IconMaximize, IconMenu2, IconMessageCircle, IconMinimize, IconNews, IconPencil, IconPhoto, IconPlus, IconPray, IconRefresh, IconSearch, IconSend, IconSettings, IconShield, IconShieldCheck, IconSunMoon, IconTrash, IconUser, IconUsers } from "@tabler/icons-react";
import { useDisclosure } from "@mantine/hooks";
// resources/js/shared/ui/icons/mapping/index.ts
var iconMap = {
	article: IconArticle,
	calendarEvent: IconCalendarEvent,
	eye: IconEye,
	flower: IconFlower,
	folder: IconFolder,
	heart: IconHeart,
	mail: IconMail,
	messageCircle: IconMessageCircle,
	photo: IconPhoto,
	refresh: IconRefresh,
	settings: IconSettings,
	user: IconUser,
	users: IconUsers,
	abbot: IconId,
	clock: IconClock,
	arrowRight: IconArrowRight,
	book: IconBook,
	activity: IconActivity,
	arrowLeft: IconArrowLeft,
	send: IconSend,
	pencil: IconPencil,
	trash: IconTrash,
	category: IconCategory,
	eyeOff: IconEyeOff,
	plus: IconPlus,
	alertTriangle: IconAlertTriangle
};
// resources/js/shared/ui/icons/Icon.tsx
var Icon = ({ name, size = 20, stroke = 2, ...props }) => {
	const IconComponent = iconMap[name];
	if (!IconComponent) return null;
	return /* @__PURE__ */ jsx(IconComponent, {
		size,
		stroke,
		"aria-hidden": props["aria-label"] ? void 0 : true,
		...props
	});
};
Icon.displayName = "Icon";
// resources/js/shared/layouts/admin/AdminHeader.tsx
function AdminHeader({ admin, title, mobileOpened, onToggleMobile }) {
	const { locale, localeOptions, translations } = usePage().props;
	const username = admin.user?.username ?? translations.admin.common.administrator;
	const initials = username.slice(0, 2).toLocaleUpperCase(locale);
	const [opened, { open, close }] = useDisclosure(false);
	const [isFullscreen, setIsFullscreen] = useState(false);
	useEffect(() => {
		const handleFullscreenChange = () => {
			setIsFullscreen(Boolean(document.fullscreenElement));
		};
		document.addEventListener("fullscreenchange", handleFullscreenChange);
		return () => {
			document.removeEventListener("fullscreenchange", handleFullscreenChange);
		};
	}, []);
	const toggleFullscreen = async () => {
		try {
			if (document.fullscreenElement) await document.exitFullscreen();
			else await document.documentElement.requestFullscreen();
		} catch (error) {
			console.error("Unable to toggle fullscreen:", error);
		}
	};
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs(Group, {
		h: "100%",
		px: {
			base: "sm",
			md: "lg"
		},
		gap: "sm",
		wrap: "nowrap",
		justify: "space-between",
		children: [/* @__PURE__ */ jsxs(Group, {
			gap: "sm",
			wrap: "nowrap",
			flex: "0 0 auto",
			children: [/* @__PURE__ */ jsx(Burger, {
				opened: mobileOpened,
				onClick: onToggleMobile,
				hiddenFrom: "md",
				size: "sm",
				"aria-label": translations.admin.header.open_navigation
			}), /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				wrap: "nowrap",
				onClick: () => router.visit(admin.routes.dashboard),
				className: "cursor-pointer",
				children: [/* @__PURE__ */ jsx(Image, {
					src: "/images/logo.svg",
					alt: "NMS Logo",
					w: 36,
					h: 36,
					fit: "contain"
				}), /* @__PURE__ */ jsxs("div", {
					className: "min-w-0",
					children: [/* @__PURE__ */ jsx(Text, {
						fw: 700,
						size: "sm",
						children: "NMS"
					}), /* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						visibleFrom: "sm",
						truncate: true,
						children: title
					})]
				})]
			})]
		}), /* @__PURE__ */ jsxs(Group, {
			gap: "xs",
			wrap: "nowrap",
			flex: "1 1 0",
			justify: "flex-end",
			miw: 0,
			children: [
				/* @__PURE__ */ jsx("div", {
					className: "min-w-0 flex-1",
					style: { maxWidth: 420 },
					children: /* @__PURE__ */ jsx("div", {
						className: "hidden sm:block",
						children: /* @__PURE__ */ jsx(TextField, {
							leftSection: /* @__PURE__ */ jsx(IconSearch, { size: 16 }),
							placeholder: translations.admin.header.search,
							type: "search"
						})
					})
				}),
				/* @__PURE__ */ jsx(LanguageSwitcher, {
					locale,
					options: localeOptions,
					switchUrl: admin.routes.localeSwitch,
					label: translations.admin.header.language
				}),
				/* @__PURE__ */ jsx(Tooltip, {
					label: isFullscreen ? "Exit Fullscreen" : "Enter Fullscreen",
					position: "bottom",
					withArrow: true,
					children: /* @__PURE__ */ jsx(ActionIcon, {
						variant: "default",
						"aria-label": isFullscreen ? "Exit Fullscreen" : "Enter Fullscreen",
						size: "lg",
						flex: "0 0 auto",
						onClick: toggleFullscreen,
						children: isFullscreen ? /* @__PURE__ */ jsx(IconMinimize, { size: 18 }) : /* @__PURE__ */ jsx(IconMaximize, { size: 18 })
					})
				}),
				/* @__PURE__ */ jsxs(Menu, {
					position: "bottom-end",
					width: 200,
					trigger: "hover",
					withinPortal: true,
					children: [/* @__PURE__ */ jsx(Menu.Target, { children: /* @__PURE__ */ jsx(AppButton, {
						variant: "default",
						p: 6,
						children: /* @__PURE__ */ jsxs(Group, {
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
									lineClamp: 1,
									children: username
								}),
								/* @__PURE__ */ jsx(IconChevronDown, { size: 14 })
							]
						})
					}) }), /* @__PURE__ */ jsxs(Menu.Dropdown, { children: [
						admin.user?.email && /* @__PURE__ */ jsx(Menu.Label, { children: admin.user.username }),
						/* @__PURE__ */ jsx(Menu.Item, {
							leftSection: /* @__PURE__ */ jsx(IconSettings, { size: 16 }),
							onClick: () => router.post(admin.routes.settings),
							children: translations.admin.header.settings
						}),
						/* @__PURE__ */ jsx(Menu.Item, {
							leftSection: /* @__PURE__ */ jsx(IconSunMoon, { size: 16 }),
							onClick: () => router.post(admin.routes.appearance),
							children: translations.admin.header.appearance
						}),
						/* @__PURE__ */ jsx(Menu.Item, {
							leftSection: /* @__PURE__ */ jsx(IconShieldCheck, { size: 16 }),
							onClick: () => router.post(admin.routes.security),
							children: translations.admin.header.security
						}),
						/* @__PURE__ */ jsx(Menu.Item, {
							color: "red",
							leftSection: /* @__PURE__ */ jsx(IconLogout, { size: 16 }),
							onClick: open,
							children: translations.admin.header.logout
						})
					] })]
				})
			]
		})]
	}), /* @__PURE__ */ jsxs(Modal, {
		opened,
		onClose: close,
		title: "Logout",
		centered: true,
		children: ["Are you sure you want to logout? You will be redirected to the login page.", /* @__PURE__ */ jsxs(Group, {
			mt: "lg",
			justify: "flex-end",
			children: [/* @__PURE__ */ jsx(AppButton, {
				onClick: close,
				variant: "default",
				children: "Cancel"
			}), /* @__PURE__ */ jsx(AppButton, {
				onClick: () => router.post(admin.routes.logout),
				color: "red",
				children: "Delete"
			})]
		})]
	})] });
}
// resources/js/shared/layouts/admin/AdminSidebar.tsx
var navigationIcons = {
	activity: IconActivity,
	bell: IconBell,
	book: IconBook,
	building: IconBuilding,
	calendar: IconCalendarEvent,
	cash: IconCash,
	check: IconCheck,
	dashboard: IconDashboard,
	file: IconFileText,
	folder: IconFolder,
	heart: IconHeart,
	list: IconList,
	mail: IconMail,
	media: IconPhoto,
	menu: IconMenu2,
	news: IconNews,
	plus: IconPlus,
	retreat: IconPray,
	settings: IconSettings,
	shield: IconShield,
	users: IconUsers
};
var navLinkStyles = { root: { borderRadius: "var(--mantine-radius-md)" } };
function isNavigationItemActive(item) {
	return item.active || "children" in item && item.children.some(isNavigationItemActive);
}
function AdminSidebar({ onNavigate }) {
	const { admin } = usePage().props;
	const handleNavigate = (url) => {
		onNavigate();
		router.visit(url);
	};
	return /* @__PURE__ */ jsx(Stack, {
		h: "100%",
		children: /* @__PURE__ */ jsx(ScrollArea, {
			className: "min-h-0 flex-1",
			offsetScrollbars: true,
			type: "auto",
			children: /* @__PURE__ */ jsx(Stack, {
				gap: "md",
				py: "xs",
				children: admin.navigation.map((group) => /* @__PURE__ */ jsxs(Stack, {
					gap: 4,
					children: [/* @__PURE__ */ jsx(Text, {
						size: "xs",
						fw: 700,
						c: "dimmed",
						tt: "uppercase",
						px: "sm",
						py: 4,
						className: "tracking-wider",
						children: group.label
					}), group.items.map((item) => {
						const Icon = navigationIcons[item.icon];
						if ("children" in item) return /* @__PURE__ */ jsx(NavLink, {
							label: item.label,
							leftSection: /* @__PURE__ */ jsx(Icon, { size: 18 }),
							active: isNavigationItemActive(item),
							defaultOpened: item.active,
							childrenOffset: 24,
							styles: navLinkStyles,
							children: item.children.map((child) => {
								const ChildIcon = navigationIcons[child.icon];
								return /* @__PURE__ */ jsx(NavLink, {
									label: child.label,
									leftSection: /* @__PURE__ */ jsx(ChildIcon, { size: 16 }),
									active: child.active,
									onClick: () => handleNavigate(child.href),
									styles: navLinkStyles
								}, child.label);
							})
						}, item.label);
						return /* @__PURE__ */ jsx(NavLink, {
							label: item.label,
							leftSection: /* @__PURE__ */ jsx(Icon, { size: 18 }),
							active: item.active,
							onClick: () => handleNavigate(item.href),
							styles: navLinkStyles
						}, item.label);
					})]
				}, group.label))
			})
		})
	});
}
// resources/js/shared/layouts/admin/AdminLayout.tsx
var FOOTER_HEIGHT = 40;
function AdminLayout({ title, children }) {
	const [mobileOpened, { close, toggle }] = useDisclosure();
	const { admin } = usePage().props;
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Head, { title }), /* @__PURE__ */ jsxs(AppShell, {
		header: { height: 68 },
		footer: { height: FOOTER_HEIGHT },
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
				children: /* @__PURE__ */ jsx(AdminSidebar, { onNavigate: close })
			}),
			/* @__PURE__ */ jsx(AppShell.Main, { children: /* @__PURE__ */ jsxs(Container, {
				fluid: true,
				className: "pb-16",
				children: [/* @__PURE__ */ jsx(FlashNotifications, {}), children]
			}) }),
			/* @__PURE__ */ jsx(AppShell.Footer, { children: /* @__PURE__ */ jsx(Container, {
				fluid: true,
				h: FOOTER_HEIGHT,
				className: "flex items-center justify-center",
				children: /* @__PURE__ */ jsxs("span", {
					className: "text-sm text-slate-500",
					children: [
						"© ",
						(/* @__PURE__ */ new Date()).getFullYear(),
						" NMS. All rights reserved."
					]
				})
			}) })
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
	return /* @__PURE__ */ jsxs(Fragment, { children: [breadcrumbs.length > 0 && /* @__PURE__ */ jsx(PageBreadcrumbs, { items: breadcrumbs }), /* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsx(Stack, {
		gap: "sm",
		children: /* @__PURE__ */ jsxs(Group, {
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
		})
	}) })] });
}
export { AdminLayout as n, Icon as r, PageHeader as t };

//# sourceMappingURL=PageHeader-j1BkaPNM.js.map