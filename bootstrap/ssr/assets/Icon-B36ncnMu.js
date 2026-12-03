import { IconActivity, IconAlertTriangle, IconArrowLeft, IconArrowRight, IconArrowUp, IconArticle, IconBook, IconCalendarEvent, IconCategory, IconCircleX, IconClock, IconEye, IconEyeOff, IconFlower, IconFolder, IconHeart, IconId, IconLink, IconMail, IconMessageCircle, IconPencil, IconPhoto, IconPlus, IconRefresh, IconSend, IconSettings, IconTrash, IconUser, IconUsers } from "@tabler/icons-react";
import { jsx } from "react/jsx-runtime";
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
	link: IconLink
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
export { Icon as t };

//# sourceMappingURL=Icon-B36ncnMu.js.map