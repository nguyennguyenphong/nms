import { Link, useForm, usePage } from "@inertiajs/react";
import { PasswordInput, Stack } from "@mantine/core";
import { IconArrowLeft, IconLockCheck } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-D8yqRTwC.js";
import { t as AppButton } from "./AppButton-D_k4FJNZ.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/confirm-password.tsx
function ConfirmPasswordPage() {
	const { admin } = usePage().props;
	const form = useForm({
		password: "",
		password_confirmation: ""
	});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authConfirmPasswordPost, { onSuccess: () => form.reset() });
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		eyebrow: "Bước 3 / 3 · Bảo vệ tài khoản",
		title: "Đặt lại mật khẩu",
		description: "Tạo mật khẩu mới có ít nhất 8 ký tự để hoàn tất khôi phục tài khoản.",
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsxs("div", {
						className: "grid gap-4",
						children: [/* @__PURE__ */ jsx(PasswordInput, {
							label: "Mật khẩu mới",
							autoComplete: "new-password",
							minLength: 8,
							required: true,
							value: form.data.password,
							error: form.errors.password,
							onChange: (event) => form.setData("password", event.currentTarget.value)
						}), /* @__PURE__ */ jsx(PasswordInput, {
							label: "Xác nhận mật khẩu mới",
							autoComplete: "new-password",
							minLength: 8,
							required: true,
							value: form.data.password_confirmation,
							error: form.errors.password_confirmation,
							onChange: (event) => form.setData("password_confirmation", event.currentTarget.value)
						})]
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
						rightSection: /* @__PURE__ */ jsx(IconLockCheck, { size: 18 }),
						children: "Lưu mật khẩu mới"
					})
				]
			})
		})
	});
}
export { ConfirmPasswordPage as default };

//# sourceMappingURL=confirm-password-BwzJzH-Z.js.map