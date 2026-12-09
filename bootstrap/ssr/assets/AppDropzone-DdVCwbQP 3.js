import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { i as AppTooltip } from "./PageHeader-DS4L4a9T.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { ActionIcon, Box, Combobox, Group, Input, Loader, Stack, Text, TextInput, ThemeIcon, useCombobox } from "@mantine/core";
import { useMemo, useState } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
import { IconX } from "@tabler/icons-react";
import { Dropzone, IMAGE_MIME_TYPE, MS_EXCEL_MIME_TYPE, MS_POWERPOINT_MIME_TYPE, MS_WORD_MIME_TYPE, PDF_MIME_TYPE } from "@mantine/dropzone";
// resources/js/shared/ui/combobox/AppCombobox.tsx
function normalize(value) {
	return value.trim().toLocaleLowerCase();
}
function AppCombobox({ data, value, defaultValue = null, onChange, searchable = true, searchValue, onSearchChange, filterOptions = true, clearable = false, loading = false, emptyMessage = "No results found", loadingMessage = "Loading...", maxDropdownHeight = 280, dropdownWidth, renderOption, onDropdownOpen, onDropdownClose, placeholder = "Select an option", disabled, readOnly, ...inputProps }) {
	const [internalValue, setInternalValue] = useState(defaultValue);
	const [internalSearch, setInternalSearch] = useState("");
	const isControlled = value !== void 0;
	const selectedValue = isControlled ? value : internalValue;
	const isSearchControlled = searchValue !== void 0;
	const currentSearch = isSearchControlled ? searchValue : internalSearch;
	const selectedOption = useMemo(() => data.find((item) => item.value === selectedValue) ?? null, [data, selectedValue]);
	const setSearch = (nextValue) => {
		if (!isSearchControlled) setInternalSearch(nextValue);
		onSearchChange?.(nextValue);
	};
	const setValue = (nextValue) => {
		if (!isControlled) setInternalValue(nextValue);
		onChange?.(nextValue);
	};
	const combobox = useCombobox({
		onDropdownOpen: () => {
			onDropdownOpen?.();
		},
		onDropdownClose: () => {
			combobox.resetSelectedOption();
			onDropdownClose?.();
		}
	});
	const filteredData = useMemo(() => {
		if (!searchable || !filterOptions) return data;
		const query = normalize(currentSearch);
		if (!query) return data;
		return data.filter((item) => {
			return normalize([
				item.label,
				item.value,
				...item.keywords ?? []
			].join(" ")).includes(query);
		});
	}, [
		data,
		currentSearch,
		searchable,
		filterOptions
	]);
	const groupedData = useMemo(() => {
		const groups = /* @__PURE__ */ new Map();
		filteredData.forEach((item) => {
			const groupName = item.group ?? "";
			if (!groups.has(groupName)) groups.set(groupName, []);
			groups.get(groupName).push(item);
		});
		return Array.from(groups.entries());
	}, [filteredData]);
	const handleSelect = (nextValue) => {
		const option = data.find((item) => item.value === nextValue);
		if (!option || option.disabled) return;
		setValue(nextValue);
		setSearch("");
		combobox.closeDropdown();
	};
	const handleClear = () => {
		setValue(null);
		setSearch("");
		combobox.resetSelectedOption();
	};
	const options = groupedData.map(([groupName, items]) => {
		const optionElements = items.map((item) => {
			const selected = item.value === selectedValue;
			return /* @__PURE__ */ jsx(Combobox.Option, {
				value: item.value,
				disabled: item.disabled,
				active: selected,
				children: renderOption ? renderOption(item, selected) : /* @__PURE__ */ jsxs(Group, {
					gap: "sm",
					wrap: "nowrap",
					justify: "space-between",
					children: [/* @__PURE__ */ jsxs(Group, {
						gap: "sm",
						wrap: "nowrap",
						style: { minWidth: 0 },
						children: [item.leftSection, /* @__PURE__ */ jsxs("div", {
							style: { minWidth: 0 },
							children: [/* @__PURE__ */ jsx(Text, {
								size: "sm",
								children: item.label
							}), item.description && /* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								children: item.description
							})]
						})]
					}), item.rightSection]
				})
			}, item.value);
		});
		if (!groupName) return optionElements;
		return /* @__PURE__ */ jsx(Combobox.Group, {
			label: groupName,
			children: optionElements
		}, groupName);
	});
	const handleSearchChange = (nextValue) => {
		setSearch(nextValue);
		combobox.openDropdown();
		combobox.updateSelectedOptionIndex();
	};
	const inputValue = searchable ? currentSearch || selectedOption?.label || "" : selectedOption?.label ?? "";
	return /* @__PURE__ */ jsxs(Combobox, {
		store: combobox,
		onOptionSubmit: handleSelect,
		position: "bottom-start",
		width: dropdownWidth,
		shadow: "md",
		withinPortal: true,
		children: [/* @__PURE__ */ jsx(Combobox.Target, { children: /* @__PURE__ */ jsx(TextInput, {
			...inputProps,
			value: inputValue,
			placeholder,
			disabled,
			readOnly: readOnly || !searchable,
			onChange: (event) => handleSearchChange(event.currentTarget.value),
			onClick: () => combobox.openDropdown(),
			onFocus: () => combobox.openDropdown(),
			onBlur: () => {
				combobox.closeDropdown();
				setSearch("");
			},
			rightSection: loading ? /* @__PURE__ */ jsx(Loader, { size: "xs" }) : clearable && selectedValue ? /* @__PURE__ */ jsx(ActionIcon, {
				variant: "subtle",
				color: "gray",
				size: "sm",
				"aria-label": "Clear selection",
				onMouseDown: (event) => event.preventDefault(),
				onClick: handleClear,
				disabled: disabled || readOnly,
				children: /* @__PURE__ */ jsx(IconX, { size: 14 })
			}) : /* @__PURE__ */ jsx(Combobox.Chevron, {}),
			rightSectionPointerEvents: "all"
		}) }), /* @__PURE__ */ jsx(Combobox.Dropdown, { children: /* @__PURE__ */ jsx(Combobox.Options, {
			mah: maxDropdownHeight,
			style: { overflowY: "auto" },
			onMouseDown: (event) => event.preventDefault(),
			children: loading ? /* @__PURE__ */ jsx(Combobox.Empty, { children: loadingMessage }) : filteredData.length === 0 ? /* @__PURE__ */ jsx(Combobox.Empty, { children: emptyMessage }) : options
		}) })]
	});
}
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
				variant: "subtle",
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
			/* @__PURE__ */ jsx(Input.Wrapper, {
				label,
				withAsterisk,
				children: /* @__PURE__ */ jsx(Dropzone, {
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
				})
			}),
			error && /* @__PURE__ */ jsx(AppText, {
				size: "xs",
				c: "red",
				children: error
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
export { APP_DROPZONE_PRESETS as n, AppCombobox as r, AppDropzone as t };

//# sourceMappingURL=AppDropzone-DdVCwbQP.js.map