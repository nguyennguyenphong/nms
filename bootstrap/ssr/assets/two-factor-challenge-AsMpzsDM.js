import { Link, useForm } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { t as AuthPageLayout } from "./AuthPageLayout-BwJZ_gTy.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/two-factor-challenge.tsx
function TwoFactorChallengePage({ email, urls }) {
	const { t } = useTranslation();
	const form = useForm({ otp: "" });
	const resendForm = useForm({});
	function submit(event) {
		event.preventDefault();
		form.post(urls.verify);
	}
	function resendOtp() {
		resendForm.post(urls.resend, { preserveScroll: true });
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		title: t("user.twoFactorTitle"),
		description: t("user.twoFactorDescription", { email }),
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: t("user.twoFactorOtpLabel"),
						placeholder: t("user.twoFactorOtpPlaceholder"),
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
							href: urls.login,
							children: [/* @__PURE__ */ jsx(Icon, {
								name: "arrowLeft",
								size: 16
							}), t("user.twoFactorBackToLogin")]
						}), /* @__PURE__ */ jsx(AppButton, {
							type: "button",
							variant: "light",
							loading: resendForm.processing,
							leftSection: /* @__PURE__ */ jsx(Icon, {
								name: "refresh",
								size: 15
							}),
							onClick: resendOtp,
							children: t("user.twoFactorResend")
						})]
					}),
					/* @__PURE__ */ jsx(AppButton, {
						type: "submit",
						fullWidth: true,
						loading: form.processing,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "shieldCheck",
							size: 16
						}),
						children: t("user.twoFactorVerify")
					})
				]
			})
		})
	});
}
export { TwoFactorChallengePage as default };

//# sourceMappingURL=two-factor-challenge-AsMpzsDM.js.map