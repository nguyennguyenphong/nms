import { Alert } from "@mantine/core";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/ui/feedback/FeedbackAlert.tsx
function FeedbackAlert({ children, ...props }) {
	return /* @__PURE__ */ jsx(Alert, {
		variant: "light",
		radius: "md",
		...props,
		children
	});
}
export { FeedbackAlert as t };

//# sourceMappingURL=FeedbackAlert-C_p5mOAW.js.map