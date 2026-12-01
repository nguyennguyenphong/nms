import { Link, useForm, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { IconArrowLeft, IconMailForward } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-D8yqRTwC.js";
import { t as AppButton } from "./AppButton-D_k4FJNZ.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/forgot-password.tsx
function ForgotPasswordPage() {
	const { admin } = usePage().props;
	const form = useForm({ email: "" });
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authForgotPasswordPost);
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		eyebrow: "Bước 1 / 3 · Khôi phục tài khoản",
		title: "Quên mật khẩu?",
		description: "Nhập email quản trị của bạn. Nếu tài khoản đủ điều kiện, chúng tôi sẽ gửi mã xác thực.",
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: "Địa chỉ email",
						type: "email",
						placeholder: "name@example.com",
						autoComplete: "email",
						autoFocus: true,
						required: true,
						value: form.data.email,
						error: form.errors.email,
						onChange: (event) => form.setData("email", event.currentTarget.value)
					}),
					/* @__PURE__ */ jsxs(Link, {
						className: "flex w-fit items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline",
						href: admin.routes.authLogin,
						children: [/* @__PURE__ */ jsx(IconArrowLeft, { size: 16 }), "Quay lại đăng nhập"]
					}),
					/* @__PURE__ */ jsx(AppButton, {
						type: "submit",
						fullWidth: true,
						size: "md",
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(IconMailForward, { size: 18 }),
						children: "Gửi mã OTP"
					})
				]
			})
		})
	});
}
export { ForgotPasswordPage as default };

//# sourceMappingURL=forgot-password-D0vr7Mfr.js.map