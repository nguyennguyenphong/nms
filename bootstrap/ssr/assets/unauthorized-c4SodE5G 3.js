import { IconLock } from "@tabler/icons-react";
import { t as ErrorPageLayout } from "./ErrorPageLayout-CZF0U5zZ.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx } from "react/jsx-runtime";
// resources/js/pages/errors/unauthorized.tsx
function UnauthorizedPage(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(ErrorPageLayout, {
		...props,
		status: 401,
		color: "yellow",
		icon: /* @__PURE__ */ jsx(IconLock, { size: 32 }),
		headTitle: t("errors.401.headTitle"),
		title: t("errors.401.title"),
		description: t("errors.401.description")
	});
}
export { UnauthorizedPage as default };

//# sourceMappingURL=unauthorized-c4SodE5G.js.map