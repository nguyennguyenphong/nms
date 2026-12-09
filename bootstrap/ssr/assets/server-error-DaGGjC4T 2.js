import { IconRefresh, IconServerOff } from "@tabler/icons-react";
import { useState } from "react";
import { t as ErrorPageLayout } from "./ErrorPageLayout-CZF0U5zZ.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { jsx } from "react/jsx-runtime";
// resources/js/pages/errors/server-error.tsx
function ServerErrorPage(props) {
	const { t } = useTranslation();
	const [reloading, setReloading] = useState(false);
	return /* @__PURE__ */ jsx(ErrorPageLayout, {
		...props,
		status: 500,
		color: "red",
		icon: /* @__PURE__ */ jsx(IconServerOff, { size: 32 }),
		headTitle: t("errors.500.headTitle"),
		title: t("errors.500.title"),
		description: t("errors.500.description"),
		primaryAction: /* @__PURE__ */ jsx(AppButton, {
			color: "red",
			leftSection: /* @__PURE__ */ jsx(IconRefresh, { size: 17 }),
			loading: reloading,
			onClick: () => {
				setReloading(true);
				window.location.reload();
			},
			children: t("errors.actions.reload")
		})
	});
}
export { ServerErrorPage as default };

//# sourceMappingURL=server-error-DaGGjC4T.js.map