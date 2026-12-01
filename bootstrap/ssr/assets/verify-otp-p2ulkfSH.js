import { Link, useForm, usePage } from "@inertiajs/react";
import { Button, Group, Stack } from "@mantine/core";
import { IconArrowLeft, IconRefresh, IconShieldCheck } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-Eg1_2bhW.js";
import { t as TextField } from "./TextField-qRQK05hn.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/verify-otp.tsx
function VerifyOtpPage({ email }) {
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
		eyebrow: "Bước 2 / 3 · Xác minh email",
		title: "Nhập mã OTP",
		description: `Nếu email thuộc tài khoản quản trị, mã gồm 6 chữ số sẽ được gửi đến ${email}.`,
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: "Mã xác thực",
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
							children: [/* @__PURE__ */ jsx(IconArrowLeft, { size: 16 }), "Đổi email"]
						}), /* @__PURE__ */ jsx(Button, {
							type: "button",
							variant: "subtle",
							size: "compact-sm",
							loading: resendForm.processing,
							leftSection: /* @__PURE__ */ jsx(IconRefresh, { size: 15 }),
							onClick: resendOtp,
							children: "Gửi lại mã"
						})]
					}),
					/* @__PURE__ */ jsx(Button, {
						type: "submit",
						fullWidth: true,
						size: "md",
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(IconShieldCheck, { size: 18 }),
						children: "Xác nhận OTP"
					})
				]
			})
		})
	});
}
export { VerifyOtpPage as default };

//# sourceMappingURL=verify-otp-p2ulkfSH.js.map