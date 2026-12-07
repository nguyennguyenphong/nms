import { ActionIcon, Box, Combobox, Grid, Group, Image, Input, Loader, Popover, Progress, Skeleton, Stack, TagsInput, Text, TextInput, ThemeIcon, useCombobox, useMantineColorScheme } from "@mantine/core";
import { t as AppActions } from "./AppActions-CC8_CkCM.js";
import { a as AppText, i as Icon, n as SelectField, s as SectionCard$1 } from "./LanguageSwitcher-CBPFjzMr.js";
import { IconX } from "@tabler/icons-react";
import { useCallback, useEffect, useId, useMemo, useRef, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { n as NumberField, t as TextareaField } from "./TextareaField-CxVBuQoc.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { useForm, usePage } from "@inertiajs/react";
import { notifications } from "@mantine/notifications";
import { DatePickerInput, DateTimePicker, QuarterPickerInput, TimePicker, WeekPickerInput, YearPickerInput } from "@mantine/dates";
import { n as getDateLocaleConfig } from "../ssr.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
import { Dropzone, IMAGE_MIME_TYPE, MS_EXCEL_MIME_TYPE, MS_POWERPOINT_MIME_TYPE, MS_WORD_MIME_TYPE, PDF_MIME_TYPE } from "@mantine/dropzone";
import { i as AppTooltip } from "./PageHeader-JSF7mLti.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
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
// resources/js/shared/ui/forms/TinyMCEEditor/config/tinymceConfig.ts
var TINYMCE_FREE_PLUGINS = [
	"accordion",
	"advlist",
	"anchor",
	"autolink",
	"autosave",
	"charmap",
	"code",
	"codesample",
	"directionality",
	"emoticons",
	"fullscreen",
	"help",
	"image",
	"insertdatetime",
	"link",
	"lists",
	"media",
	"nonbreaking",
	"pagebreak",
	"preview",
	"quickbars",
	"searchreplace",
	"table",
	"visualblocks",
	"visualchars",
	"wordcount"
];
var TINYMCE_TOOLBARS = {
	basic: "undo redo | bold italic underline | bullist numlist | link removeformat",
	standard: "undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image uploadpdf table | removeformat code fullscreen",
	full: "undo redo restoredraft | blocks fontfamily fontsize lineheight | bold italic underline strikethrough subscript superscript | forecolor backcolor removeformat | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media uploadpdf table accordion blockquote hr nonbreaking pagebreak | codesample emoticons charmap insertdatetime anchor | ltr rtl | searchreplace visualblocks visualchars preview code fullscreen help"
};
function getTinyMceInitConfig(options) {
	return {
		target: options.target,
		...options.useGplLicense !== false ? { license_key: "gpl" } : {},
		menubar: options.menubar,
		plugins: TINYMCE_FREE_PLUGINS,
		toolbar: TINYMCE_TOOLBARS[options.toolbar],
		toolbar_mode: "sliding",
		contextmenu: "link image table",
		placeholder: options.placeholder,
		min_height: options.minHeight,
		...options.maxHeight ? { max_height: options.maxHeight } : {},
		resize: true,
		readonly: options.readOnly,
		skin: options.isDark ? "oxide-dark" : "oxide",
		content_css: options.isDark ? "dark" : "default",
		automatic_uploads: true,
		paste_data_images: true,
		file_picker_types: "file image media",
		image_advtab: true,
		image_caption: true,
		link_default_target: "_blank",
		link_assume_external_targets: true,
		autosave_ask_before_unload: false,
		autosave_interval: "30s",
		autosave_retention: "20m",
		quickbars_selection_toolbar: "bold italic | quicklink h2 h3 blockquote quickimage quicktable",
		quickbars_insert_toolbar: "quickimage quicktable hr pagebreak",
		font_size_formats: "12px 14px 15px 16px 18px 20px 24px 28px 32px 36px",
		branding: false,
		promotion: false,
		convert_urls: false,
		relative_urls: false,
		content_style: "body { font-family: Arial, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif; font-size: 15px; line-height: 1.6; } img { max-width: 100%; height: auto; }"
	};
}
// resources/js/shared/ui/forms/TinyMCEEditor/hooks/useTinyMceScript.ts
var JSDELIVR_TINYMCE_GPL_URL = "https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js";
var tinyMceLoadPromise = null;
var loadedSourceType = "gpl";
function resolveTinyMceSource(explicitKey) {
	const candidateKey = explicitKey?.trim() || "ue03ll1ig6xqo29t3s2gwq8kav4ni7dvpix9kmfop3xojhwa".trim();
	if (candidateKey !== "" && candidateKey !== "no-api-key") return {
		src: `https://cdn.tiny.cloud/1/${encodeURIComponent(candidateKey)}/tinymce/7/tinymce.min.js`,
		sourceType: "cloud"
	};
	return {
		src: JSDELIVR_TINYMCE_GPL_URL,
		sourceType: "gpl"
	};
}
function loadTinyMceScript(src, sourceType) {
	if (typeof window === "undefined") return Promise.resolve();
	if (window.tinymce) return Promise.resolve();
	if (tinyMceLoadPromise) return tinyMceLoadPromise;
	loadedSourceType = sourceType;
	tinyMceLoadPromise = new Promise((resolve, reject) => {
		const existingScript = document.querySelector(`script[data-tinymce-loader="true"]`);
		if (existingScript) {
			existingScript.addEventListener("load", () => resolve(), { once: true });
			existingScript.addEventListener("error", () => {
				tinyMceLoadPromise = null;
				reject(/* @__PURE__ */ new Error("Không thể tải TinyMCE từ CDN."));
			}, { once: true });
			return;
		}
		const script = document.createElement("script");
		script.src = src;
		script.referrerPolicy = "origin";
		script.async = true;
		script.dataset.tinymceLoader = "true";
		script.onload = () => resolve();
		script.onerror = () => {
			tinyMceLoadPromise = null;
			script.remove();
			reject(/* @__PURE__ */ new Error("Không thể tải TinyMCE. Vui lòng kiểm tra kết nối mạng hoặc cấu hình script."));
		};
		document.head.appendChild(script);
	});
	return tinyMceLoadPromise;
}
function useTinyMceScript(explicitApiKey) {
	const [ready, setReady] = useState(typeof window !== "undefined" && Boolean(window.tinymce));
	const [loadError, setLoadError] = useState(null);
	useEffect(() => {
		if (ready) return;
		const { src, sourceType } = resolveTinyMceSource(explicitApiKey);
		let cancelled = false;
		loadTinyMceScript(src, sourceType).then(() => {
			if (!cancelled) setReady(true);
		}).catch((err) => {
			if (!cancelled) setLoadError(err instanceof Error ? err.message : "Không thể khởi tạo TinyMCE.");
		});
		return () => {
			cancelled = true;
		};
	}, [explicitApiKey, ready]);
	return {
		ready,
		loadError,
		isGplSource: loadedSourceType === "gpl"
	};
}
// resources/js/shared/ui/forms/TipTapRichEditor/utils/uploadEditorFile.ts
var DEFAULT_UPLOAD_URL = "/admin/rich-editor/upload";
var MAX_IMAGE_BYTES = 5242880;
var MAX_MEDIA_BYTES = 0xa00000;
var MAX_VIDEO_BYTES = 52428800;
function resolveDefaultUploadUrl() {
	if (typeof window === "undefined") return DEFAULT_UPLOAD_URL;
	const firstSegment = window.location.pathname.split("/").filter(Boolean)[0];
	return firstSegment ? `/${firstSegment}/rich-editor/upload` : DEFAULT_UPLOAD_URL;
}
function getCsrfToken() {
	if (typeof document === "undefined") return "";
	return document.querySelector("meta[name=\"csrf-token\"]")?.content ?? "";
}
function validateFileBeforeUpload(file, kind, maxBytesOverride) {
	const maxBytes = maxBytesOverride ?? (kind === "image" ? MAX_IMAGE_BYTES : kind === "video" ? MAX_VIDEO_BYTES : MAX_MEDIA_BYTES);
	if (file.size > maxBytes) {
		const maxMb = Math.round(maxBytes / 1048576);
		throw new Error(`Dung lượng tệp vượt quá giới hạn ${maxMb}MB.`);
	}
	if (kind === "image" && file.type === "image/svg+xml") throw new Error("Không hỗ trợ tải lên tệp SVG vì lý do bảo mật.");
}
async function uploadEditorFile(file, kind, uploadUrl = resolveDefaultUploadUrl(), context, maxBytesOverride) {
	validateFileBeforeUpload(file, kind, maxBytesOverride);
	const formData = new FormData();
	formData.append("file", file);
	formData.append("kind", kind);
	if (context && context.trim() !== "") formData.append("context", context.trim());
	const csrfToken = getCsrfToken();
	const response = await fetch(uploadUrl, {
		method: "POST",
		headers: {
			Accept: "application/json",
			"X-Requested-With": "XMLHttpRequest",
			...csrfToken ? { "X-CSRF-TOKEN": csrfToken } : {}
		},
		body: formData,
		credentials: "same-origin"
	});
	const payload = await response.json().catch(() => null);
	if (!response.ok) {
		const firstValidationError = payload?.errors && typeof payload.errors === "object" ? Object.values(payload.errors).flat()[0] : null;
		const message = typeof firstValidationError === "string" && firstValidationError || payload?.message || "Tải tệp lên thất bại. Vui lòng thử lại.";
		throw new Error(message);
	}
	const url = payload?.data?.url;
	if (typeof url !== "string" || url.trim() === "") throw new Error("Máy chủ không trả về URL tệp hợp lệ.");
	return url;
}
// resources/js/shared/ui/forms/TinyMCEEditor/utils/uploadTinyMceFile.ts
var DEFAULT_MEDIA_CONFIG = {
	imageMaxFiles: 15,
	imageMaxSizeKb: 10240,
	documentMaxFiles: 3,
	documentMaxSizeKb: 20480,
	videoMaxFiles: 1,
	videoMaxSizeKb: 102400,
	audioMaxFiles: 2,
	audioMaxSizeKb: 30720
};
function resolveAcceptAttribute(filetype) {
	if (filetype === "image") return "image/*";
	if (filetype === "media") return "video/mp4,video/webm,video/ogg,video/quicktime,audio/mpeg,audio/mp3,audio/wav,.mp4,.webm,.ogg,.mov,.mp3,.wav";
	return "application/pdf,.pdf";
}
function resolveUploadKind(filetype, file) {
	if (filetype === "image") return "image";
	if (filetype === "media") return file.type.startsWith("audio/") ? "audio" : "video";
	return "attachment";
}
function countEditorMediaAndImages(html) {
	if (typeof DOMParser === "undefined" || !html) return {
		imageCount: 0,
		mediaCount: 0
	};
	const doc = new DOMParser().parseFromString(html, "text/html");
	return {
		imageCount: doc.querySelectorAll("img").length,
		mediaCount: doc.querySelectorAll("video, audio").length + Array.from(doc.querySelectorAll("a[href]")).filter((anchor) => {
			const href = (anchor.getAttribute("href") ?? "").toLowerCase();
			return /\.pdf(\?|$|#)/.test(href);
		}).length
	};
}
function resolveMaxBytesForKind(kind, mediaConfig) {
	if (kind === "image") return mediaConfig.imageMaxSizeKb * 1024;
	if (kind === "video") return mediaConfig.videoMaxSizeKb * 1024;
	if (kind === "audio") return mediaConfig.audioMaxSizeKb * 1024;
	return mediaConfig.documentMaxSizeKb * 1024;
}
function formatSizeMb(bytes) {
	return `${Math.round(bytes / 1048576 * 10) / 10}MB`;
}
function validateBeforeTinyMceUpload(file, kind, validation) {
	const { imageCount, mediaCount } = countEditorMediaAndImages(validation.getEditorHtml());
	const singleFileMaxBytes = resolveMaxBytesForKind(kind, validation.mediaConfig);
	if (kind === "image") {
		const effectiveMaxImages = validation.numberImage ?? validation.mediaConfig.imageMaxFiles;
		if (effectiveMaxImages <= 0 || imageCount + 1 > effectiveMaxImages) throw new Error(`Chỉ được phép chọn tối đa ${effectiveMaxImages} hình ảnh.`);
		if (file.size > singleFileMaxBytes) throw new Error(`Dung lượng mỗi hình ảnh không được vượt quá ${formatSizeMb(singleFileMaxBytes)}.`);
		const totalImageBudgetBytes = effectiveMaxImages * singleFileMaxBytes;
		if (validation.getUploadedImageBytes() + file.size > totalImageBudgetBytes) throw new Error(`Tổng dung lượng hình ảnh vượt quá giới hạn ${formatSizeMb(totalImageBudgetBytes)} (${effectiveMaxImages} ảnh × ${formatSizeMb(singleFileMaxBytes)}).`);
		return singleFileMaxBytes;
	}
	if (mediaCount + 1 > validation.maxMediaFiles) throw new Error(`Chỉ được phép tải lên tối đa ${validation.maxMediaFiles} tệp PDF, video hoặc âm thanh.`);
	if (file.size > singleFileMaxBytes) throw new Error(`Dung lượng tệp vượt quá giới hạn ${formatSizeMb(singleFileMaxBytes)}.`);
	return singleFileMaxBytes;
}
function showUploadErrorNotification(errorTitle, error, fallbackMessage, onUploadError) {
	const message = error instanceof Error ? error.message : fallbackMessage;
	notifications.show({
		title: errorTitle,
		message,
		color: "red"
	});
	onUploadError?.(error);
}
async function uploadTinyMceImage(options) {
	const file = new File([options.blob], options.filename || "image.png", { type: options.blob.type || "image/png" });
	try {
		const maxBytes = validateBeforeTinyMceUpload(file, "image", options.validation);
		const url = options.onImageUpload ? await options.onImageUpload(file) : await uploadEditorFile(file, "image", options.uploadUrl, options.uploadContext, maxBytes);
		options.validation.addUploadedImageBytes(file.size);
		return url;
	} catch (error) {
		showUploadErrorNotification(options.errorTitle, error, "Tải ảnh lên thất bại. Vui lòng thử lại.", options.onUploadError);
		throw error;
	}
}
function openTinyMceFilePicker(options) {
	const input = document.createElement("input");
	input.type = "file";
	input.accept = resolveAcceptAttribute(options.meta.filetype);
	input.onchange = async () => {
		const file = input.files?.[0];
		if (!file) return;
		const kind = resolveUploadKind(options.meta.filetype, file);
		try {
			const maxBytes = validateBeforeTinyMceUpload(file, kind, options.validation);
			const url = kind === "image" && options.onImageUpload ? await options.onImageUpload(file) : await uploadEditorFile(file, kind, options.uploadUrl, options.uploadContext, maxBytes);
			if (kind === "image") options.validation.addUploadedImageBytes(file.size);
			if (options.meta.filetype === "image") {
				options.callback(url, { alt: file.name });
				return;
			}
			if (options.meta.filetype === "media") {
				options.callback(url, { title: file.name });
				return;
			}
			options.callback(url, {
				text: file.name,
				title: file.name
			});
		} catch (error) {
			showUploadErrorNotification(options.errorTitle, error, "Tải tệp lên thất bại. Vui lòng thử lại.", options.onUploadError);
		}
	};
	input.click();
}
// resources/js/shared/ui/forms/TinyMCEEditor/TinyMCEEditor.tsx
function TinyMCEEditor({ label, description, placeholder, value, defaultValue = "", onChange, error, required = false, disabled = false, readOnly = false, toolbar = "full", minHeight = 420, maxHeight, menubar = true, apiKey, uploadUrl, uploadContext, onImageUpload, onUploadError, numberImage, maxMediaFiles = 3, className }) {
	const { t } = useTranslation();
	const { mediaConfig: sharedMediaConfig } = usePage().props;
	const { colorScheme } = useMantineColorScheme();
	const isDark = colorScheme === "dark";
	const textareaId = useId();
	const hostRef = useRef(null);
	const editorRef = useRef(null);
	const latestValueRef = useRef(value ?? defaultValue ?? "");
	const uploadedImageBytesRef = useRef(0);
	const isReadOnlyMode = disabled || readOnly;
	const readOnlyRef = useRef(isReadOnlyMode);
	const mediaConfig = sharedMediaConfig ?? DEFAULT_MEDIA_CONFIG;
	const callbacksRef = useRef({
		onChange,
		onImageUpload,
		onUploadError,
		errorTitle: t("notifications.error"),
		numberImage,
		maxMediaFiles,
		mediaConfig
	});
	const [mounted, setMounted] = useState(false);
	useEffect(() => {
		latestValueRef.current = value ?? defaultValue ?? "";
	}, [value, defaultValue]);
	useEffect(() => {
		readOnlyRef.current = isReadOnlyMode;
	}, [isReadOnlyMode]);
	useEffect(() => {
		callbacksRef.current = {
			onChange,
			onImageUpload,
			onUploadError,
			errorTitle: t("notifications.error"),
			numberImage,
			maxMediaFiles,
			mediaConfig
		};
	}, [
		onChange,
		onImageUpload,
		onUploadError,
		t,
		numberImage,
		maxMediaFiles,
		mediaConfig
	]);
	const { ready, loadError, isGplSource } = useTinyMceScript(apiKey);
	useEffect(() => {
		if (!ready || !hostRef.current) return;
		const tinymce = window.tinymce;
		if (!tinymce) return;
		let disposed = false;
		const targetEl = hostRef.current;
		const existingInstance = tinymce.get?.(targetEl.id);
		if (existingInstance) existingInstance.remove();
		const buildValidationContext = () => ({
			getEditorHtml: () => editorRef.current?.getContent() ?? "",
			numberImage: callbacksRef.current.numberImage,
			maxMediaFiles: callbacksRef.current.maxMediaFiles,
			mediaConfig: callbacksRef.current.mediaConfig,
			getUploadedImageBytes: () => uploadedImageBytesRef.current,
			addUploadedImageBytes: (bytes) => {
				uploadedImageBytesRef.current += bytes;
			}
		});
		const config = {
			...getTinyMceInitConfig({
				target: targetEl,
				placeholder,
				toolbar,
				minHeight,
				maxHeight,
				menubar,
				readOnly: readOnlyRef.current,
				isDark,
				useGplLicense: isGplSource
			}),
			images_upload_handler: (blobInfo) => uploadTinyMceImage({
				blob: blobInfo.blob(),
				filename: blobInfo.filename(),
				uploadUrl,
				uploadContext,
				onImageUpload: callbacksRef.current.onImageUpload,
				onUploadError: callbacksRef.current.onUploadError,
				errorTitle: callbacksRef.current.errorTitle,
				validation: buildValidationContext()
			}),
			file_picker_callback: (callback, _value, meta) => {
				openTinyMceFilePicker({
					callback,
					meta,
					uploadUrl,
					uploadContext,
					onImageUpload: callbacksRef.current.onImageUpload,
					onUploadError: callbacksRef.current.onUploadError,
					errorTitle: callbacksRef.current.errorTitle,
					validation: buildValidationContext()
				});
			},
			setup: (editor) => {
				editor.ui?.registry.addButton("uploadpdf", {
					icon: "new-document",
					text: "PDF",
					tooltip: "Tải lên tệp PDF",
					onAction: () => {
						openTinyMceFilePicker({
							meta: { filetype: "file" },
							uploadUrl,
							uploadContext,
							onUploadError: callbacksRef.current.onUploadError,
							errorTitle: callbacksRef.current.errorTitle,
							validation: buildValidationContext(),
							callback: (url, meta) => {
								const label = meta?.text || "Tải xuống PDF";
								const safeHref = url.replace(/"/g, "&quot;");
								const safeText = label.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
								editor.insertContent(`<a href="${safeHref}" target="_blank" rel="noopener noreferrer">${safeText}</a>`);
							}
						});
					}
				});
				editor.on("init", () => {
					if (disposed) return;
					if (latestValueRef.current) editor.setContent(latestValueRef.current);
					setMounted(true);
				});
				editor.on("change input undo redo blur", () => {
					if (!disposed) callbacksRef.current.onChange?.(editor.getContent());
				});
			}
		};
		tinymce.init(config).then((editors) => {
			const initializedEditor = editors[0] ?? null;
			if (disposed) {
				initializedEditor?.remove();
				return;
			}
			editorRef.current = initializedEditor;
		});
		return () => {
			disposed = true;
			setMounted(false);
			if (editorRef.current) {
				editorRef.current.remove();
				editorRef.current = null;
			} else if (targetEl.id) tinymce.get?.(targetEl.id)?.remove();
		};
	}, [
		ready,
		isDark,
		isGplSource,
		toolbar,
		minHeight,
		maxHeight,
		menubar,
		placeholder,
		uploadUrl,
		uploadContext
	]);
	useEffect(() => {
		const editor = editorRef.current;
		if (!editor || !mounted) return;
		editor.mode?.set(isReadOnlyMode ? "readonly" : "design");
	}, [isReadOnlyMode, mounted]);
	useEffect(() => {
		const editor = editorRef.current;
		if (!editor || !mounted || value === void 0) return;
		if (value !== editor.getContent()) editor.setContent(value);
	}, [value, mounted]);
	return /* @__PURE__ */ jsx(Input.Wrapper, {
		label,
		description,
		error,
		required,
		className,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: 6,
			mt: 4,
			children: [
				!mounted && !loadError && /* @__PURE__ */ jsx(Skeleton, {
					height: minHeight,
					radius: "md"
				}),
				loadError && /* @__PURE__ */ jsx(Text, {
					c: "red",
					size: "sm",
					children: loadError
				}),
				/* @__PURE__ */ jsx(Box, {
					style: {
						display: loadError ? "none" : "block",
						visibility: mounted ? "visible" : "hidden",
						height: mounted ? "auto" : 0,
						overflow: mounted ? "visible" : "hidden"
					},
					children: /* @__PURE__ */ jsx("textarea", {
						id: textareaId,
						ref: hostRef,
						defaultValue: value ?? defaultValue,
						style: {
							width: "100%",
							minHeight
						}
					})
				})
			]
		})
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventInformationSection.tsx
function EventInformationSection({ value, errors, categories, eventTypes, availableTags = [], onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard$1, {
		title: t("cards.eventInformation"),
		description: t("cards.eventInformationDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						autoFocus: true,
						label: t("input.labels.eventCategory"),
						placeholder: t("input.placeholders.eventCategory"),
						data: categories.map((category) => ({
							value: String(category.id),
							label: category.event_category_name,
							disabled: !category.is_active
						})),
						value: value.event_category_id || null,
						error: errors.event_category_id,
						onChange: (nextValue) => onChange("event_category_id", nextValue ?? ""),
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.eventName"),
						placeholder: t("input.placeholders.eventName"),
						required: true,
						value: value.title,
						error: errors.title,
						onChange: (event) => onChange("title", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.slug"),
						placeholder: t("input.placeholders.slug"),
						description: t("input.helptexts.slug"),
						value: value.slug,
						error: errors.slug,
						onChange: (event) => onChange("slug", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(AppCombobox, {
						required: true,
						label: t("input.labels.eventType"),
						placeholder: t("input.placeholders.eventType"),
						data: eventTypes,
						value: value.event_type || null,
						error: errors.event_type,
						onChange: (nextValue) => onChange("event_type", nextValue ?? ""),
						searchable: true,
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TagsInput, {
						label: t("templeEvent.tags"),
						placeholder: t("templeEvent.tagsPlaceholder"),
						description: t("templeEvent.tagsHelpText"),
						data: availableTags.map((tag) => tag.name),
						value: value.tags,
						error: errors.tags,
						onChange: (nextTags) => onChange("tags", nextTags),
						splitChars: [","],
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.description"),
						required: true,
						placeholder: t("input.placeholders.description"),
						value: value.description,
						error: errors.description,
						maxLength: 2e3,
						onChange: (event) => onChange("description", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TinyMCEEditor, {
						label: t("input.labels.content"),
						placeholder: t("input.placeholders.content"),
						value: value.content,
						onChange: (nextValue) => onChange("content", nextValue),
						error: errors.content,
						toolbar: "full",
						minHeight: 450,
						required: true,
						uploadContext: "temple-events"
					})
				})
			] })
		})
	});
}
// resources/js/shared/ui/forms/DateField/DateField.tsx
function DateField(props) {
	const { mode, label, description, error, required, withAsterisk, disabled, readOnly, clearable, placeholder, locale, value, defaultValue, onChange, className, style, name } = props;
	const pageProps = usePage().props;
	const effectiveLocale = locale ?? pageProps.locale ?? "vi";
	const localeConfig = getDateLocaleConfig(effectiveLocale);
	const [prevDefaultValue, setPrevDefaultValue] = useState(defaultValue);
	const [internalValue, setInternalValue] = useState(defaultValue ?? null);
	const [timePickerOpened, setTimePickerOpened] = useState(false);
	if (value === void 0 && defaultValue !== prevDefaultValue) {
		setPrevDefaultValue(defaultValue);
		setInternalValue(defaultValue ?? null);
	}
	const currentValue = value !== void 0 ? value : internalValue;
	const handleChange = (nextValue) => {
		if (value === void 0) setInternalValue(nextValue);
		onChange?.(nextValue);
	};
	const commonProps = {
		label,
		description,
		error,
		required,
		withAsterisk,
		disabled,
		readOnly,
		clearable,
		placeholder,
		locale: localeConfig.dayjsLocale,
		className,
		style
	};
	switch (mode) {
		case "time": {
			if (props.mode !== "time") return null;
			const { timePickerProps } = props;
			return /* @__PURE__ */ jsx(Input.Wrapper, {
				label,
				description,
				error,
				required,
				withAsterisk,
				className,
				style,
				children: /* @__PURE__ */ jsxs(Popover, {
					opened: timePickerOpened,
					onChange: setTimePickerOpened,
					position: "bottom-start",
					shadow: "md",
					withinPortal: true,
					disabled: disabled || readOnly,
					children: [/* @__PURE__ */ jsx(Popover.Target, { children: /* @__PURE__ */ jsx(TextInput, {
						name,
						value: currentValue ?? "",
						placeholder: placeholder ?? localeConfig.timePlaceholder,
						disabled,
						readOnly: true,
						rightSection: /* @__PURE__ */ jsx(Input.ClearButton, {
							onClick: () => handleChange(null),
							style: { display: clearable && currentValue ? void 0 : "none" }
						}),
						onClick: () => setTimePickerOpened(true)
					}) }), /* @__PURE__ */ jsx(Popover.Dropdown, { children: /* @__PURE__ */ jsx(TimePicker, {
						...timePickerProps,
						value: currentValue ?? "",
						onChange: (nextValue) => {
							handleChange(nextValue);
						},
						withSeconds: timePickerProps?.withSeconds
					}) })]
				})
			});
		}
		case "datetime": {
			const { dateTimePickerProps } = props;
			return /* @__PURE__ */ jsx(DateTimePicker, {
				valueFormat: localeConfig.dateTimeFormat,
				...dateTimePickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "year": {
			const { yearPickerProps } = props;
			return /* @__PURE__ */ jsx(YearPickerInput, {
				...yearPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "week": {
			const { weekPickerProps } = props;
			return /* @__PURE__ */ jsx(WeekPickerInput, {
				...weekPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		case "quarter": {
			const { quarterPickerProps } = props;
			return /* @__PURE__ */ jsx(QuarterPickerInput, {
				...quarterPickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
		default: {
			const datePickerProps = props.mode === "date" || props.mode === void 0 ? props.datePickerProps : void 0;
			return /* @__PURE__ */ jsx(DatePickerInput, {
				valueFormat: localeConfig.dateFormat,
				...datePickerProps,
				...commonProps,
				name,
				value: currentValue,
				defaultValue: void 0,
				onChange: handleChange,
				placeholder
			});
		}
	}
}
DateField.displayName = "DateField";
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventScheduleSection.tsx
function EventScheduleSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	const handleCoordinateChange = (field, nextValue, fallback) => {
		const parsedValue = Number(nextValue);
		onChange(field, Number.isFinite(parsedValue) ? parsedValue : fallback);
	};
	return /* @__PURE__ */ jsx(SectionCard$1, {
		title: t("cards.eventSchedule"),
		description: t("cards.eventScheduleDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "datetime",
						label: t("input.labels.startDate"),
						placeholder: t("input.placeholders.startDate"),
						value: value.start_date,
						onChange: (nextValue) => onChange("start_date", nextValue ?? ""),
						error: errors.start_date,
						required: true,
						dateTimePickerProps: {
							valueFormat: "DD-MM-YYYY HH:mm",
							timePickerProps: { format: "24h" },
							clearable: true
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "datetime",
						label: t("input.labels.endDate"),
						placeholder: t("input.placeholders.endDate"),
						value: value.end_date,
						onChange: (nextValue) => onChange("end_date", nextValue ?? ""),
						error: errors.end_date,
						required: true,
						dateTimePickerProps: {
							valueFormat: "DD-MM-YYYY HH:mm",
							timePickerProps: { format: "24h" },
							clearable: true
						}
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(TextareaField, {
						label: t("input.labels.location"),
						required: true,
						placeholder: t("input.placeholders.location"),
						value: value.location,
						error: errors.location,
						maxLength: 3e3,
						onChange: (event) => onChange("location", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.mapLatitude"),
						placeholder: t("input.placeholders.mapLatitude"),
						value: value.map_latitude,
						onChange: (nextValue) => handleCoordinateChange("map_latitude", nextValue, 9.015078095064544)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.mapLongitude"),
						placeholder: t("input.placeholders.mapLongitude"),
						value: value.map_longitude,
						onChange: (nextValue) => handleCoordinateChange("map_longitude", nextValue, 105.1891105688582)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventContactSection.tsx
function EventContactSection({ value, errors, required = false, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard$1, {
		title: t("cards.contactTempleEvent"),
		description: t("cards.contactTempleEventDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.contactPerson"),
						placeholder: t("input.placeholders.contactPerson"),
						required,
						value: value.contact_person,
						error: errors.contact_person,
						onChange: (event) => onChange("contact_person", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.contactPhone"),
						placeholder: t("input.placeholders.contactPhone"),
						required,
						value: value.contact_phone,
						error: errors.contact_phone,
						onChange: (event) => onChange("contact_phone", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.contactEmail"),
						placeholder: t("input.placeholders.contactEmail"),
						required,
						value: value.contact_email,
						error: errors.contact_email,
						onChange: (event) => onChange("contact_email", event.currentTarget.value)
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventConfigurationSection.tsx
function EventConfigurationSection({ value, errors, eventStatuses, onChange }) {
	const { t } = useTranslation();
	const handleMaxParticipantsChange = (nextValue) => {
		const parsed = typeof nextValue === "number" ? nextValue : Number(nextValue);
		onChange("max_participants", Number.isFinite(parsed) ? parsed : 0);
	};
	return /* @__PURE__ */ jsx(SectionCard$1, {
		title: t("cards.configurationTempleEvent"),
		description: t("cards.configurationTempleEventDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(SelectField, {
						label: t("input.labels.eventStatus"),
						required: true,
						placeholder: t("input.placeholders.eventStatus"),
						data: eventStatuses,
						value: value.status || null,
						error: errors.status,
						onChange: (nextValue) => onChange("status", nextValue ?? ""),
						clearable: true
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 6
					},
					children: /* @__PURE__ */ jsx(NumberField, {
						label: t("input.labels.maxParticipants"),
						placeholder: t("input.placeholders.maxParticipants"),
						min: 0,
						max: 1e5,
						value: value.max_participants,
						onChange: handleMaxParticipantsChange
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.requiresRegistration"),
						checked: value.requires_registration,
						onChange: (event) => onChange("requires_registration", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.requiresApproval"),
						checked: value.requires_approval,
						onChange: (event) => onChange("requires_approval", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isPublic"),
						checked: value.is_public,
						onChange: (event) => onChange("is_public", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isFeatured"),
						checked: value.is_featured,
						onChange: (event) => onChange("is_featured", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isBreaking"),
						checked: value.is_breaking,
						onChange: (event) => onChange("is_breaking", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.isRepeatedMonthly"),
						checked: value.is_repeated,
						onChange: (event) => onChange("is_repeated", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowComment"),
						checked: value.allow_comment,
						onChange: (event) => onChange("allow_comment", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowShare"),
						checked: value.allow_share,
						onChange: (event) => onChange("allow_share", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowDownload"),
						checked: value.allow_download,
						onChange: (event) => onChange("allow_download", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(CheckboxField, {
						label: t("input.labels.allowPrint"),
						checked: value.allow_print,
						onChange: (event) => onChange("allow_print", event.currentTarget.checked)
					})
				})
			] })
		})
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
		accept: { "video/mp4": [".mp4"] },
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
function AppDropzone({ value, onChange, accept, maxSize = APP_DROPZONE_DEFAULTS.maxSize, maxFiles = APP_DROPZONE_DEFAULTS.maxFiles, maxTotalSize = APP_DROPZONE_DEFAULTS.maxTotalSize, multiple = APP_DROPZONE_DEFAULTS.multiple, disabled = false, loading = false, readOnly = false, preventDuplicates = APP_DROPZONE_DEFAULTS.preventDuplicates, label = "Tệp đính kèm", description, placeholder, error, showFileList = true, showFileSize = true, validator, onReject, onRemove, className }) {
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
	const renderFile = (file) => /* @__PURE__ */ jsx(SectionCard$1, { children: /* @__PURE__ */ jsxs(Group, {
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
			label && /* @__PURE__ */ jsx(AppText, {
				size: "sm",
				fw: 500,
				children: label
			}),
			/* @__PURE__ */ jsx(Dropzone, {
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
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventMediaSection.tsx
function resolveExistingUrl(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function MediaFieldWithPreview({ field, removeField, mediaValue, label, description, error, onChange }) {
	const { t } = useTranslation();
	const objectUrl = useMemo(() => mediaValue instanceof File ? URL.createObjectURL(mediaValue) : null, [mediaValue]);
	useEffect(() => {
		return () => {
			if (objectUrl) URL.revokeObjectURL(objectUrl);
		};
	}, [objectUrl]);
	const previewUrl = mediaValue instanceof File ? objectUrl : typeof mediaValue === "string" && mediaValue.trim() !== "" ? resolveExistingUrl(mediaValue) : null;
	const handleClear = () => {
		onChange(field, null);
		if (typeof mediaValue === "string") onChange(removeField, true);
	};
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "sm",
		children: [/* @__PURE__ */ jsx(AppDropzone, {
			value: mediaValue instanceof File ? [mediaValue] : [],
			onChange: (files) => {
				const nextFile = files[0] ?? null;
				onChange(field, nextFile);
				if (nextFile) onChange(removeField, false);
			},
			accept: APP_DROPZONE_PRESETS.image.accept,
			maxSize: 5242880,
			maxFiles: 1,
			maxTotalSize: 5242880,
			multiple: false,
			label,
			description,
			error,
			showFileList: false
		}), previewUrl && /* @__PURE__ */ jsxs(Box, {
			className: "relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900",
			children: [/* @__PURE__ */ jsx(Image, {
				src: previewUrl,
				alt: label,
				radius: "md",
				h: 180,
				w: "100%",
				fit: "cover"
			}), /* @__PURE__ */ jsxs(Group, {
				justify: "space-between",
				align: "center",
				mt: "xs",
				px: 4,
				children: [/* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					truncate: true,
					className: "max-w-[85%]",
					children: mediaValue instanceof File ? mediaValue.name : mediaValue
				}), /* @__PURE__ */ jsx(AppTooltip, {
					label: t("actions.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(ActionIcon, {
						variant: "light",
						color: "red",
						size: "sm",
						radius: "xl",
						"aria-label": `${t("actions.delete")} ${label}`,
						onClick: handleClear,
						children: /* @__PURE__ */ jsx(IconX, { size: 14 })
					})
				})]
			})]
		})]
	});
}
function EventMediaSection({ value, errors = {}, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.eventMedia"),
		description: t("cards.eventMediaDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(MediaFieldWithPreview, {
					field: "thumbnail",
					removeField: "remove_thumbnail",
					mediaValue: value.thumbnail,
					label: t("input.labels.thumbnail"),
					description: t("input.helptexts.thumbnailEvent"),
					error: errors.thumbnail,
					onChange
				})
			}), /* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(MediaFieldWithPreview, {
					field: "banner",
					removeField: "remove_banner",
					mediaValue: value.banner,
					label: t("input.labels.banner"),
					description: t("input.helptexts.bannerEvent"),
					error: errors.banner,
					onChange
				})
			})] })
		})
	});
}
// resources/js/shared/ui/forms/SeoFields/SeoFields.utils.ts
var SEO_LIMITS = {
	title: {
		min: 30,
		max: 60
	},
	description: {
		min: 120,
		max: 160
	}
};
function getSeoLengthStatus(value, min, max) {
	if (value.length < min) return "short";
	if (value.length > max) return "long";
	return "optimal";
}
// resources/js/shared/ui/forms/SeoFields/SeoFields.tsx
function SeoFields({ value, onChange, disabled = false, readOnly = false, errors = {}, showCharacterCount = true }) {
	const { t } = useTranslation();
	const updateField = useCallback((field, fieldValue) => {
		onChange({
			...value,
			[field]: fieldValue
		});
	}, [value, onChange]);
	const titleStatus = getSeoLengthStatus(value.meta_title, SEO_LIMITS.title.min, SEO_LIMITS.title.max);
	const descriptionStatus = getSeoLengthStatus(value.meta_description, SEO_LIMITS.description.min, SEO_LIMITS.description.max);
	const getStatusColor = (status) => {
		switch (status) {
			case "optimal": return "green";
			case "long": return "red";
			default: return "yellow";
		}
	};
	const getStatusLabel = (status) => {
		switch (status) {
			case "optimal": return t("validation.lengthOptimal");
			case "long": return t("validation.lengthTooLong");
			default: return t("validation.lengthTooShort");
		}
	};
	const titleProgress = Math.min(value.meta_title.length / SEO_LIMITS.title.max * 100, 100);
	const descriptionProgress = Math.min(value.meta_description.length / SEO_LIMITS.description.max * 100, 100);
	return /* @__PURE__ */ jsx(Fragment, { children: /* @__PURE__ */ jsxs(Stack, {
		gap: "md",
		children: [
			/* @__PURE__ */ jsx(TextField, {
				label: t("input.labels.metaTitle"),
				description: t("input.helptexts.metaTitle"),
				placeholder: t("input.placeholders.metaTitle"),
				value: value.meta_title,
				onChange: (event) => updateField("meta_title", event.currentTarget.value),
				error: errors.meta_title,
				disabled,
				readOnly,
				maxLength: 70
			}),
			showCharacterCount && /* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				children: [/* @__PURE__ */ jsx(Progress, {
					value: titleProgress,
					color: getStatusColor(titleStatus),
					size: "xs"
				}), /* @__PURE__ */ jsxs(Group, {
					justify: "space-between",
					children: [/* @__PURE__ */ jsx(AppText, {
						size: "xs",
						c: "dimmed",
						children: getStatusLabel(titleStatus)
					}), /* @__PURE__ */ jsxs(AppText, {
						size: "xs",
						c: "dimmed",
						children: [
							value.meta_title.length,
							"/",
							SEO_LIMITS.title.max,
							" ",
							t("validation.characters")
						]
					})]
				})]
			}),
			/* @__PURE__ */ jsx(TextField, {
				label: t("input.labels.metaSlug"),
				description: t("input.helptexts.metaSlug"),
				placeholder: t("input.placeholders.metaSlug"),
				value: value.meta_slug,
				onChange: (event) => updateField("meta_slug", event.currentTarget.value),
				error: errors.meta_slug,
				disabled,
				readOnly
			}),
			/* @__PURE__ */ jsx(TextareaField, {
				label: t("input.labels.metaDescription"),
				description: t("input.helptexts.metaDescription"),
				placeholder: t("input.placeholders.metaDescription"),
				value: value.meta_description,
				onChange: (event) => updateField("meta_description", event.currentTarget.value),
				error: errors.meta_description,
				disabled,
				readOnly,
				minRows: 4,
				maxRows: 8,
				autosize: true
			}),
			showCharacterCount && /* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				children: [/* @__PURE__ */ jsx(Progress, {
					value: descriptionProgress,
					color: getStatusColor(descriptionStatus),
					size: "xs"
				}), /* @__PURE__ */ jsxs(Group, {
					justify: "space-between",
					children: [/* @__PURE__ */ jsx(AppText, {
						size: "xs",
						c: "dimmed",
						children: getStatusLabel(descriptionStatus)
					}), /* @__PURE__ */ jsxs(AppText, {
						size: "xs",
						c: "dimmed",
						children: [
							value.meta_description.length,
							"/",
							SEO_LIMITS.description.max,
							" ",
							t("validation.characters")
						]
					})]
				})]
			}),
			/* @__PURE__ */ jsx(TagsInput, {
				label: t("input.labels.metaKeywords"),
				description: t("input.helptexts.metaKeywords"),
				placeholder: t("input.placeholders.metaKeywords"),
				value: value.meta_keywords,
				onChange: (keywords) => updateField("meta_keywords", keywords),
				error: errors.meta_keywords,
				disabled,
				readOnly,
				clearable: true,
				splitChars: [","]
			}),
			/* @__PURE__ */ jsx(TextField, {
				label: t("input.labels.canonicalUrl"),
				description: t("input.helptexts.canonicalUrl"),
				placeholder: t("input.placeholders.canonicalUrl"),
				value: value.canonical_url,
				onChange: (event) => updateField("canonical_url", event.currentTarget.value),
				error: errors.canonical_url,
				disabled,
				readOnly
			})
		]
	}) });
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventSeoSection.tsx
function EventSeoSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard$1, {
		title: t("cards.seoTitle"),
		description: t("cards.seoDescription"),
		children: /* @__PURE__ */ jsx(SeoFields, {
			value,
			onChange,
			errors
		})
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/utils/getTempleEventFormData.ts
function getTempleEventFormData(item, defaultContact) {
	return {
		event_category_id: item?.event_category_id ? String(item.event_category_id) : "",
		title: item?.title ?? "",
		slug: item?.slug ?? "",
		event_type: item?.event_type ?? "",
		description: item?.description ?? "",
		content: item?.content ?? "",
		start_date: item?.start_date ?? "",
		end_date: item?.end_date ?? "",
		location: item?.location ?? "",
		map_latitude: item?.map_latitude ?? 9.015078095064544,
		map_longitude: item?.map_longitude ?? 105.1891105688582,
		contact_person: item?.contact_person ?? defaultContact?.contact_person ?? "",
		contact_phone: item?.contact_phone ?? defaultContact?.contact_phone ?? "",
		contact_email: item?.contact_email ?? defaultContact?.contact_email ?? "",
		status: item?.status ?? "published",
		max_participants: item?.max_participants ?? 0,
		requires_registration: item?.requires_registration ?? false,
		requires_approval: item?.requires_approval ?? false,
		is_public: item?.is_public ?? false,
		is_featured: item?.is_featured ?? false,
		is_breaking: item?.is_breaking ?? false,
		is_repeated: item?.is_repeated ?? false,
		allow_comment: item?.allow_comment ?? false,
		allow_share: item?.allow_share ?? false,
		allow_download: item?.allow_download ?? false,
		allow_print: item?.allow_print ?? false,
		thumbnail: item?.thumbnail ?? null,
		banner: item?.banner ?? null,
		remove_thumbnail: false,
		remove_banner: false,
		meta_title: item?.meta_title ?? "",
		meta_slug: item?.meta_slug ?? "",
		meta_description: item?.meta_description ?? "",
		meta_keywords: item?.meta_keywords ?? [],
		canonical_url: item?.canonical_url ?? "",
		tags: item?.tag_names ?? item?.tags?.map((tag) => tag.name) ?? [],
		version: item?.version
	};
}
// resources/js/features/admin/temple-event/components/TempleEventForm/hooks/useTempleEventForm.ts
function useTempleEventForm({ item, defaultContact, actionUrl }) {
	const form = useForm(getTempleEventFormData(item, defaultContact));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getTempleEventFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		if (item) {
			form.transform((data) => ({
				...data,
				_method: "put"
			}));
			form.post(actionUrl, {
				preserveScroll: true,
				forceFormData: true
			});
			return;
		}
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
// resources/js/features/admin/temple-event/components/TempleEventForm/TempleEventForm.tsx
function TempleEventForm({ item, categories, eventTypes, eventStatuses, availableTags, defaultContact, contactRequired, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const isContactRequired = contactRequired ?? (!item && !defaultContact?.contact_person?.trim() && !defaultContact?.contact_phone?.trim() && !defaultContact?.contact_email?.trim());
	const { form, submit } = useTempleEventForm({
		item,
		defaultContact,
		actionUrl
	});
	return /* @__PURE__ */ jsx("form", {
		onSubmit: submit,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(EventInformationSection, {
					value: form.data,
					errors: form.errors,
					categories,
					eventTypes,
					availableTags,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventScheduleSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventContactSection, {
					value: form.data,
					errors: form.errors,
					required: isContactRequired,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventConfigurationSection, {
					value: form.data,
					errors: form.errors,
					eventStatuses,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventMediaSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(EventSeoSection, {
					value: {
						meta_title: form.data.meta_title,
						meta_slug: form.data.meta_slug,
						meta_description: form.data.meta_description,
						meta_keywords: form.data.meta_keywords,
						canonical_url: form.data.canonical_url
					},
					onChange: (value) => {
						form.setData((current) => ({
							...current,
							...value
						}));
					},
					errors: form.errors
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: indexUrl,
						label: t("actions.backToList")
					},
					save: {
						loading: form.processing,
						label: t("actions.save")
					},
					delete: item && deleteUrl ? {
						show: true,
						href: deleteUrl,
						label: t("actions.delete")
					} : false,
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		})
	});
}
export { TempleEventForm as t };

//# sourceMappingURL=TempleEventForm-B_kGKwt7.js.map