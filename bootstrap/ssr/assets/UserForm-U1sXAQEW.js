import { router, useForm } from "@inertiajs/react";
import { ActionIcon, Badge, Box, Checkbox, Grid, Group, Image, Modal, Paper, Slider, Stack, Text, TextInput } from "@mantine/core";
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
					disabled: isUpdate,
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
// resources/js/features/admin/user/components/UserForm/components/ResetPasswordModal.tsx
var LETTERS = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz";
var NUMBERS = "0123456789";
var SYMBOLS = "!@#$%^&*()-_=+[]{}";
var PASSWORD_PATTERN = /^(?=.*[A-Za-z])(?=.*\d).{8,20}$/;
function pickRandomChar(pool) {
	if (typeof crypto !== "undefined" && typeof crypto.getRandomValues === "function") {
		const array = /* @__PURE__ */ new Uint32Array(1);
		crypto.getRandomValues(array);
		return pool.charAt((array[0] ?? 0) % pool.length);
	}
	return pool.charAt(Math.floor(Math.random() * pool.length));
}
function generatePassword(length, includeLetters, includeNumbers, includeSymbols) {
	const pools = [];
	if (includeLetters) pools.push(LETTERS);
	if (includeNumbers) pools.push(NUMBERS);
	if (includeSymbols) pools.push(SYMBOLS);
	if (pools.length === 0) return "";
	const chars = pools.map((pool) => pickRandomChar(pool));
	const combinedPool = pools.join("");
	while (chars.length < length) chars.push(pickRandomChar(combinedPool));
	for (let i = chars.length - 1; i > 0; i -= 1) {
		const swapIndex = typeof crypto !== "undefined" && typeof crypto.getRandomValues === "function" ? (() => {
			const arr = /* @__PURE__ */ new Uint32Array(1);
			crypto.getRandomValues(arr);
			return (arr[0] ?? 0) % (i + 1);
		})() : Math.floor(Math.random() * (i + 1));
		const current = chars[i] ?? "";
		const swapped = chars[swapIndex] ?? "";
		chars[i] = swapped;
		chars[swapIndex] = current;
	}
	return chars.join("");
}
function ResetPasswordModal({ opened, loading, username, email, onClose, onConfirm }) {
	const { t } = useTranslation();
	const [password, setPassword] = useState(() => generatePassword(12, true, true, true));
	const [passwordError, setPasswordError] = useState(null);
	const [showPassword, setShowPassword] = useState(true);
	const [length, setLength] = useState(12);
	const [includeLetters, setIncludeLetters] = useState(true);
	const [includeNumbers, setIncludeNumbers] = useState(true);
	const [includeSymbols, setIncludeSymbols] = useState(true);
	const handleGenerate = () => {
		const nextPassword = generatePassword(length, includeLetters, includeNumbers, includeSymbols);
		setPassword(nextPassword);
		setPasswordError(PASSWORD_PATTERN.test(nextPassword) ? null : t("user.validation.resetPasswordFormat"));
	};
	const handleSubmit = () => {
		if (!PASSWORD_PATTERN.test(password)) {
			setPasswordError(t("user.validation.resetPasswordFormat"));
			return;
		}
		setPasswordError(null);
		onConfirm(password);
	};
	const canGenerate = includeLetters || includeNumbers || includeSymbols;
	return /* @__PURE__ */ jsx(Modal, {
		opened,
		onClose: loading ? () => {} : onClose,
		title: t("user.resetPasswordTitle"),
		size: "md",
		centered: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					children: t("user.resetPasswordConfirm", {
						name: username,
						email
					})
				}),
				/* @__PURE__ */ jsx(TextInput, {
					required: true,
					label: t("user.resetPasswordNewPassword"),
					placeholder: t("user.resetPasswordNewPasswordPlaceholder"),
					description: t("user.resetPasswordHint"),
					value: password,
					error: passwordError,
					type: showPassword ? "text" : "password",
					maxLength: 20,
					onChange: (event) => {
						setPassword(event.currentTarget.value);
						if (passwordError) setPasswordError(null);
					},
					rightSection: /* @__PURE__ */ jsx(ActionIcon, {
						variant: "subtle",
						color: "gray",
						onClick: () => setShowPassword((prev) => !prev),
						"aria-label": "toggle password visibility",
						children: /* @__PURE__ */ jsx(Icon, {
							name: showPassword ? "eyeOff" : "eye",
							size: 16
						})
					})
				}),
				/* @__PURE__ */ jsx(Paper, {
					withBorder: true,
					p: "sm",
					radius: "md",
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "sm",
						children: [
							/* @__PURE__ */ jsxs(Group, {
								justify: "space-between",
								align: "center",
								children: [/* @__PURE__ */ jsx(Text, {
									size: "sm",
									fw: 500,
									children: t("user.resetPasswordGeneratorTitle")
								}), /* @__PURE__ */ jsx(AppButton, {
									type: "button",
									size: "xs",
									variant: "light",
									leftSection: /* @__PURE__ */ jsx(Icon, {
										name: "refresh",
										size: 14
									}),
									disabled: !canGenerate || loading,
									onClick: handleGenerate,
									children: t("user.resetPasswordGenerate")
								})]
							}),
							/* @__PURE__ */ jsxs(Stack, {
								gap: 4,
								children: [/* @__PURE__ */ jsx(Text, {
									size: "xs",
									fw: 500,
									children: t("user.resetPasswordLength", { length: String(length) })
								}), /* @__PURE__ */ jsx(Slider, {
									min: 8,
									max: 20,
									step: 1,
									value: length,
									onChange: setLength,
									marks: [
										{
											value: 8,
											label: "8"
										},
										{
											value: 12,
											label: "12"
										},
										{
											value: 16,
											label: "16"
										},
										{
											value: 20,
											label: "20"
										}
									],
									mb: "xs"
								})]
							}),
							/* @__PURE__ */ jsxs(Group, {
								gap: "md",
								wrap: "wrap",
								children: [
									/* @__PURE__ */ jsx(Checkbox, {
										size: "xs",
										label: t("user.resetPasswordIncludeLetters"),
										checked: includeLetters,
										onChange: (event) => setIncludeLetters(event.currentTarget.checked)
									}),
									/* @__PURE__ */ jsx(Checkbox, {
										size: "xs",
										label: t("user.resetPasswordIncludeNumbers"),
										checked: includeNumbers,
										onChange: (event) => setIncludeNumbers(event.currentTarget.checked)
									}),
									/* @__PURE__ */ jsx(Checkbox, {
										size: "xs",
										label: t("user.resetPasswordIncludeSymbols"),
										checked: includeSymbols,
										onChange: (event) => setIncludeSymbols(event.currentTarget.checked)
									})
								]
							})
						]
					})
				}),
				/* @__PURE__ */ jsxs(Group, {
					justify: "flex-end",
					mt: "xs",
					children: [/* @__PURE__ */ jsx(AppButton, {
						variant: "default",
						disabled: loading,
						onClick: onClose,
						children: t("actions.cancel")
					}), /* @__PURE__ */ jsx(AppButton, {
						color: "orange",
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "mail",
							size: 16
						}),
						loading,
						onClick: handleSubmit,
						children: t("user.resetPasswordConfirmButton")
					})]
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
	if (!isUpdate && data.password && data.password.trim() !== "") payload.password = data.password;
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
	const handleConfirmResetPassword = (password) => {
		if (!resetPasswordUrl || resettingPassword) return;
		router.post(resetPasswordUrl, { password }, {
			preserveScroll: true,
			onStart: () => setResettingPassword(true),
			onSuccess: () => setResetModalOpen(false),
			onFinish: () => {
				setResettingPassword(false);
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
		}), item && resetPasswordUrl && /* @__PURE__ */ jsx(ResetPasswordModal, {
			opened: resetModalOpen,
			loading: resettingPassword,
			username: item.username,
			email: item.email,
			onClose: () => setResetModalOpen(false),
			onConfirm: handleConfirmResetPassword
		}, resetModalOpen ? "open" : "closed")]
	});
}
export { UserForm as t };

//# sourceMappingURL=UserForm-U1sXAQEW.js.map