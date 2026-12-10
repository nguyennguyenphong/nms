import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/PageHeader-DS4L4a9T.js
import { a as AppText, i as AppTitle, o as SectionCard, r as FlashNotifications, s as Icon, t as LanguageSwitcher } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { a as AppText, i as Icon, o as AppTitle, r as FlashNotifications, s as SectionCard, t as LanguageSwitcher } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/PageHeader-BxuSy-wg 2.js
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { ActionIcon, AppShell, Avatar, Breadcrumbs, Burger, Container, Group, Image, Menu, Modal, NavLink, ScrollArea, Stack, Text, Tooltip } from "@mantine/core";
import { useEffect, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { useDisclosure } from "@mantine/hooks";
// resources/js/shared/ui/overlays/Tooltip.tsx
function AppTooltip({ children, label, position = "top", offset = 8, radius = "sm", openDelay = 100, closeDelay = 0, withArrow = true, withinPortal = true, events = {
	hover: true,
	focus: true,
	touch: false
}, ...props }) {
	return /* @__PURE__ */ jsx(Tooltip, {
		label,
		position,
		offset,
		radius,
		openDelay,
		closeDelay,
		withArrow,
		withinPortal,
		events,
		...props,
		children
	});
}
// resources/js/shared/ui/overlays/ConfirmDialog.tsx
function ConfirmDialog({ opened, title, message, confirmLabel = "Xác nhận", cancelLabel = "Hủy", loading = false, onConfirm, onClose }) {
	return /* @__PURE__ */ jsx(Modal, {
		opened,
		onClose,
		title,
		centered: true,
		size: "sm",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				children: message
			}), /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				children: [/* @__PURE__ */ jsx(AppButton, {
					variant: "default",
					onClick: onClose,
					disabled: loading,
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "circleX",
						size: 16
					}),
					children: cancelLabel
				}), /* @__PURE__ */ jsx(AppButton, {
					color: "red",
					onClick: onConfirm,
					loading,
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "trash",
						size: 16
					}),
					children: confirmLabel
				})]
			})]
		})
	});
}
// resources/js/shared/layouts/admin/AdminHeader.tsx
function AdminHeader({ admin, title, mobileOpened, onToggleMobile }) {
	const { t } = useTranslation();
	const { locale, localeOptions } = usePage().props;
	const username = admin.user?.username ?? t("layout.header.admin");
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
			base: 16,
			sm: 20,
			lg: 28,
			xl: 32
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
				"aria-label": t("layout.header.toggleSidebar")
			}), /* @__PURE__ */ jsxs(Group, {
				gap: "xs",
				wrap: "nowrap",
				onClick: () => router.visit(admin.routes.dashboard),
				className: "cursor-pointer",
				children: [/* @__PURE__ */ jsx(Image, {
					src: "/assets/images/logo.jpg",
					alt: "NMS Logo",
					w: 36,
					h: 36,
					fit: "contain"
				}), /* @__PURE__ */ jsxs("div", {
					className: "min-w-0",
					children: [/* @__PURE__ */ jsx(AppText, {
						fw: 700,
						size: "sm",
						children: "NMS"
					}), /* @__PURE__ */ jsx(AppText, {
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
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "search",
								size: 16
							}),
							placeholder: t("layout.header.searchQuickly"),
							type: "search"
						})
					})
				}),
				/* @__PURE__ */ jsx(LanguageSwitcher, {
					locale,
					options: localeOptions,
					switchUrl: admin.routes.localeSwitch,
					label: t("layout.header.language")
				}),
				/* @__PURE__ */ jsx(AppTooltip, {
					label: isFullscreen ? t("overlay.tooltip.exitFullscreen") : t("overlay.tooltip.enterFullscreen"),
					position: "bottom",
					withArrow: true,
					children: /* @__PURE__ */ jsx(ActionIcon, {
						variant: "default",
						"aria-label": isFullscreen ? t("overlay.tooltip.exitFullscreen") : t("overlay.tooltip.enterFullscreen"),
						size: "lg",
						flex: "0 0 auto",
						onClick: toggleFullscreen,
						children: isFullscreen ? /* @__PURE__ */ jsx(Icon, {
							name: "minimize",
							size: 18
						}) : /* @__PURE__ */ jsx(Icon, {
							name: "maximize",
							size: 18
						})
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
								/* @__PURE__ */ jsx(AppText, {
									size: "sm",
									fw: 600,
									visibleFrom: "sm",
									lineClamp: 1,
									children: username
								}),
								/* @__PURE__ */ jsx(Icon, {
									name: "chevronDown",
									size: 14
								})
							]
						})
					}) }), /* @__PURE__ */ jsxs(Menu.Dropdown, { children: [
						admin.user?.email && /* @__PURE__ */ jsx(Menu.Label, { children: admin.user.username }),
						/* @__PURE__ */ jsx(Menu.Item, {
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "settings",
								size: 16
							}),
							onClick: () => router.post(admin.routes.settings),
							children: t("layout.header.settings")
						}),
						/* @__PURE__ */ jsx(Menu.Item, {
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "sunMoon",
								size: 16
							}),
							onClick: () => router.post(admin.routes.appearance),
							children: t("layout.header.appearance")
						}),
						/* @__PURE__ */ jsx(Menu.Item, {
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "shieldCheck",
								size: 16
							}),
							onClick: () => router.post(admin.routes.security),
							children: t("layout.header.security")
						}),
						/* @__PURE__ */ jsx(Menu.Item, {
							color: "red",
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "logout",
								size: 16
							}),
							onClick: open,
							children: t("layout.header.logout")
						})
					] })]
				})
			]
		})]
	}), /* @__PURE__ */ jsx(ConfirmDialog, {
		opened,
		title: t("overlay.modal.titleLogout"),
		message: t("overlay.modal.messageLogout"),
		onClose: close,
		onConfirm: () => router.post(admin.routes.logout),
		cancelLabel: t("actions.cancel"),
		confirmLabel: t("actions.confirm")
	})] });
}
// resources/js/shared/layouts/admin/AdminSidebar.tsx
var navigationIcons = {
	activity: "activity",
	bell: "bell",
	book: "book",
	building: "building",
	calendar: "calendarEvent",
	cash: "cash",
	check: "check",
	dashboard: "dashboard",
	file: "fileText",
	folder: "folder",
	heart: "heart",
	list: "list",
	mail: "mail",
	media: "photo",
	menu: "menu2",
	news: "news",
	plus: "activity",
	retreat: "pray",
	settings: "settings",
	shield: "shield",
	users: "users"
};
function NavigationIcon({ name, size = 18 }) {
	return /* @__PURE__ */ jsx(Icon, {
		name: navigationIcons[name],
		size
	});
}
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
					children: [/* @__PURE__ */ jsx(AppText, {
						size: "xs",
						fw: 700,
						c: "dimmed",
						tt: "uppercase",
						px: "sm",
						py: 4,
						className: "tracking-wider",
						children: group.label
					}), group.items.map((item) => {
						if ("children" in item) return /* @__PURE__ */ jsx(NavLink, {
							label: item.label,
							leftSection: /* @__PURE__ */ jsx(NavigationIcon, {
								name: item.icon,
								size: 18
							}),
							active: isNavigationItemActive(item),
							defaultOpened: item.active,
							childrenOffset: 24,
							styles: navLinkStyles,
							children: item.children.map((child) => {
								return /* @__PURE__ */ jsx(NavLink, {
									label: child.label,
									leftSection: /* @__PURE__ */ jsx(NavigationIcon, {
										name: child.icon,
										size: 16
									}),
									active: child.active,
									onClick: () => handleNavigate(child.href),
									styles: navLinkStyles
								}, child.label);
							})
						}, item.label);
						return /* @__PURE__ */ jsx(NavLink, {
							label: item.label,
							leftSection: /* @__PURE__ */ jsx(NavigationIcon, {
								name: item.icon,
								size: 18
							}),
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
			children: [/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(AppTitle, {
				order: 2,
				children: title
			}), description && /* @__PURE__ */ jsx(AppText, {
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
export { AppTooltip as i, AdminLayout as n, ConfirmDialog as r, PageHeader as t };

<<<<<<<< HEAD:bootstrap/ssr/assets/PageHeader-DS4L4a9T.js
//# sourceMappingURL=PageHeader-DS4L4a9T.js.map
========
//# sourceMappingURL=PageHeader-BxuSy-wg.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/PageHeader-BxuSy-wg 2.js
