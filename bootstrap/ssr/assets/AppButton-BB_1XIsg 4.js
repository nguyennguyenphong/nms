import { Button } from "@mantine/core";
import { useContext, useId } from "react";
import { t as InertiaLoadingButtonContext } from "../ssr.js";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/hooks/useButtonLoading.ts
function useButtonLoading({ loading = false } = {}) {
	const buttonId = useId();
	const activeButtonId = useContext(InertiaLoadingButtonContext);
	return {
		buttonId,
		isLoading: loading || activeButtonId === buttonId,
		buttonAttributes: { "data-inertia-button-id": buttonId }
	};
}
// resources/js/shared/ui/actions/AppButton.tsx
function AppButton({ children, type = "button", loading = false, ...props }) {
	const { isLoading, buttonAttributes } = useButtonLoading({ loading });
	return /* @__PURE__ */ jsx(Button, {
		type,
		radius: "md",
		size: "sm",
		...props,
		...buttonAttributes,
		loading: isLoading,
		children
	});
}
export { useButtonLoading as n, AppButton as t };

//# sourceMappingURL=AppButton-BB_1XIsg.js.map