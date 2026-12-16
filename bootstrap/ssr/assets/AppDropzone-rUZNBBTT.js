import { Box, Group, Input, Stack, ThemeIcon } from "@mantine/core";
import { Dropzone, IMAGE_MIME_TYPE, MS_EXCEL_MIME_TYPE, MS_POWERPOINT_MIME_TYPE, MS_WORD_MIME_TYPE, PDF_MIME_TYPE } from "@mantine/dropzone";
import { useState } from "react";
import { a as SectionCard, i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/forms/AppDropzone/AppDropzone.constants.ts
var APP_DROPZONE_PRESETS = {
	image: {
		accept: IMAGE_MIME_TYPE,
		maxSize: 0xa00000
	},
	document: {
		accept: [
			...MS_WORD_MIME_TYPE,
			...MS_EXCEL_MIME_TYPE,
			...MS_POWERPOINT_MIME_TYPE,
			...PDF_MIME_TYPE
		],
		maxSize: 0xa00000
	},
	pdf: {
		accept: PDF_MIME_TYPE,
		maxSize: 20971520
	},
	video: {
		accept: {
			"video/mp4": [".mp4"],
			"video/quicktime": [".mov"],
			"video/webm": [".webm"],
			"video/x-m4v": [".m4v"],
			"video/x-msvideo": [".avi"]
		},
		maxSize: 0x6400000
	}
};
var APP_DROPZONE_DEFAULTS = {
	maxSize: 5242880,
	maxFiles: 10,
	maxTotalSize: 52428800,
	multiple: true,
	preventDuplicates: true
};
// resources/js/shared/ui/forms/AppDropzone/AppDropzone.utils.ts
function formatFileSize(bytes) {
	if (bytes === 0) return "0 Bytes";
	const units = [
		"Bytes",
		"KB",
		"MB",
		"GB"
	];
	const index = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
	const size = bytes / Math.pow(1024, index);
	return `${Number(size.toFixed(2))} ${units[index]}`;
}
function getFileKey(file) {
	return [
		file.name,
		file.size,
		file.lastModified
	].join("-");
}
function isDuplicateFile(file, files) {
	const fileKey = getFileKey(file);
	return files.some((existingFile) => getFileKey(existingFile) === fileKey);
}
// resources/js/shared/ui/forms/AppDropzone/AppDropzone.tsx
function AppDropzone({ value, onChange, accept, maxSize = APP_DROPZONE_DEFAULTS.maxSize, maxFiles = APP_DROPZONE_DEFAULTS.maxFiles, maxTotalSize = APP_DROPZONE_DEFAULTS.maxTotalSize, multiple = APP_DROPZONE_DEFAULTS.multiple, disabled = false, loading = false, readOnly = false, preventDuplicates = APP_DROPZONE_DEFAULTS.preventDuplicates, label = "Tệp đính kèm", withAsterisk = false, description, placeholder, error, showFileList = true, showFileSize = true, validator, onReject, onRemove, className }) {
	const { t } = useTranslation();
	const [rejectionMessages, setRejectionMessages] = useState([]);
	const effectiveMaxFiles = multiple ? maxFiles : 1;
	const remainingFiles = multiple ? Math.max(effectiveMaxFiles - value.length, 0) : 1;
	const isDisabled = disabled || loading || readOnly || multiple && remainingFiles === 0;
	const totalSize = value.reduce((total, file) => total + file.size, 0);
	const handleDrop = (acceptedFiles) => {
		setRejectionMessages([]);
		const nextFiles = multiple ? [...value] : [];
		const rejected = [];
		let nextTotalSize = multiple ? totalSize : 0;
		acceptedFiles.forEach((file) => {
			if (!multiple && nextFiles.length >= 1) return;
			if (preventDuplicates && isDuplicateFile(file, multiple ? nextFiles : value)) {
				rejected.push(`${file.name}: ${t("validation.duplicateFile")}`);
				return;
			}
			if (multiple && nextFiles.length >= effectiveMaxFiles) {
				rejected.push(`${file.name}: ${t("validation.maxFilesReached")}`);
				return;
			}
			if (nextTotalSize + file.size > maxTotalSize) {
				rejected.push(`${file.name}: ${t("validation.maxTotalSizeExceeded")}`);
				return;
			}
			nextFiles.push(file);
			nextTotalSize += file.size;
		});
		if (nextFiles.length > 0 && (multiple ? nextFiles.length !== value.length : nextFiles[0] !== value[0])) onChange(nextFiles);
		setRejectionMessages(rejected);
	};
	const handleReject = (rejections) => {
		const messages = rejections.flatMap(({ file, errors }) => errors.map((item) => `${file.name}: ${item.message}`));
		setRejectionMessages(messages);
		onReject?.(rejections);
	};
	const handleRemove = (file) => {
		if (readOnly || disabled || loading) return;
		onChange(value.filter((item) => getFileKey(item) !== getFileKey(file)));
		onRemove?.(file);
		setRejectionMessages([]);
	};
	const renderFile = (file) => /* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Group, {
		justify: "space-between",
		wrap: "nowrap",
		children: [/* @__PURE__ */ jsxs(Group, {
			gap: "sm",
			wrap: "nowrap",
			style: {
				minWidth: 0,
				flex: 1
			},
			children: [/* @__PURE__ */ jsx(ThemeIcon, {
				variant: "light",
				color: "blue",
				size: "lg",
				children: /* @__PURE__ */ jsx(Icon, {
					name: "file",
					size: 18
				})
			}), /* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				style: { minWidth: 0 },
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "sm",
					fw: 500,
					truncate: true,
					children: file.name
				}), showFileSize && /* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: formatFileSize(file.size)
				})]
			})]
		}), !readOnly && /* @__PURE__ */ jsx(AppTooltip, {
			label: t("overlay.tooltip.delete"),
			children: /* @__PURE__ */ jsx(AppActionIcon, {
				variant: "light",
				color: "red",
				onClick: () => handleRemove(file),
				disabled: disabled || loading,
				"aria-label": t("actions.delete"),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "trash",
					size: 17
				})
			})
		})]
	}) }, getFileKey(file));
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		className,
		children: [
			/* @__PURE__ */ jsxs(Input.Wrapper, {
				label,
				withAsterisk,
				children: [/* @__PURE__ */ jsx(Dropzone, {
					accept,
					maxSize,
					maxFiles: remainingFiles,
					multiple,
					disabled: isDisabled,
					loading,
					validator,
					onDrop: handleDrop,
					onReject: handleReject,
					radius: "md",
					p: "xl",
					styles: (theme) => ({ root: {
						border: `1px dashed ${theme.colors.gray[4]}`,
						backgroundColor: "transparent",
						borderRadius: theme.radius.md,
						cursor: isDisabled ? "not-allowed" : "pointer"
					} }),
					children: /* @__PURE__ */ jsxs(Group, {
						justify: "center",
						gap: "md",
						mih: 130,
						style: { pointerEvents: "none" },
						children: [
							/* @__PURE__ */ jsx(Dropzone.Accept, { children: /* @__PURE__ */ jsx(ThemeIcon, {
								size: 52,
								radius: "xl",
								variant: "light",
								color: "blue",
								children: /* @__PURE__ */ jsx(Icon, {
									name: "cloudUpload",
									size: 28
								})
							}) }),
							/* @__PURE__ */ jsx(Dropzone.Reject, { children: /* @__PURE__ */ jsx(ThemeIcon, {
								size: 52,
								radius: "xl",
								variant: "light",
								color: "red",
								children: /* @__PURE__ */ jsx(Icon, {
									name: "fileX",
									size: 28
								})
							}) }),
							/* @__PURE__ */ jsx(Dropzone.Idle, { children: /* @__PURE__ */ jsx(ThemeIcon, {
								size: 52,
								radius: "xl",
								variant: "light",
								color: "gray",
								children: /* @__PURE__ */ jsx(Icon, {
									name: "upload",
									size: 28
								})
							}) }),
							/* @__PURE__ */ jsxs(Box, { children: [/* @__PURE__ */ jsx(AppText, {
								size: "sm",
								fw: 600,
								ta: "center",
								children: placeholder ?? t("input.labels.dropzonePlaceholder")
							}), /* @__PURE__ */ jsx(AppText, {
								size: "xs",
								c: "dimmed",
								ta: "center",
								mt: 5,
								children: description ?? t("input.labels.dropzoneDescription", {
									maxFiles,
									maxSize: formatFileSize(maxSize)
								})
							})] })
						]
					})
				}), error && /* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "red",
					style: { marginTop: 5 },
					children: error
				})]
			}),
			rejectionMessages.length > 0 && /* @__PURE__ */ jsx(Stack, {
				gap: 4,
				children: rejectionMessages.map((message, index) => /* @__PURE__ */ jsxs(Group, {
					gap: 6,
					children: [/* @__PURE__ */ jsx(Icon, {
						name: "fileX",
						size: 14,
						color: "var(--mantine-color-red-6)"
					}), /* @__PURE__ */ jsx(AppText, {
						size: "xs",
						c: "red",
						children: message
					})]
				}, `${message}-${index}`))
			}),
			showFileList && value.length > 0 && /* @__PURE__ */ jsxs(Stack, {
				gap: "xs",
				children: [
					/* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						children: [/* @__PURE__ */ jsxs(Group, {
							gap: 6,
							children: [/* @__PURE__ */ jsx(Icon, {
								name: "fileCheck",
								size: 16,
								color: "var(--mantine-color-green-6)"
							}), /* @__PURE__ */ jsx(AppText, {
								size: "sm",
								fw: 500,
								children: t("input.labels.filesSelected")
							})]
						}), /* @__PURE__ */ jsxs(AppText, {
							size: "xs",
							c: "dimmed",
							children: [
								value.length,
								"/",
								effectiveMaxFiles
							]
						})]
					}),
					value.map(renderFile),
					maxTotalSize !== void 0 && /* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "xs",
							c: "dimmed",
							children: t("input.labels.totalSizeFile")
						}), /* @__PURE__ */ jsxs(AppText, {
							size: "xs",
							c: "dimmed",
							children: [
								formatFileSize(totalSize),
								" /",
								" ",
								formatFileSize(maxTotalSize)
							]
						})]
					})
				]
			})
		]
	});
}
export { APP_DROPZONE_PRESETS as n, AppDropzone as t };

//# sourceMappingURL=AppDropzone-rUZNBBTT.js.map