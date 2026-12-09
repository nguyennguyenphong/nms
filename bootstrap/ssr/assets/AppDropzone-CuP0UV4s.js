import { n as getDateLocaleConfig } from "../ssr.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { a as AppText, o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
import { i as AppTooltip } from "./PageHeader-DS4L4a9T.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { usePage } from "@inertiajs/react";
import { ActionIcon, Box, Combobox, Group, Input, Loader, Popover, Skeleton, Stack, Text, TextInput, ThemeIcon, useCombobox, useMantineColorScheme } from "@mantine/core";
import { notifications } from "@mantine/notifications";
import { useEffect, useId, useMemo, useRef, useState } from "react";
import { DatePickerInput, DateTimePicker, QuarterPickerInput, TimePicker, WeekPickerInput, YearPickerInput } from "@mantine/dates";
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
export { AppCombobox as a, TinyMCEEditor as i, APP_DROPZONE_PRESETS as n, DateField as r, AppDropzone as t };

//# sourceMappingURL=AppDropzone-CuP0UV4s.js.map