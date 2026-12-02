import { Button } from "@mantine/core";
import { useContext, useId } from "react";
import { t as InertiaLoadingButtonContext } from "../ssr.js";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/ui/actions/AppButton.tsx
function AppButton({ children, type = "button", loading = false, ...props }) {
	const buttonId = useId();
	const activeButtonId = useContext(InertiaLoadingButtonContext);
	return /* @__PURE__ */ jsx(Button, {
		type,
		radius: "md",
		size: "sm",
		...props,
		"data-inertia-button-id": buttonId,
		loading: loading || activeButtonId === buttonId,
		children
	});
}
export { AppButton as t };

//# sourceMappingURL=AppButton-Daf4RrJd.js.map