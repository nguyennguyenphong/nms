import { ActionIcon } from "@mantine/core";
import { n as useButtonLoading } from "./AppButton-CuYlyF8D.js";
import { jsx } from "react/jsx-runtime";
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
export { AppActionIcon as t };

//# sourceMappingURL=AppActionIcon-CfBIUFjJ.js.map