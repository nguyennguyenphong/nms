import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { router, usePage } from "@inertiajs/react";
import { Group, Paper, Select, Skeleton, Stack, Text, Title, createPolymorphicComponent } from "@mantine/core";
import { notifications } from "@mantine/notifications";
import { useEffect, useRef } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
<<<<<<<< HEAD:bootstrap/ssr/assets/LanguageSwitcher-B5jf4w5O.js
import { IconActivity, IconAlertTriangle, IconAlignCenter, IconAlignJustified, IconAlignLeft, IconAlignRight, IconArrowBackUp, IconArrowForwardUp, IconArrowLeft, IconArrowRight, IconArrowUp, IconArticle, IconAt, IconBell, IconBlockquote, IconBold, IconBook, IconBuilding, IconCalendarEvent, IconCash, IconCategory, IconCheck, IconCheckbox, IconChevronDown, IconCircleX, IconClearFormatting, IconClock, IconCloudUpload, IconCode, IconColumnInsertLeft, IconColumnInsertRight, IconColumnRemove, IconColumns, IconDashboard, IconEye, IconEyeOff, IconFile, IconFileCheck, IconFileText, IconFileTypePdf, IconFileX, IconFlower, IconFolder, IconGitPullRequest, IconHeart, IconHighlight, IconId, IconInfoCircle, IconItalic, IconLanguage, IconLayoutSidebarRightCollapse, IconLineHeight, IconLink, IconList, IconListNumbers, IconLockCheck, IconLogout, IconMail, IconMath, IconMaximize, IconMenu2, IconMessageCircle, IconMinimize, IconMinus, IconMoodSmile, IconNews, IconPaperclip, IconPencil, IconPhoto, IconPilcrow, IconPlus, IconPray, IconRefresh, IconRowInsertBottom, IconRowInsertTop, IconRowRemove, IconSearch, IconSend, IconSettings, IconShield, IconShieldCheck, IconStrikethrough, IconSubscript, IconSunMoon, IconSuperscript, IconTable, IconTableRow, IconTrash, IconTypography, IconUnderline, IconUpload, IconUser, IconUsers, IconVideo, IconVolume, IconWorld } from "@tabler/icons-react";
========
import { IconActivity, IconAlertTriangle, IconAlignCenter, IconAlignJustified, IconAlignLeft, IconAlignRight, IconArrowBackUp, IconArrowForwardUp, IconArrowLeft, IconArrowRight, IconArrowUp, IconArticle, IconAt, IconBell, IconBlockquote, IconBold, IconBook, IconBuilding, IconCalendarEvent, IconCash, IconCategory, IconCheck, IconCheckbox, IconChevronDown, IconCircleX, IconClearFormatting, IconClock, IconCloudUpload, IconCode, IconColumnInsertLeft, IconColumnInsertRight, IconColumnRemove, IconColumns, IconDashboard, IconDownload, IconEye, IconEyeOff, IconFile, IconFileCheck, IconFileText, IconFileTypePdf, IconFileX, IconFlower, IconFolder, IconGitPullRequest, IconHeart, IconHighlight, IconId, IconInfoCircle, IconItalic, IconLanguage, IconLayoutSidebarRightCollapse, IconLineHeight, IconLink, IconList, IconListNumbers, IconLockCheck, IconLogout, IconMail, IconMath, IconMaximize, IconMenu2, IconMessageCircle, IconMinimize, IconMinus, IconMoodSmile, IconNews, IconPaperclip, IconPencil, IconPhoto, IconPilcrow, IconPlus, IconPray, IconRefresh, IconRowInsertBottom, IconRowInsertTop, IconRowRemove, IconSearch, IconSend, IconSettings, IconShield, IconShieldCheck, IconStrikethrough, IconSubscript, IconSunMoon, IconSuperscript, IconTable, IconTableRow, IconTrash, IconTypography, IconUnderline, IconUpload, IconUser, IconUsers, IconVideo, IconVolume, IconWorld } from "@tabler/icons-react";
// resources/js/shared/ui/layout/SectionCard.tsx
function SectionCard({ title, description, actions, children, padding = "md", loading = false, skeleton }) {
	return /* @__PURE__ */ jsxs(Paper, {
		withBorder: true,
		radius: "md",
		p: padding,
		className: "bg-white",
		"aria-busy": loading,
		children: [loading && (title || description || actions) ? /* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "flex-start",
			mb: "md",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 6,
				w: "65%",
				children: [/* @__PURE__ */ jsx(Skeleton, {
					height: 18,
					width: "45%"
				}), /* @__PURE__ */ jsx(Skeleton, {
					height: 12,
					width: "75%"
				})]
			}), actions && /* @__PURE__ */ jsx(Skeleton, {
				height: 32,
				width: 88,
				radius: "sm"
			})]
		}) : (title || description || actions) && /* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "flex-start",
			mb: "md",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				children: [title && /* @__PURE__ */ jsx(Title, {
					order: 4,
					children: title
				}), description && /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					children: description
				})]
			}), actions]
		}), loading ? skeleton ?? /* @__PURE__ */ jsxs(Stack, {
			gap: "sm",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx(Skeleton, {
					height: 16,
					width: "70%"
				}),
				/* @__PURE__ */ jsx(Skeleton, { height: 12 }),
				/* @__PURE__ */ jsx(Skeleton, {
					height: 12,
					width: "88%"
				})
			]
		}) : children]
	});
}
// resources/js/shared/ui/typography/AppTitle.tsx
var variantOrders = {
	page: 1,
	section: 2,
	subsection: 3,
	card: 4
};
function AppTitle({ children, variant = "section", order, ...props }) {
	return /* @__PURE__ */ jsx(Title, {
		order: order ?? variantOrders[variant],
		...props,
		children
	});
}
// resources/js/shared/ui/typography/AppText.tsx
var variantStyles = {
	body: {
		size: "sm",
		c: "default"
	},
	secondary: {
		size: "sm",
		c: "dimmed"
	},
	muted: {
		size: "xs",
		c: "dimmed"
	},
	label: {
		size: "sm",
		fw: 500
	},
	caption: {
		size: "xs",
		c: "dimmed"
	},
	overline: {
		size: "xs",
		fw: 700,
		tt: "uppercase"
	},
	success: {
		size: "sm",
		c: "green"
	},
	warning: {
		size: "sm",
		c: "orange"
	},
	danger: {
		size: "sm",
		c: "red"
	},
	info: {
		size: "sm",
		c: "blue"
	}
};
var _AppText = ({ children, variant = "body", size, c, fw, tt, ...props }) => {
	const defaults = variantStyles[variant];
	return /* @__PURE__ */ jsx(Text, {
		size: size ?? defaults.size,
		c: c ?? defaults.c,
		fw: fw ?? defaults.fw,
		tt: tt ?? defaults.tt,
		...props,
		children
	});
};
var AppText = createPolymorphicComponent(_AppText);
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/LanguageSwitcher-D2xrrzH7 2.js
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
	alertTriangle: IconAlertTriangle,
	circleX: IconCircleX,
	arrowUp: IconArrowUp,
	link: IconLink,
	check: IconCheck,
	alignCenter: IconAlignCenter,
	alignJustified: IconAlignJustified,
	alignLeft: IconAlignLeft,
	alignRight: IconAlignRight,
	arrowBackUp: IconArrowBackUp,
	arrowForwardUp: IconArrowForwardUp,
	at: IconAt,
	blockquote: IconBlockquote,
	bold: IconBold,
	checkbox: IconCheckbox,
	clearFormatting: IconClearFormatting,
	code: IconCode,
	fileTypePdf: IconFileTypePdf,
	highlight: IconHighlight,
	italic: IconItalic,
	layoutSidebarRightCollapse: IconLayoutSidebarRightCollapse,
	lineHeight: IconLineHeight,
	list: IconList,
	listNumbers: IconListNumbers,
	math: IconMath,
	minus: IconMinus,
	moodSmile: IconMoodSmile,
	paperclip: IconPaperclip,
	pilcrow: IconPilcrow,
	strikethrough: IconStrikethrough,
	subscript: IconSubscript,
	superscript: IconSuperscript,
	table: IconTable,
	underline: IconUnderline,
	typography: IconTypography,
	video: IconVideo,
	volume: IconVolume,
	infoCircle: IconInfoCircle,
	columnInsertRight: IconColumnInsertRight,
	columnInsertLeft: IconColumnInsertLeft,
	columnRemove: IconColumnRemove,
	rowInsertBottom: IconRowInsertBottom,
	rowInsertTop: IconRowInsertTop,
	rowRemove: IconRowRemove,
	gitPullRequest: IconGitPullRequest,
	tableRow: IconTableRow,
	columns: IconColumns,
	maximize: IconMaximize,
	fileText: IconFileText,
	world: IconWorld,
	bell: IconBell,
	building: IconBuilding,
	cash: IconCash,
	dashboard: IconDashboard,
	menu2: IconMenu2,
	news: IconNews,
	pray: IconPray,
	shield: IconShield,
	chevronDown: IconChevronDown,
	logout: IconLogout,
	sunMoon: IconSunMoon,
	shieldCheck: IconShieldCheck,
	search: IconSearch,
	minimize: IconMinimize,
	lockCheck: IconLockCheck,
	cloudUpload: IconCloudUpload,
	file: IconFile,
	fileCheck: IconFileCheck,
	fileX: IconFileX,
	upload: IconUpload,
	download: IconDownload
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
// resources/js/shared/ui/layout/SectionCard.tsx
function SectionCard({ title, description, actions, children, padding = "md", loading = false, skeleton }) {
	return /* @__PURE__ */ jsxs(Paper, {
		withBorder: true,
		radius: "md",
		p: padding,
		className: "bg-white",
		"aria-busy": loading,
		children: [loading && (title || description || actions) ? /* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "flex-start",
			mb: "md",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 6,
				w: "65%",
				children: [/* @__PURE__ */ jsx(Skeleton, {
					height: 18,
					width: "45%"
				}), /* @__PURE__ */ jsx(Skeleton, {
					height: 12,
					width: "75%"
				})]
			}), actions && /* @__PURE__ */ jsx(Skeleton, {
				height: 32,
				width: 88,
				radius: "sm"
			})]
		}) : (title || description || actions) && /* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "flex-start",
			mb: "md",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				children: [title && /* @__PURE__ */ jsx(Title, {
					order: 4,
					children: title
				}), description && /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					children: description
				})]
			}), actions]
		}), loading ? skeleton ?? /* @__PURE__ */ jsxs(Stack, {
			gap: "sm",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx(Skeleton, {
					height: 16,
					width: "70%"
				}),
				/* @__PURE__ */ jsx(Skeleton, { height: 12 }),
				/* @__PURE__ */ jsx(Skeleton, {
					height: 12,
					width: "88%"
				})
			]
		}) : children]
	});
}
// resources/js/shared/ui/typography/AppText.tsx
var variantStyles = {
	body: {
		size: "sm",
		c: "default"
	},
	secondary: {
		size: "sm",
		c: "dimmed"
	},
	muted: {
		size: "xs",
		c: "dimmed"
	},
	label: {
		size: "sm",
		fw: 500
	},
	caption: {
		size: "xs",
		c: "dimmed"
	},
	overline: {
		size: "xs",
		fw: 700,
		tt: "uppercase"
	},
	success: {
		size: "sm",
		c: "green"
	},
	warning: {
		size: "sm",
		c: "orange"
	},
	danger: {
		size: "sm",
		c: "red"
	},
	info: {
		size: "sm",
		c: "blue"
	}
};
var _AppText = ({ children, variant = "body", size, c, fw, tt, ...props }) => {
	const defaults = variantStyles[variant];
	return /* @__PURE__ */ jsx(Text, {
		size: size ?? defaults.size,
		c: c ?? defaults.c,
		fw: fw ?? defaults.fw,
		tt: tt ?? defaults.tt,
		...props,
		children
	});
};
var AppText = createPolymorphicComponent(_AppText);
// resources/js/shared/ui/typography/AppTitle.tsx
var variantOrders = {
	page: 1,
	section: 2,
	subsection: 3,
	card: 4
};
function AppTitle({ children, variant = "section", order, ...props }) {
	return /* @__PURE__ */ jsx(Title, {
		order: order ?? variantOrders[variant],
		...props,
		children
	});
}
// resources/js/shared/ui/feedback/FlashNotifications.tsx
var notificationColors = {
	danger: "red",
	error: "red",
	info: "blue",
	success: "green",
	warning: "yellow"
};
function FlashNotifications() {
	const { flash } = usePage().props;
	const { t } = useTranslation();
	const lastFlash = useRef(null);
	const successTitle = t("notifications.success");
	const warningTitle = t("notifications.warning");
	const errorTitle = t("notifications.error");
	const infoTitle = t("notifications.info");
	const defaultTitle = t("notifications.default");
	useEffect(() => {
		if (!flash.type || !flash.message) {
			lastFlash.current = null;
			return;
		}
		const flashKey = `${flash.type}:${flash.message}`;
		if (lastFlash.current === flashKey) return;
		lastFlash.current = flashKey;
		const title = flash.type === "success" ? successTitle : flash.type === "warning" ? warningTitle : flash.type === "error" ? errorTitle : flash.type === "info" ? infoTitle : defaultTitle;
		notifications.show({
			title,
			message: flash.message,
			color: notificationColors[flash.type] ?? "blue"
		});
	}, [
		flash.type,
		flash.message,
		successTitle,
		warningTitle,
		errorTitle,
		infoTitle,
		defaultTitle
	]);
}
// resources/js/shared/ui/forms/SelectField.tsx
function SelectField(props) {
	return /* @__PURE__ */ jsx(Select, {
		radius: "md",
		size: "sm",
		...props
	});
}
// resources/js/shared/ui/navigation/LanguageSwitcher.tsx
var LOCALE_FLAGS = {
	vi: "/assets/images/vn.svg",
	zh: "/assets/images/cn.svg",
	en: "/assets/images/uk.svg"
};
function LocaleFlag({ locale }) {
	return /* @__PURE__ */ jsx("img", {
		src: LOCALE_FLAGS[locale],
		alt: locale,
		className: "w-5 h-5 rounded-full object-cover"
	});
}
function LanguageSwitcher({ locale, options, switchUrl, label }) {
	useEffect(() => {
		document.documentElement.lang = locale;
	}, [locale]);
	return /* @__PURE__ */ jsxs(Group, {
		gap: 10,
		wrap: "nowrap",
		children: [
			/* @__PURE__ */ jsx(IconLanguage, {
				"aria-hidden": "true",
				size: 18
			}),
			/* @__PURE__ */ jsx(AppText, {
				size: "sm",
				visibleFrom: "sm",
				children: label
			}),
			/* @__PURE__ */ jsx(SelectField, {
				"aria-label": label,
				allowDeselect: false,
				data: options,
				searchable: false,
				leftSection: /* @__PURE__ */ jsx(LocaleFlag, { locale }),
				leftSectionPointerEvents: "none",
				renderOption: ({ option }) => {
					const selected = options.find((item) => item.value === option.value);
					if (!selected) return option.label;
					return /* @__PURE__ */ jsxs(Group, {
						gap: 8,
						wrap: "nowrap",
						children: [/* @__PURE__ */ jsx(LocaleFlag, { locale: selected.value }), /* @__PURE__ */ jsx("span", { children: option.label })]
					});
				},
				value: locale,
				w: 140,
				onChange: (value) => {
					const selected = options.find((option) => option.value === value);
					if (selected && selected.value !== locale) router.post(switchUrl, { locale: selected.value }, { preserveScroll: true });
				}
			})
		]
	});
}
export { AppText as a, AppTitle as i, SelectField as n, SectionCard as o, FlashNotifications as r, Icon as s, LanguageSwitcher as t };

<<<<<<<< HEAD:bootstrap/ssr/assets/LanguageSwitcher-B5jf4w5O.js
//# sourceMappingURL=LanguageSwitcher-B5jf4w5O.js.map
========
//# sourceMappingURL=LanguageSwitcher-D2xrrzH7.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/LanguageSwitcher-D2xrrzH7 2.js
