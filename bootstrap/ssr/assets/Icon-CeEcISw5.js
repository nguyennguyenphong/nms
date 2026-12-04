import { IconActivity, IconAlertTriangle, IconAlignCenter, IconAlignJustified, IconAlignLeft, IconAlignRight, IconArrowBackUp, IconArrowForwardUp, IconArrowLeft, IconArrowRight, IconArrowUp, IconArticle, IconAt, IconBlockquote, IconBold, IconBook, IconCalendarEvent, IconCategory, IconCheck, IconCheckbox, IconCircleX, IconClearFormatting, IconClock, IconCode, IconColumnInsertLeft, IconColumnInsertRight, IconColumnRemove, IconColumns, IconEye, IconEyeOff, IconFileText, IconFileTypePdf, IconFlower, IconFolder, IconGitPullRequest, IconHeart, IconHighlight, IconId, IconInfoCircle, IconItalic, IconLayoutSidebarRightCollapse, IconLineHeight, IconLink, IconList, IconListNumbers, IconMail, IconMath, IconMaximize, IconMessageCircle, IconMinus, IconMoodSmile, IconPaperclip, IconPencil, IconPhoto, IconPilcrow, IconPlus, IconRefresh, IconRowInsertBottom, IconRowInsertTop, IconRowRemove, IconSend, IconSettings, IconStrikethrough, IconSubscript, IconSuperscript, IconTable, IconTableRow, IconTrash, IconTypography, IconUnderline, IconUser, IconUsers, IconVideo, IconVolume } from "@tabler/icons-react";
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
	fileText: IconFileText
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

//# sourceMappingURL=Icon-CeEcISw5.js.map