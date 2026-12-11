import { Link, useForm, usePage } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/verify-otp-TdK6Xhy7.js
import { t as AuthPageLayout } from "./AuthPageLayout-XI73NnKi.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
========
import { t as AuthPageLayout } from "./AuthPageLayout-Dp-aTb_0.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { i as Icon } from "./LanguageSwitcher-gf3Hrzpy.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/verify-otp-DKn7xHSh.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/verify-otp.tsx
function VerifyOtpPage({ email }) {
	const { t } = useTranslation();
	const { admin } = usePage().props;
	const form = useForm({ otp: "" });
	const resendForm = useForm({});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authVerifyOtpPost);
	}
	function resendOtp() {
		resendForm.post(admin.routes.authResendOtp, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		title: t("layout.auth.verifyOtpTitle"),
		description: t("layout.auth.verifyOtpDescription").replace(":email", email),
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.otp"),
						placeholder: t("input.placeholders.otp"),
						inputMode: "numeric",
						autoComplete: "one-time-code",
						maxLength: 6,
						minLength: 6,
						autoFocus: true,
						required: true,
						value: form.data.otp,
						error: form.errors.otp,
						onChange: (event) => form.setData("otp", event.currentTarget.value.replace(/\D/g, "").slice(0, 6))
					}),
					/* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						gap: "sm",
						children: [/* @__PURE__ */ jsxs(Link, {
							className: "flex items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline",
							href: admin.routes.authForgotPassword,
							children: [/* @__PURE__ */ jsx(Icon, {
								name: "arrowLeft",
								size: 16
							}), t("actions.changeEmail")]
						}), /* @__PURE__ */ jsx(AppButton, {
							type: "button",
							variant: "subtle",
							loading: resendForm.processing,
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "refresh",
								size: 15
							}),
							onClick: resendOtp,
							children: t("actions.resendOtp")
						})]
					}),
					/* @__PURE__ */ jsx(AppButton, {
						type: "submit",
						fullWidth: true,
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(Icon, {
							name: "shieldCheck",
							size: 18
						}),
						children: t("actions.confirmOtp")
					})
				]
			})
		})
	});
}
export { VerifyOtpPage as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/verify-otp-TdK6Xhy7.js
//# sourceMappingURL=verify-otp-TdK6Xhy7.js.map
========
//# sourceMappingURL=verify-otp-DKn7xHSh.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/verify-otp-DKn7xHSh.js
