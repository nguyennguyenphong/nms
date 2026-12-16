import { router, useForm } from "@inertiajs/react";
import { Badge, Box, Grid, Group, Image, Modal, Paper, Stack, Text } from "@mantine/core";
import { useEffect, useMemo, useRef, useState } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { n as APP_DROPZONE_PRESETS, t as AppDropzone } from "./AppDropzone-DKMBNmN_.js";
import { t as PasswordField } from "./PasswordField-D6AdtIRe.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as DateField } from "./DateField-B8tJzMPV.js";
import { o as SectionCard, s as Icon } from "./LanguageSwitcher-wRLP_ofT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import "./DateField-TlxVeqrN.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as AppActions } from "./AppActions-BOWreGpq.js";
// resources/js/features/admin/user/components/UserForm/components/UserInformationSection.tsx
function useImagePreviewUrl(fileOrPath, removed) {
	const objectUrl = useMemo(() => fileOrPath instanceof File ? URL.createObjectURL(fileOrPath) : null, [fileOrPath]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	if (removed) return null;
	if (objectUrl) return objectUrl;
	if (typeof fileOrPath === "string" && fileOrPath !== "") return fileOrPath.startsWith("http") || fileOrPath.startsWith("/") ? fileOrPath : `/storage/${fileOrPath}`;
	return null;
}
function UserInformationSection({ value, errors, isUpdate, onChange }) {
	const { t } = useTranslation();
	const avatarPreview = useImagePreviewUrl(value.user_avatar, value.remove_user_avatar);
	const qrPreview = useImagePreviewUrl(value.image_qr, value.remove_image_qr);
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.userInformation"),
		description: t("cards.userInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					autoFocus: true,
					label: t("user.username"),
					placeholder: t("user.usernamePlaceholder"),
					value: value.username,
					error: errors.username,
					onChange: (event) => onChange("username", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					required: true,
					type: "email",
					label: t("user.email"),
					placeholder: t("user.emailPlaceholder"),
					value: value.email,
					error: errors.email,
					onChange: (event) => onChange("email", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("user.phone"),
					placeholder: t("user.phonePlaceholder"),
					value: value.phone,
					error: errors.phone,
					onChange: (event) => onChange("phone", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(PasswordField, {
					required: !isUpdate,
					label: t("user.password"),
					placeholder: isUpdate ? t("user.passwordUpdatePlaceholder") : t("user.passwordPlaceholder"),
					value: value.password,
					error: errors.password,
					onChange: (event) => onChange("password", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsxs(Stack, {
					gap: "sm",
					children: [/* @__PURE__ */ jsx(AppDropzone, {
						value: value.user_avatar instanceof File ? [value.user_avatar] : [],
						onChange: (files) => {
							const nextFile = files[0] ?? null;
							onChange("user_avatar", nextFile);
							if (nextFile) onChange("remove_user_avatar", false);
						},
						accept: APP_DROPZONE_PRESETS.image.accept,
						maxSize: 2097152,
						maxFiles: 1,
						maxTotalSize: 2097152,
						multiple: false,
						label: t("user.userAvatar"),
						error: errors.user_avatar,
						showFileList: false
					}), avatarPreview && /* @__PURE__ */ jsxs(Box, {
						className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
						children: [/* @__PURE__ */ jsx(Image, {
							src: avatarPreview,
							alt: t("user.userAvatar"),
							radius: "md",
							h: 140,
							w: "100%",
							fit: "contain"
						}), /* @__PURE__ */ jsxs(Group, {
							justify: "space-between",
							align: "center",
							mt: "xs",
							px: 4,
							children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								truncate: true,
								className: "max-w-[70%]",
								children: value.user_avatar instanceof File ? value.user_avatar.name : String(value.user_avatar ?? "")
							}), /* @__PURE__ */ jsx(AppButton, {
								size: "xs",
								variant: "subtle",
								color: "red",
								leftSection: /* @__PURE__ */ jsx(Icon, {
									name: "trash",
									size: 14
								}),
								onClick: () => {
									onChange("user_avatar", null);
									onChange("remove_user_avatar", true);
								},
								children: t("actions.delete")
							})]
						})]
					})]
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsxs(Stack, {
					gap: "sm",
					children: [/* @__PURE__ */ jsx(AppDropzone, {
						value: value.image_qr instanceof File ? [value.image_qr] : [],
						onChange: (files) => {
							const nextFile = files[0] ?? null;
							onChange("image_qr", nextFile);
							if (nextFile) onChange("remove_image_qr", false);
						},
						accept: APP_DROPZONE_PRESETS.image.accept,
						maxSize: 2097152,
						maxFiles: 1,
						maxTotalSize: 2097152,
						multiple: false,
						label: t("user.imageQr"),
						description: !isUpdate ? t("user.imageQrAutoHint") : void 0,
						error: errors.image_qr,
						showFileList: false
					}), qrPreview && /* @__PURE__ */ jsxs(Box, {
						className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
						children: [/* @__PURE__ */ jsx(Image, {
							src: qrPreview,
							alt: t("user.imageQr"),
							radius: "md",
							h: 140,
							w: "100%",
							fit: "contain"
						}), /* @__PURE__ */ jsxs(Group, {
							justify: "space-between",
							align: "center",
							mt: "xs",
							px: 4,
							children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								truncate: true,
								className: "max-w-[70%]",
								children: value.image_qr instanceof File ? value.image_qr.name : String(value.image_qr ?? "")
							}), /* @__PURE__ */ jsx(AppButton, {
								size: "xs",
								variant: "subtle",
								color: "red",
								leftSection: /* @__PURE__ */ jsx(Icon, {
									name: "trash",
									size: 14
								}),
								onClick: () => {
									onChange("image_qr", null);
									onChange("remove_image_qr", true);
								},
								children: t("actions.delete")
							})]
						})]
					})]
				})
			})
		] })
	});
}
// resources/js/features/admin/user/components/UserForm/components/UserSecuritySection.tsx
function UserSecuritySection({ item, value, errors, lockUrl, onChange }) {
	const { t } = useTranslation();
	const [unlocking, setUnlocking] = useState(false);
	const isCurrentlyLocked = Boolean(item?.locked_until && new Date(item.locked_until) > /* @__PURE__ */ new Date());
	const handleUnlockNow = () => {
		if (!lockUrl || unlocking) return;
		router.post(lockUrl, {
			is_active: true,
			locked_until: null
		}, {
			preserveScroll: true,
			onStart: () => setUnlocking(true),
			onFinish: () => setUnlocking(false)
		});
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.userSecurity"),
		description: t("cards.userSecurityDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				isCurrentlyLocked && item?.locked_until && /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "orange",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "lockCheck",
						size: 18
					}),
					children: /* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						align: "center",
						wrap: "wrap",
						gap: "sm",
						children: [/* @__PURE__ */ jsx(Text, {
							size: "sm",
							children: t("user.accountLockedAlert", { time: item.locked_until })
						}), lockUrl && /* @__PURE__ */ jsx(AppButton, {
							type: "button",
							size: "xs",
							variant: "light",
							color: "orange",
							loading: unlocking,
							onClick: handleUnlockNow,
							children: t("user.unlockNow")
						})]
					})
				}),
				/* @__PURE__ */ jsxs(Grid, {
					align: "center",
					children: [
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 4
							},
							children: /* @__PURE__ */ jsx(SwitchField, {
								label: t("user.isActive"),
								checked: value.is_active,
								error: errors.is_active,
								onChange: (event) => onChange("is_active", event.currentTarget.checked)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 4
							},
							children: /* @__PURE__ */ jsx(SwitchField, {
								label: t("user.twoFactorEnabled"),
								checked: value.two_factor_enabled,
								error: errors.two_factor_enabled,
								onChange: (event) => onChange("two_factor_enabled", event.currentTarget.checked)
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 4
							},
							children: /* @__PURE__ */ jsx(DateField, {
								mode: "datetime",
								label: t("user.lockedUntil"),
								placeholder: t("user.lockedUntilPlaceholder"),
								value: value.locked_until || null,
								error: errors.locked_until,
								dateTimePickerProps: { minDate: (() => {
									const tomorrow = /* @__PURE__ */ new Date();
									tomorrow.setHours(0, 0, 0, 0);
									tomorrow.setDate(tomorrow.getDate() + 1);
									return tomorrow;
								})() },
								clearable: true,
								onChange: (nextValue) => onChange("locked_until", typeof nextValue === "string" ? nextValue : "")
							})
						})
					]
				}),
				item && /* @__PURE__ */ jsx(Paper, {
					withBorder: true,
					p: "md",
					radius: "md",
					children: /* @__PURE__ */ jsxs(Grid, { children: [
						/* @__PURE__ */ jsxs(Grid.Col, {
							span: {
								base: 12,
								md: 3
							},
							children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("user.roles")
							}), /* @__PURE__ */ jsx(Group, {
								gap: 4,
								mt: 4,
								wrap: "wrap",
								children: item.roles.length > 0 ? item.roles.map((role) => /* @__PURE__ */ jsx(Badge, {
									variant: "dot",
									color: "blue",
									size: "sm",
									children: role
								}, role)) : /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: "—"
								})
							})]
						}),
						/* @__PURE__ */ jsxs(Grid.Col, {
							span: {
								base: 12,
								md: 3
							},
							children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("user.lastLoginAt")
							}), /* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 500,
								mt: 4,
								children: item.last_login_at || "—"
							})]
						}),
						/* @__PURE__ */ jsxs(Grid.Col, {
							span: {
								base: 12,
								md: 3
							},
							children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("user.lastLoginIp")
							}), /* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 500,
								mt: 4,
								children: item.last_login_ip || "—"
							})]
						}),
						/* @__PURE__ */ jsxs(Grid.Col, {
							span: {
								base: 12,
								md: 3
							},
							children: [/* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: t("user.loginAttempts")
							}), /* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 500,
								mt: 4,
								children: item.login_attempts
							})]
						})
					] })
				})
			]
		})
	});
}
// resources/js/features/admin/user/components/UserForm/utils/getUserFormData.ts
function getUserFormData(item) {
	return {
		username: item?.username ?? "",
		email: item?.email ?? "",
		phone: item?.phone ?? "",
		password: "",
		is_active: item?.is_active ?? true,
		two_factor_enabled: item?.two_factor_enabled ?? false,
		locked_until: item?.locked_until ?? "",
		user_avatar: item?.user_avatar ?? null,
		remove_user_avatar: false,
		image_qr: item?.image_qr ?? null,
		remove_image_qr: false
	};
}
function serializeUserFormData(data, isUpdate) {
	const payload = {
		username: data.username,
		email: data.email,
		phone: data.phone || null,
		is_active: data.is_active ? 1 : 0,
		two_factor_enabled: data.two_factor_enabled ? 1 : 0,
		locked_until: data.locked_until || null,
		remove_user_avatar: data.remove_user_avatar ? 1 : 0,
		remove_image_qr: data.remove_image_qr ? 1 : 0
	};
	if (data.password && data.password.trim() !== "") payload.password = data.password;
	if (data.user_avatar instanceof File) payload.user_avatar = data.user_avatar;
	if (data.image_qr instanceof File) payload.image_qr = data.image_qr;
	if (isUpdate) payload._method = "put";
	return payload;
}
// resources/js/features/admin/user/components/UserForm/hooks/useUserForm.ts
function useUserForm({ item, actionUrl }) {
	const form = useForm(getUserFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeUserFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getUserFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.updated_at,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		form.post(actionUrl, {
			preserveScroll: true,
			forceFormData: true
		});
	}
	return {
		form,
		submit
	};
}
// resources/js/features/admin/user/components/UserForm/UserForm.tsx
function UserForm({ item, actionUrl, cancelUrl, lockUrl, resetPasswordUrl, deleteConfirmationUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useUserForm({
		item,
		actionUrl
	});
	const [resetModalOpen, setResetModalOpen] = useState(false);
	const [resettingPassword, setResettingPassword] = useState(false);
	const handleConfirmResetPassword = () => {
		if (!resetPasswordUrl || resettingPassword) return;
		router.post(resetPasswordUrl, {}, {
			preserveScroll: true,
			onStart: () => setResettingPassword(true),
			onFinish: () => {
				setResettingPassword(false);
				setResetModalOpen(false);
			}
		});
	};
	return /* @__PURE__ */ jsxs("form", {
		onSubmit: submit,
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(UserInformationSection, {
					value: form.data,
					errors: form.errors,
					isUpdate: Boolean(item),
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(UserSecuritySection, {
					item,
					value: form.data,
					errors: form.errors,
					lockUrl,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						label: t("actions.cancel"),
						onClick: () => router.visit(cancelUrl)
					},
					delete: deleteConfirmationUrl ? {
						label: t("actions.delete"),
						onClick: () => router.visit(deleteConfirmationUrl)
					} : false,
					extraRightActions: item && resetPasswordUrl ? /* @__PURE__ */ jsx(AppButton, {
						type: "button",
						variant: "light",
						color: "orange",
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "refresh",
							size: 16
						}),
						loading: resettingPassword,
						onClick: () => setResetModalOpen(true),
						children: t("user.resetPassword")
					}) : void 0,
					save: {
						loading: form.processing,
						label: t("actions.save")
					},
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		}), item && resetPasswordUrl && /* @__PURE__ */ jsx(Modal, {
			opened: resetModalOpen,
			onClose: resettingPassword ? () => {} : () => setResetModalOpen(false),
			title: t("user.resetPasswordTitle"),
			centered: true,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [/* @__PURE__ */ jsx(Text, {
					size: "sm",
					children: t("user.resetPasswordConfirm", {
						name: item.username,
						email: item.email
					})
				}), /* @__PURE__ */ jsxs(Group, {
					justify: "flex-end",
					children: [/* @__PURE__ */ jsx(AppButton, {
						variant: "default",
						disabled: resettingPassword,
						onClick: () => setResetModalOpen(false),
						children: t("actions.cancel")
					}), /* @__PURE__ */ jsx(AppButton, {
						color: "orange",
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "mail",
							size: 16
						}),
						loading: resettingPassword,
						onClick: handleConfirmResetPassword,
						children: t("user.resetPasswordConfirmButton")
					})]
				})]
			})
		})]
	});
}
export { UserForm as t };

//# sourceMappingURL=UserForm-ZwzYwwaI.js.map