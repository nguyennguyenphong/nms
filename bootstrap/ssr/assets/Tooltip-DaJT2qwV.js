import { Tooltip } from "@mantine/core";
import { jsx } from "react/jsx-runtime";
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
export { AppTooltip as t };

//# sourceMappingURL=Tooltip-DaJT2qwV.js.map