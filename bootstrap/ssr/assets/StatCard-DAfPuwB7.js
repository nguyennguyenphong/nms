import { a as SectionCard } from "./LanguageSwitcher-BmUIK2rO.js";
import { n as useButtonLoading } from "./AppButton-BB_1XIsg.js";
import { ActionIcon, Badge, Group, Skeleton, Stack, Text, ThemeIcon } from "@mantine/core";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/actions/AppActionIcon.tsx
function AppActionIcon({ children, type = "button", loading = false, ...props }) {
	const { isLoading, buttonAttributes } = useButtonLoading({ loading });
	return /* @__PURE__ */ jsx(ActionIcon, {
		type,
		radius: "md",
		size: "md",
		...props,
		...buttonAttributes,
		loading: isLoading,
		children
	});
}
// resources/js/shared/ui/data-display/StatusBadge.tsx
var statusColors = {
	active: "green",
	approved: "green",
	draft: "gray",
	error: "red",
	inactive: "gray",
	pending: "yellow",
	published: "blue",
	rejected: "red"
};
var defaultLabels = {
	active: "Đang hoạt động",
	approved: "Đã duyệt",
	draft: "Bản nháp",
	inactive: "Ngừng hoạt động",
	pending: "Chờ xử lý",
	published: "Đã xuất bản",
	rejected: "Từ chối"
};
function StatusBadge({ status, labels = defaultLabels, ...props }) {
	const key = status.toLocaleLowerCase("en-US");
	return /* @__PURE__ */ jsx(Badge, {
		color: statusColors[key] ?? "gray",
		variant: "light",
		...props,
		children: labels[key] ?? status
	});
}
// resources/js/shared/ui/data-display/StatCard.tsx
function formatValue(value, locale, options) {
	if (typeof value === "string") return value;
	return new Intl.NumberFormat(locale, options).format(value);
}
function StatCard({ label, value, color = "blue", icon, locale, numberFormatOptions, description, trend, loading = false, iconSize = 42, iconVariant = "light", cardProps, children }) {
	const formattedValue = formatValue(value, locale ?? "vi-VN", numberFormatOptions);
	return /* @__PURE__ */ jsxs(SectionCard, {
		...cardProps,
		children: [/* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "center",
			wrap: "nowrap",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				miw: 0,
				flex: 1,
				children: [
					/* @__PURE__ */ jsx(Text, {
						size: "sm",
						c: "dimmed",
						lineClamp: 1,
						children: label
					}),
					loading ? /* @__PURE__ */ jsx(Skeleton, {
						height: 30,
						width: "60%",
						radius: "sm"
					}) : /* @__PURE__ */ jsx(Text, {
						size: "xl",
						fw: 700,
						className: "tabular-nums",
						lineClamp: 1,
						children: formattedValue
					}),
					description && !loading && /* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						children: description
					}),
					trend && !loading && trend
				]
			}), icon && /* @__PURE__ */ jsx(ThemeIcon, {
				size: iconSize,
				radius: "md",
				variant: iconVariant,
				color,
				flex: "none",
				children: icon
			})]
		}), children]
	});
}
export { StatusBadge as n, AppActionIcon as r, StatCard as t };

//# sourceMappingURL=StatCard-DAfPuwB7.js.map