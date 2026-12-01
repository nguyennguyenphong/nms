import { Link, useForm, usePage } from "@inertiajs/react";
import { Button, Checkbox, Group, PasswordInput, Stack } from "@mantine/core";
import { IconArrowRight } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-Eg1_2bhW.js";
import { t as TextField } from "./TextField-qRQK05hn.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/login.tsx
function LoginPage() {
	const { admin } = usePage().props;
	const form = useForm({
		email: "",
		password: "",
		remember: false
	});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authLoginPost);
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		eyebrow: "Khu vực quản trị",
		title: "Đăng nhập",
		description: "Đăng nhập để truy cập hệ thống quản trị.",
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: "Địa chỉ email",
						type: "email",
						autoComplete: "username",
						autoFocus: true,
						required: true,
						value: form.data.email,
						error: form.errors.email,
						onChange: (event) => form.setData("email", event.currentTarget.value)
					}),
					/* @__PURE__ */ jsx(PasswordInput, {
						label: "Mật khẩu",
						placeholder: "Nhập mật khẩu",
						autoComplete: "current-password",
						required: true,
						value: form.data.password,
						error: form.errors.password,
						onChange: (event) => form.setData("password", event.currentTarget.value)
					}),
					/* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						align: "center",
						children: [/* @__PURE__ */ jsx(Checkbox, {
							label: "Ghi nhớ đăng nhập",
							checked: form.data.remember,
							onChange: (event) => form.setData("remember", event.currentTarget.checked)
						}), /* @__PURE__ */ jsx(Link, {
							className: "text-sm font-medium text-blue-700 underline-offset-4 hover:underline",
							href: admin.routes.authForgotPassword,
							children: "Quên mật khẩu?"
						})]
					}),
					/* @__PURE__ */ jsx(Button, {
						type: "submit",
						fullWidth: true,
						size: "md",
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(IconArrowRight, { size: 18 }),
						children: "Đăng nhập"
					})
				]
			})
		})
	});
}
export { LoginPage as default };

//# sourceMappingURL=login-CPYchlix.js.map