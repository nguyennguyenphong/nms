import { router } from "@inertiajs/react";
import { IconClockExclamation, IconRefresh } from "@tabler/icons-react";
import { useEffect, useState } from "react";
import { t as ErrorPageLayout } from "./ErrorPageLayout-DaNTwD88.js";
import { n as useTranslation } from "../ssr.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { jsx } from "react/jsx-runtime";
// resources/js/pages/errors/too-many-requests.tsx
function TooManyRequestsPage({ retryAfter, ...props }) {
	const { t } = useTranslation();
	const [remainingSeconds, setRemainingSeconds] = useState(Math.max(0, Number.isFinite(retryAfter) ? retryAfter : 60));
	const [retrying, setRetrying] = useState(false);
	useEffect(() => {
		setRemainingSeconds(Math.max(0, Number.isFinite(retryAfter) ? retryAfter : 60));
	}, [retryAfter]);
	const isCountingDown = remainingSeconds > 0;
	useEffect(() => {
		if (!isCountingDown) return;
		const timer = window.setInterval(() => {
			setRemainingSeconds((prev) => prev > 0 ? prev - 1 : 0);
		}, 1e3);
		return () => window.clearInterval(timer);
	}, [isCountingDown]);
	return /* @__PURE__ */ jsx(ErrorPageLayout, {
		...props,
		status: 429,
		color: "orange",
		icon: /* @__PURE__ */ jsx(IconClockExclamation, { size: 32 }),
		headTitle: t("errors.429.headTitle"),
		title: t("errors.429.title"),
		description: t("errors.429.description", { seconds: remainingSeconds }),
		primaryAction: /* @__PURE__ */ jsx(AppButton, {
			color: "orange",
			leftSection: /* @__PURE__ */ jsx(IconRefresh, { size: 17 }),
			disabled: remainingSeconds > 0,
			loading: retrying,
			onClick: () => {
				setRetrying(true);
				router.reload({ onFinish: () => setRetrying(false) });
			},
			children: remainingSeconds > 0 ? t("errors.actions.retryIn", { seconds: remainingSeconds }) : t("errors.actions.retry")
		})
	});
}
export { TooManyRequestsPage as default };

//# sourceMappingURL=too-many-requests-_593MYEP.js.map