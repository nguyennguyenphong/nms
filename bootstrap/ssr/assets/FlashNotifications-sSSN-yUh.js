import { usePage } from "@inertiajs/react";
import { notifications } from "@mantine/notifications";
import { useEffect } from "react";
// resources/js/shared/ui/feedback/FlashNotifications.tsx
var notificationColors = {
	danger: "red",
	error: "red",
	info: "blue",
	success: "green",
	warning: "yellow"
};
function FlashNotifications() {
	const { flash } = usePage().props;
	useEffect(() => {
		const toast = flash.toast;
		if (!toast) return;
		notifications.show({
			title: toast.type === "success" ? "Hoàn tất" : "Thông báo",
			message: toast.message,
			color: notificationColors[toast.type] ?? "blue"
		});
	}, [flash.toast]);
	return null;
}
export { FlashNotifications as t };

//# sourceMappingURL=FlashNotifications-sSSN-yUh.js.map