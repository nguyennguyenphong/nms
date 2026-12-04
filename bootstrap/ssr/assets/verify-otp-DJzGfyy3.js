import { Link, useForm, usePage } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { IconArrowLeft, IconRefresh, IconShieldCheck } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-BIrkfzWX.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/verify-otp.tsx
function VerifyOtpPage({ email }) {
	const { admin, translations } = usePage().props;
	const { verify_otp: verifyOtp } = translations.admin;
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
		eyebrow: verifyOtp.eyebrow,
		title: verifyOtp.title,
		description: verifyOtp.description.replace(":email", email),
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: verifyOtp.code,
						placeholder: "000000",
						inputMode: "numeric",
						autoComplete: "one-time-code",
						maxLength: 6,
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
							children: [/* @__PURE__ */ jsx(IconArrowLeft, { size: 16 }), verifyOtp.change_email]
						}), /* @__PURE__ */ jsx(AppButton, {
							type: "button",
							variant: "subtle",
							loading: resendForm.processing,
							leftSection: /* @__PURE__ */ jsx(IconRefresh, { size: 15 }),
							onClick: resendOtp,
							children: verifyOtp.resend
						})]
					}),
					/* @__PURE__ */ jsx(AppButton, {
						type: "submit",
						fullWidth: true,
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(IconShieldCheck, { size: 18 }),
						children: verifyOtp.confirm
					})
				]
			})
		})
	});
}
export { VerifyOtpPage as default };

//# sourceMappingURL=verify-otp-DJzGfyy3.js.map