import { ActionIcon, Alert, Box, Button, Checkbox, ColorInput, Combobox, Divider, FileInput, Grid, Group, Input, Loader, Modal, NavLink, Paper, Popover, Progress, Stack, Tabs, TagsInput, Text, TextInput, ThemeIcon, Tooltip, UnstyledButton, useCombobox } from "@mantine/core";
import { t as AppActions } from "./AppActions-C12JaF24.js";
import { a as AppText, c as useTranslation, i as Icon, n as SelectField, s as SectionCard } from "./LanguageSwitcher-vm2HBr4h.js";
import { IconAlertCircle, IconFileUpload, IconLink, IconUpload, IconVideo, IconVolume, IconX } from "@tabler/icons-react";
import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { n as NumberField, t as TextareaField } from "./TextareaField-CxVBuQoc.js";
import { notifications } from "@mantine/notifications";
import { RichTextEditor } from "@mantine/tiptap";
import { useEditor } from "@tiptap/react";
import StarterKit from "@tiptap/starter-kit";
import Image$1 from "@tiptap/extension-image";
import Audio from "@tiptap/extension-audio";
import Youtube from "@tiptap/extension-youtube";
import { Twitch } from "@tiptap/extension-twitch";
import Highlight from "@tiptap/extension-highlight";
import TextAlign from "@tiptap/extension-text-align";
import { TextStyleKit } from "@tiptap/extension-text-style";
import { Superscript } from "@tiptap/extension-superscript";
import { Subscript } from "@tiptap/extension-subscript";
import Emoji, { gitHubEmojis } from "@tiptap/extension-emoji";
import TaskList from "@tiptap/extension-task-list";
import TaskItem from "@tiptap/extension-task-item";
import Typography from "@tiptap/extension-typography";
import FileHandler from "@tiptap/extension-file-handler";
import Mention from "@tiptap/extension-mention";
import { CharacterCount, Focus, Placeholder } from "@tiptap/extensions";
import { TableOfContents } from "@tiptap/extension-table-of-contents";
import { TableKit } from "@tiptap/extension-table";
import CodeBlockLowlight from "@tiptap/extension-code-block-lowlight";
import { common, createLowlight } from "lowlight";
import { Details, DetailsContent, DetailsSummary } from "@tiptap/extension-details";
import { Mathematics } from "@tiptap/extension-mathematics";
import InvisibleCharacters from "@tiptap/extension-invisible-characters";
import { UniqueID } from "@tiptap/extension-unique-id";
import { Node, mergeAttributes } from "@tiptap/core";
import { i as AppTooltip } from "./PageHeader-D7BxKBo6.js";
import { t as AppActionIcon } from "./AppActionIcon-BsPu5myP.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { useForm, usePage } from "@inertiajs/react";
import { DatePickerInput, DateTimePicker, QuarterPickerInput, TimePicker, WeekPickerInput, YearPickerInput } from "@mantine/dates";
import { n as getDateLocaleConfig } from "../ssr.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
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
// resources/js/shared/ui/forms/TipTapRichEditor/utils/uploadEditorFile.ts
var DEFAULT_UPLOAD_URL = "/admin/rich-editor/upload";
var MAX_IMAGE_BYTES = 5242880;
var MAX_MEDIA_BYTES = 0xa00000;
function resolveDefaultUploadUrl() {
	if (typeof window === "undefined") return DEFAULT_UPLOAD_URL;
	const firstSegment = window.location.pathname.split("/").filter(Boolean)[0];
	return firstSegment ? `/${firstSegment}/rich-editor/upload` : DEFAULT_UPLOAD_URL;
}
function getCsrfToken() {
	if (typeof document === "undefined") return "";
	return document.querySelector("meta[name=\"csrf-token\"]")?.content ?? "";
}
function validateFileBeforeUpload(file, kind) {
	const maxBytes = kind === "image" ? MAX_IMAGE_BYTES : MAX_MEDIA_BYTES;
	if (file.size > maxBytes) {
		const maxMb = Math.round(maxBytes / 1048576);
		throw new Error(`Dung lượng tệp vượt quá giới hạn ${maxMb}MB.`);
	}
	if (kind === "image" && file.type === "image/svg+xml") throw new Error("Không hỗ trợ tải lên tệp SVG vì lý do bảo mật.");
}
async function uploadEditorFile(file, kind, uploadUrl = resolveDefaultUploadUrl(), context) {
	validateFileBeforeUpload(file, kind);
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
// resources/js/shared/ui/extentions/tiptap/extensions/PdfEmbed.ts
var PdfEmbed = Node.create({
	name: "pdfEmbed",
	group: "block",
	atom: true,
	selectable: true,
	draggable: true,
	addAttributes() {
		return {
			src: { default: null },
			title: { default: "PDF document" },
			width: { default: "100%" },
			height: { default: "640px" }
		};
	},
	parseHTML() {
		return [{ tag: "div[data-type=\"pdf-embed\"]" }];
	},
	renderHTML({ HTMLAttributes }) {
		const { src, title, width, height } = HTMLAttributes;
		return [
			"div",
			mergeAttributes({
				"data-type": "pdf-embed",
				class: "tiptap-pdf-embed"
			}),
			["iframe", {
				src,
				title,
				width,
				height,
				loading: "lazy",
				referrerpolicy: "no-referrer"
			}]
		];
	},
	addCommands() {
		return { insertPdfEmbed: (attributes) => ({ commands }) => commands.insertContent({
			type: this.name,
			attrs: attributes
		}) };
	}
});
// resources/js/shared/ui/extentions/tiptap/extensions/FileAttachment.ts
var FileAttachment = Node.create({
	name: "fileAttachment",
	group: "block",
	atom: true,
	selectable: true,
	draggable: true,
	addAttributes() {
		return {
			url: { default: null },
			fileName: { default: "Tệp đính kèm" },
			mimeType: { default: "application/octet-stream" },
			fileSize: { default: null }
		};
	},
	parseHTML() {
		return [{ tag: "div[data-type=\"file-attachment\"]" }];
	},
	renderHTML({ HTMLAttributes }) {
		const { url, fileName, mimeType, fileSize } = HTMLAttributes;
		const sizeLabel = typeof fileSize === "number" ? `${(fileSize / 1024 / 1024).toFixed(2)} MB` : "";
		return [
			"div",
			mergeAttributes({
				"data-type": "file-attachment",
				class: "tiptap-file-attachment",
				"data-mime-type": mimeType,
				"data-file-size": fileSize
			}),
			[
				"a",
				{
					href: url,
					target: "_blank",
					rel: "noopener noreferrer",
					download: fileName
				},
				fileName
			],
			...sizeLabel ? [[
				"span",
				{},
				` (${sizeLabel})`
			]] : []
		];
	},
	addCommands() {
		return { insertFileAttachment: (attributes) => ({ commands }) => commands.insertContent({
			type: this.name,
			attrs: attributes
		}) };
	}
});
// resources/js/shared/ui/extentions/tiptap/createTipTapExtensions.ts
var lowlight = createLowlight(common);
function createTipTapExtensions(options = {}) {
	const extensions = [
		StarterKit.configure({
			codeBlock: false,
			heading: { levels: [
				1,
				2,
				3,
				4,
				5,
				6
			] },
			link: {
				openOnClick: false,
				autolink: true,
				linkOnPaste: true,
				HTMLAttributes: {
					target: "_blank",
					rel: "noopener noreferrer"
				}
			}
		}),
		TextStyleKit.configure({
			backgroundColor: { types: ["textStyle"] },
			color: { types: ["textStyle"] },
			fontFamily: { types: ["textStyle"] },
			fontSize: { types: ["textStyle"] },
			lineHeight: { types: ["textStyle"] }
		}),
		Highlight.configure({
			multicolor: true,
			HTMLAttributes: { class: "tiptap-highlight" }
		}),
		TextAlign.configure({
			types: [
				"heading",
				"paragraph",
				"image"
			],
			alignments: [
				"left",
				"center",
				"right",
				"justify"
			]
		}),
		Superscript,
		Subscript,
		Image$1.configure({
			inline: false,
			allowBase64: false,
			HTMLAttributes: {
				class: "tiptap-image",
				loading: "lazy",
				decoding: "async"
			},
			resize: {
				enabled: true,
				directions: [
					"top",
					"bottom",
					"left",
					"right",
					"top-left",
					"top-right",
					"bottom-left",
					"bottom-right"
				],
				minWidth: 50,
				minHeight: 50,
				alwaysPreserveAspectRatio: true
			}
		}),
		Audio.configure({
			inline: false,
			controls: true,
			autoplay: false,
			loop: false,
			muted: false,
			preload: "metadata",
			allowBase64: false,
			disableRemotePlayback: false,
			HTMLAttributes: {
				class: "tiptap-audio",
				controls: true,
				preload: "metadata"
			}
		}),
		Youtube.configure({
			inline: false,
			width: 640,
			height: 360,
			controls: true,
			allowFullscreen: true,
			autoplay: false,
			ccLanguage: "vi",
			ccLoadPolicy: false,
			disableKBcontrols: false,
			enableIFrameApi: false,
			interfaceLanguage: "vi",
			nocookie: true,
			modestBranding: true,
			HTMLAttributes: {
				class: "tiptap-youtube",
				loading: "lazy",
				referrerpolicy: "strict-origin-when-cross-origin"
			}
		}),
		Twitch.configure({
			inline: false,
			width: 640,
			height: 360,
			allowFullscreen: true,
			autoplay: false,
			muted: false,
			parent: options.twitchParent ?? "localhost",
			addPasteHandler: true,
			HTMLAttributes: {
				class: "tiptap-twitch",
				loading: "lazy"
			}
		}),
		TableKit.configure({
			table: {
				resizable: true,
				HTMLAttributes: { class: "tiptap-table" }
			},
			tableCell: { HTMLAttributes: { class: "tiptap-table-cell" } },
			tableHeader: { HTMLAttributes: { class: "tiptap-table-header" } },
			tableRow: { HTMLAttributes: { class: "tiptap-table-row" } }
		}),
		TaskList.configure({ HTMLAttributes: { class: "tiptap-task-list" } }),
		TaskItem.configure({
			nested: true,
			HTMLAttributes: { class: "tiptap-task-item" },
			a11y: { checkboxLabel: (checked) => checked ? "Đánh dấu công việc chưa hoàn thành" : "Đánh dấu công việc đã hoàn thành" }
		}),
		Emoji.configure({
			enableEmoticons: true,
			emojis: gitHubEmojis,
			forceFallbackImages: true,
			HTMLAttributes: { class: "tiptap-emoji" }
		}),
		Details.configure({
			persist: true,
			HTMLAttributes: { class: "tiptap-details" }
		}),
		DetailsSummary.configure({ HTMLAttributes: { class: "tiptap-details-summary" } }),
		DetailsContent.configure({ HTMLAttributes: { class: "tiptap-details-content" } }),
		Mathematics.configure({ katexOptions: {
			throwOnError: false,
			strict: "warn"
		} }),
		Typography,
		FileHandler.configure({
			allowedMimeTypes: [
				"image/png",
				"image/jpeg",
				"image/webp",
				"image/gif",
				"audio/mpeg",
				"audio/mp3",
				"audio/wav",
				"audio/ogg",
				"application/pdf"
			],
			onDrop: (currentEditor, files, pos) => {
				if (options.onDropFiles) {
					options.onDropFiles(files, pos);
					return;
				}
				console.info("Dropped files into editor:", {
					count: files.length,
					pos,
					editorInstance: Boolean(currentEditor)
				});
			},
			onPaste: (currentEditor, files, htmlContent) => {
				if (options.onPasteFiles) {
					options.onPasteFiles(files, htmlContent);
					return;
				}
				console.info("Pasted files into editor:", {
					count: files.length,
					hasHtml: Boolean(htmlContent),
					editorInstance: Boolean(currentEditor)
				});
			}
		}),
		Focus.configure({
			className: "has-focus",
			mode: "deepest"
		}),
		UniqueID.configure({ types: [
			"paragraph",
			"heading",
			"codeBlock",
			"blockquote",
			"bulletList",
			"orderedList",
			"taskList",
			"image",
			"audio",
			"table",
			"details",
			"youtube",
			"twitch",
			"pdfEmbed",
			"fileAttachment"
		] }),
		InvisibleCharacters.configure({ visible: false }),
		Placeholder.configure({ placeholder: ({ node }) => {
			if (node.type.name === "detailsSummary") return "Tiêu đề mục thu gọn...";
			return options.placeholder ?? "Bắt đầu soạn thảo nội dung...";
		} }),
		CharacterCount.configure({
			limit: options.maxLength ?? null,
			autoTrim: false
		}),
		TableOfContents.configure({ onUpdate: (anchors) => {
			options.onTocUpdate?.(anchors.map((anchor) => ({
				id: anchor.id,
				textContent: anchor.textContent,
				level: anchor.level,
				originalLevel: anchor.originalLevel,
				isActive: anchor.isActive
			})));
		} }),
		CodeBlockLowlight.configure({
			lowlight,
			defaultLanguage: "plaintext",
			enableTabIndentation: true,
			tabSize: 4,
			HTMLAttributes: { class: "hljs tiptap-code-block" }
		}),
		PdfEmbed,
		FileAttachment
	];
	if (options.mentionSuggestion) extensions.push(Mention.configure({
		HTMLAttributes: { class: "tiptap-mention" },
		suggestion: options.mentionSuggestion
	}));
	return extensions;
}
// resources/js/shared/ui/forms/TipTapRichEditor/components/EditorInsertModal.tsx
var KIND_META = {
	link: {
		title: "Chèn / Chỉnh sửa liên kết",
		urlLabel: "Địa chỉ liên kết (URL)",
		urlPlaceholder: "https://example.com",
		accept: "",
		allowedMimes: [],
		defaultMaxMb: 10
	},
	audio: {
		title: "Chèn tệp âm thanh",
		urlLabel: "URL âm thanh (MP3, WAV, OGG...)",
		urlPlaceholder: "https://cdn.example.com/audio.mp3",
		accept: "audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/aac,audio/mp4",
		allowedMimes: [
			"audio/mpeg",
			"audio/mp3",
			"audio/wav",
			"audio/x-wav",
			"audio/ogg",
			"audio/aac",
			"audio/mp4"
		],
		defaultMaxMb: 50
	},
	video: {
		title: "Nhúng Video (YouTube / Twitch)",
		urlLabel: "URL video YouTube hoặc Twitch",
		urlPlaceholder: "https://www.youtube.com/watch?v=...",
		accept: "video/mp4,video/webm,video/ogg",
		allowedMimes: [
			"video/mp4",
			"video/webm",
			"video/ogg"
		],
		defaultMaxMb: 100
	},
	attachment: {
		title: "Đính kèm tệp tài liệu",
		urlLabel: "URL tệp đính kèm",
		urlPlaceholder: "https://cdn.example.com/document.pdf",
		accept: ".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.txt",
		allowedMimes: [
			"application/pdf",
			"application/msword",
			"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
			"application/vnd.ms-excel",
			"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
			"application/vnd.ms-powerpoint",
			"application/vnd.openxmlformats-officedocument.presentationml.presentation",
			"application/zip",
			"text/plain"
		],
		defaultMaxMb: 25
	}
};
function isSafeEditorUrl(rawUrl) {
	const trimmed = rawUrl.trim();
	if (!trimmed) return false;
	try {
		const parsed = new URL(trimmed);
		return [
			"http:",
			"https:",
			"mailto:",
			"tel:"
		].includes(parsed.protocol);
	} catch {
		return trimmed.startsWith("/") || trimmed.startsWith("#");
	}
}
function EditorInsertModal({ kind, opened, onClose, initialUrl = "", initialLabel = "", hasExistingLink = false, onRemoveLink, onConfirmUrl, onUploadFile, maxFileSizeMb }) {
	const canUploadFile = kind !== null && kind !== "link" && Boolean(onUploadFile);
	const [prevSessionKey, setPrevSessionKey] = useState(`${opened ? "1" : "0"}|${kind ?? ""}|${initialUrl}|${initialLabel}|${canUploadFile ? "1" : "0"}`);
	const [activeTab, setActiveTab] = useState(canUploadFile ? "file" : "url");
	const [url, setUrl] = useState(initialUrl || (kind === "link" ? "https://" : ""));
	const [label, setLabel] = useState(initialLabel);
	const [openInNewTab, setOpenInNewTab] = useState(true);
	const [file, setFile] = useState(null);
	const [error, setError] = useState(null);
	const [submitting, setSubmitting] = useState(false);
	const sessionKey = `${opened ? "1" : "0"}|${kind ?? ""}|${initialUrl}|${initialLabel}|${canUploadFile ? "1" : "0"}`;
	if (sessionKey !== prevSessionKey) {
		setPrevSessionKey(sessionKey);
		if (opened && kind) {
			setUrl(initialUrl || (kind === "link" ? "https://" : ""));
			setLabel(initialLabel);
			setOpenInNewTab(true);
			setFile(null);
			setError(null);
			setSubmitting(false);
			setActiveTab(kind !== "link" && onUploadFile ? "file" : "url");
		}
	}
	const meta = kind ? KIND_META[kind] : null;
	const sizeLimitMb = maxFileSizeMb ?? meta?.defaultMaxMb ?? 25;
	const headerIcon = useMemo(() => {
		switch (kind) {
			case "audio": return /* @__PURE__ */ jsx(IconVolume, { size: 18 });
			case "video": return /* @__PURE__ */ jsx(IconVideo, { size: 18 });
			case "attachment": return /* @__PURE__ */ jsx(IconFileUpload, { size: 18 });
			default: return /* @__PURE__ */ jsx(IconLink, { size: 18 });
		}
	}, [kind]);
	if (!kind || !meta) return null;
	const validateFile = (selected) => {
		if (!selected) return "Vui lòng chọn một tệp từ máy tính.";
		const maxBytes = sizeLimitMb * 1024 * 1024;
		if (selected.size > maxBytes) return `Dung lượng tệp vượt quá giới hạn ${sizeLimitMb}MB.`;
		if (meta.allowedMimes.length > 0 && selected.type && !meta.allowedMimes.includes(selected.type)) return `Định dạng tệp (${selected.type}) không được hỗ trợ cho mục này.`;
		return null;
	};
	const handleUrlSubmit = (e) => {
		e.preventDefault();
		e.stopPropagation();
		const cleaned = url.trim();
		if (!cleaned) {
			setError("Vui lòng nhập địa chỉ URL.");
			return;
		}
		if (!isSafeEditorUrl(cleaned)) {
			setError("URL không hợp lệ. Chỉ chấp nhận http, https, mailto, tel hoặc đường dẫn nội bộ.");
			return;
		}
		setError(null);
		onConfirmUrl(kind, {
			href: cleaned,
			label: label.trim() || void 0,
			openInNewTab
		});
		onClose();
	};
	const handleFileSubmit = async (e) => {
		e.preventDefault();
		e.stopPropagation();
		if (!onUploadFile || kind === "link") return;
		const validationError = validateFile(file);
		if (validationError || !file) {
			setError(validationError);
			return;
		}
		setError(null);
		setSubmitting(true);
		try {
			const uploadedUrl = await onUploadFile(file, kind);
			if (!uploadedUrl || !isSafeEditorUrl(uploadedUrl)) {
				setError("Tải tệp lên hoàn tất nhưng đường dẫn trả về không hợp lệ.");
				return;
			}
			onConfirmUrl(kind, {
				href: uploadedUrl,
				label: label.trim() || file.name,
				openInNewTab: true
			});
			onClose();
		} catch (err) {
			setError(err instanceof Error ? err.message : "Không thể tải tệp lên máy chủ. Vui lòng thử lại.");
		} finally {
			setSubmitting(false);
		}
	};
	return /* @__PURE__ */ jsxs(Modal, {
		opened,
		onClose,
		title: /* @__PURE__ */ jsxs(Group, {
			gap: "xs",
			children: [headerIcon, /* @__PURE__ */ jsx(Text, {
				fw: 600,
				size: "sm",
				children: meta.title
			})]
		}),
		size: "md",
		centered: true,
		children: [error && /* @__PURE__ */ jsx(Alert, {
			icon: /* @__PURE__ */ jsx(IconAlertCircle, { size: 16 }),
			color: "red",
			variant: "light",
			mb: "md",
			withCloseButton: true,
			onClose: () => setError(null),
			children: error
		}), /* @__PURE__ */ jsxs(Tabs, {
			value: activeTab,
			onChange: (val) => {
				setError(null);
				if (val === "url" || val === "file") setActiveTab(val);
			},
			children: [
				/* @__PURE__ */ jsxs(Tabs.List, {
					mb: "md",
					children: [canUploadFile && /* @__PURE__ */ jsx(Tabs.Tab, {
						value: "file",
						leftSection: /* @__PURE__ */ jsx(IconUpload, { size: 14 }),
						children: "Từ máy tính"
					}), /* @__PURE__ */ jsx(Tabs.Tab, {
						value: "url",
						leftSection: /* @__PURE__ */ jsx(IconLink, { size: 14 }),
						children: "Nhập URL"
					})]
				}),
				canUploadFile && /* @__PURE__ */ jsx(Tabs.Panel, {
					value: "file",
					children: /* @__PURE__ */ jsx("form", {
						onSubmit: handleFileSubmit,
						children: /* @__PURE__ */ jsxs(Stack, {
							gap: "sm",
							children: [
								/* @__PURE__ */ jsx(FileInput, {
									label: "Chọn tệp từ máy tính",
									placeholder: "Nhấn để chọn tệp...",
									accept: meta.accept,
									value: file,
									onChange: (selected) => {
										setFile(selected);
										setError(null);
									},
									clearable: true,
									required: true
								}),
								/* @__PURE__ */ jsxs(Text, {
									size: "xs",
									c: "dimmed",
									children: [
										"Giới hạn dung lượng: tối đa ",
										sizeLimitMb,
										"MB."
									]
								}),
								(kind === "attachment" || kind === "audio") && /* @__PURE__ */ jsx(TextInput, {
									label: "Tên hiển thị (tùy chọn)",
									placeholder: file?.name ?? "Nhập tên hiển thị",
									value: label,
									onChange: (e) => setLabel(e.currentTarget.value)
								}),
								/* @__PURE__ */ jsxs(Group, {
									justify: "flex-end",
									mt: "md",
									children: [/* @__PURE__ */ jsx(Button, {
										variant: "default",
										onClick: onClose,
										disabled: submitting,
										children: "Hủy"
									}), /* @__PURE__ */ jsx(Button, {
										type: "submit",
										loading: submitting,
										children: "Tải lên & Chèn"
									})]
								})
							]
						})
					})
				}),
				/* @__PURE__ */ jsx(Tabs.Panel, {
					value: "url",
					children: /* @__PURE__ */ jsx("form", {
						onSubmit: handleUrlSubmit,
						children: /* @__PURE__ */ jsxs(Stack, {
							gap: "sm",
							children: [
								/* @__PURE__ */ jsx(TextInput, {
									label: meta.urlLabel,
									placeholder: meta.urlPlaceholder,
									value: url,
									onChange: (e) => {
										setUrl(e.currentTarget.value);
										setError(null);
									},
									required: true,
									"data-autofocus": true
								}),
								kind === "link" && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(TextInput, {
									label: "Văn bản hiển thị (tùy chọn)",
									placeholder: "Ví dụ: Xem chi tiết tại đây",
									value: label,
									onChange: (e) => setLabel(e.currentTarget.value)
								}), /* @__PURE__ */ jsx(Checkbox, {
									label: "Mở liên kết trong tab mới",
									checked: openInNewTab,
									onChange: (e) => setOpenInNewTab(e.currentTarget.checked)
								})] }),
								kind === "attachment" && /* @__PURE__ */ jsx(TextInput, {
									label: "Tên tệp hiển thị (tùy chọn)",
									placeholder: "Ví dụ: Tài liệu hướng dẫn.pdf",
									value: label,
									onChange: (e) => setLabel(e.currentTarget.value)
								}),
								/* @__PURE__ */ jsxs(Group, {
									justify: "space-between",
									mt: "md",
									children: [/* @__PURE__ */ jsx("div", { children: kind === "link" && hasExistingLink && onRemoveLink && /* @__PURE__ */ jsx(Button, {
										variant: "subtle",
										color: "red",
										onClick: () => {
											onRemoveLink();
											onClose();
										},
										children: "Gỡ liên kết"
									}) }), /* @__PURE__ */ jsxs(Group, {
										gap: "xs",
										children: [/* @__PURE__ */ jsx(Button, {
											variant: "default",
											onClick: onClose,
											children: "Hủy"
										}), /* @__PURE__ */ jsx(Button, {
											type: "submit",
											children: "Chèn"
										})]
									})]
								})
							]
						})
					})
				})
			]
		})]
	});
}
// resources/js/shared/ui/forms/TipTapRichEditor/components/EditorToolbar.tsx
function Tool({ label, active, disabled, onClick, children }) {
	return /* @__PURE__ */ jsx(AppTooltip, {
		label,
		withArrow: true,
		children: /* @__PURE__ */ jsx(AppActionIcon, {
			type: "button",
			variant: active ? "light" : "subtle",
			color: active ? "blue" : "gray",
			disabled,
			onClick,
			size: "lg",
			children
		})
	});
}
var BLOCK_OPTIONS = [
	{
		value: "paragraph",
		label: "Đoạn văn",
		fontSize: "14px",
		fontWeight: 400
	},
	{
		value: "h1",
		label: "Tiêu đề 1",
		fontSize: "28px",
		fontWeight: 700
	},
	{
		value: "h2",
		label: "Tiêu đề 2",
		fontSize: "24px",
		fontWeight: 700
	},
	{
		value: "h3",
		label: "Tiêu đề 3",
		fontSize: "20px",
		fontWeight: 600
	},
	{
		value: "h4",
		label: "Tiêu đề 4",
		fontSize: "17px",
		fontWeight: 600
	},
	{
		value: "h5",
		label: "Tiêu đề 5",
		fontSize: "15px",
		fontWeight: 600
	},
	{
		value: "h6",
		label: "Tiêu đề 6",
		fontSize: "13px",
		fontWeight: 600
	}
];
var BLOCK_OPTION_MAP = new Map(BLOCK_OPTIONS.map((item) => [item.value, item]));
var FONT_OPTIONS = [
	"Arial",
	"Inter",
	"Roboto",
	"Georgia",
	"Times New Roman",
	"Verdana",
	"Tahoma",
	"Helvetica",
	"serif",
	"sans-serif",
	"monospace"
];
var FONT_SIZE_OPTIONS = [
	"8px",
	"9px",
	"10px",
	"11px",
	"12px",
	"14px",
	"16px",
	"18px",
	"20px",
	"24px",
	"28px",
	"32px",
	"36px",
	"48px",
	"64px"
];
var LINE_HEIGHT_OPTIONS = [
	"1",
	"1.15",
	"1.35",
	"1.5",
	"1.75",
	"2"
];
function getCurrentBlockValue(editor) {
	for (let level = 1; level <= 6; level += 1) if (editor.isActive("heading", { level })) return `h${level}`;
	return "paragraph";
}
function EditorToolbar({ editor, mode, onImage, onPdf, onAudio, onVideoEmbed, onAttachment, onUploadFile, onMath, onMention, onSpecialCharacter, onEmoji, maxFileSizeMb }) {
	const { t } = useTranslation();
	const full = mode === "full";
	const currentBlock = getCurrentBlockValue(editor);
	const textStyleAttrs = editor.getAttributes("textStyle");
	const currentFont = textStyleAttrs.fontFamily ?? "Arial";
	const currentFontSize = textStyleAttrs.fontSize ?? "14px";
	const currentLineHeight = textStyleAttrs.lineHeight ?? "1.5";
	const currentColor = textStyleAttrs.color ?? "";
	const currentBgColor = textStyleAttrs.backgroundColor ?? "";
	const [showInvisible, setShowInvisible] = useState(false);
	const [modalKind, setModalKind] = useState(null);
	const handleToggleInvisibleCharacters = () => {
		const next = !showInvisible;
		setShowInvisible(next);
		const chain = editor.chain().focus();
		if (next && typeof chain.showInvisibleCharacters === "function") chain.showInvisibleCharacters().run();
		else if (!next && typeof chain.hideInvisibleCharacters === "function") chain.hideInvisibleCharacters().run();
		else if (typeof chain.toggleInvisibleCharacters === "function") chain.toggleInvisibleCharacters().run();
	};
	const isFigureActive = editor.isActive("figureImage");
	const isImageActive = editor.isActive("image");
	const isAnyImageSelected = isFigureActive || isImageActive;
	const activeImageType = isFigureActive ? "figureImage" : "image";
	const handleEditImageAlt = () => {
		const currentAlt = editor.getAttributes(activeImageType).alt ?? "";
		const nextAlt = window.prompt("Nhập mô tả ảnh (alt) cho SEO & hỗ trợ đọc màn hình:", currentAlt);
		if (nextAlt !== null) editor.chain().focus().updateAttributes(activeImageType, { alt: nextAlt.trim() }).run();
	};
	const handleEditImageCaption = () => {
		if (!isFigureActive) return;
		const currentCaption = editor.getAttributes("figureImage").caption ?? "";
		const nextCaption = window.prompt("Nhập chú thích ảnh (caption / nguồn ảnh):", currentCaption);
		if (nextCaption !== null) editor.chain().focus().updateAttributes("figureImage", { caption: nextCaption.trim() }).run();
	};
	const handleSetImageAlign = (align) => {
		if (isFigureActive) {
			editor.chain().focus().updateAttributes("figureImage", { align }).run();
			return;
		}
		editor.chain().focus().updateAttributes("image", { style: {
			left: "float: left; margin: 0.25rem 1.25rem 0.75rem 0; width: 45%; height: auto;",
			center: "display: block; margin: 1rem auto; width: auto; max-width: 100%; height: auto;",
			right: "float: right; margin: 0.25rem 0 0.75rem 1.25rem; width: 45%; height: auto;",
			full: "display: block; margin: 1rem auto; width: 100%; height: auto;"
		}[align] }).run();
	};
	const handleClearFormatting = () => {
		editor.chain().focus().unsetAllMarks().clearNodes().run();
	};
	const handleConfirmModalUrl = (kind, payload) => {
		const { href, label, openInNewTab } = payload;
		if (kind === "link") {
			const attrs = {
				href,
				target: openInNewTab ? "_blank" : null,
				rel: openInNewTab ? "noopener noreferrer" : null
			};
			const { from, to, empty } = editor.state.selection;
			if (label && empty) {
				editor.chain().focus().insertContent({
					type: "text",
					text: label,
					marks: [{
						type: "link",
						attrs
					}]
				}).run();
				return;
			}
			if (label && !empty) {
				editor.chain().focus().deleteRange({
					from,
					to
				}).insertContent({
					type: "text",
					text: label,
					marks: [{
						type: "link",
						attrs
					}]
				}).run();
				return;
			}
			editor.chain().focus().extendMarkRange("link").setLink(attrs).run();
			return;
		}
		if (kind === "audio") {
			editor.chain().focus().setAudio?.({ src: href })?.run();
			return;
		}
		if (kind === "video") {
			const chain = editor.chain().focus();
			if (href.includes("twitch.tv")) chain.setTwitchVideo?.({ src: href })?.run();
			else chain.setYoutubeVideo?.({ src: href })?.run();
			return;
		}
		if (kind === "attachment") editor.chain().focus().setFileAttachment?.({
			src: href,
			title: label
		})?.run();
	};
	const existingLinkHref = editor.getAttributes("link").href ?? "";
	const { from, to } = editor.state.selection;
	const selectedText = from !== to ? editor.state.doc.textBetween(from, to, " ") : "";
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs(Group, {
		gap: 4,
		wrap: "wrap",
		p: "xs",
		children: [
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.undo"),
				disabled: !editor.can().undo(),
				onClick: () => editor.chain().focus().undo().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "arrowBackUp",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.redo"),
				disabled: !editor.can().redo(),
				onClick: () => editor.chain().focus().redo().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "arrowForwardUp",
					size: 17
				})
			}),
			full && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.clearFormatting"),
				onClick: handleClearFormatting,
				children: /* @__PURE__ */ jsx(Icon, {
					name: "clearFormatting",
					size: 17
				})
			}), /* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.showInvisibleCharacters"),
				active: showInvisible,
				onClick: handleToggleInvisibleCharacters,
				children: /* @__PURE__ */ jsx(Icon, {
					name: "pilcrow",
					size: 17
				})
			})] }),
			/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
			/* @__PURE__ */ jsx(SelectField, {
				size: "xs",
				w: 155,
				allowDeselect: false,
				maxDropdownHeight: 320,
				value: currentBlock,
				data: BLOCK_OPTIONS.map(({ value, label }) => ({
					value,
					label
				})),
				renderOption: ({ option, checked }) => {
					const meta = BLOCK_OPTION_MAP.get(option.value);
					return /* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						wrap: "nowrap",
						gap: "xs",
						style: {
							fontSize: meta?.fontSize ?? "14px",
							fontWeight: meta?.fontWeight ?? 400,
							lineHeight: 1.25
						},
						children: [/* @__PURE__ */ jsx("span", { children: option.label }), checked && /* @__PURE__ */ jsx("span", { children: "✓" })]
					});
				},
				onChange: (value) => {
					if (value === "paragraph") editor.chain().focus().setParagraph().run();
					else if (value) editor.chain().focus().setHeading({ level: Number(value.slice(1)) }).run();
				}
			}),
			/* @__PURE__ */ jsx(SelectField, {
				size: "xs",
				w: 150,
				searchable: true,
				allowDeselect: false,
				maxDropdownHeight: 300,
				value: currentFont,
				data: FONT_OPTIONS,
				renderOption: ({ option, checked }) => /* @__PURE__ */ jsxs(Group, {
					justify: "space-between",
					wrap: "nowrap",
					gap: "xs",
					style: {
						fontFamily: option.value,
						fontSize: "13px"
					},
					children: [/* @__PURE__ */ jsx("span", { children: option.label }), checked && /* @__PURE__ */ jsx("span", { children: "✓" })]
				}),
				onChange: (font) => {
					if (font) editor.chain().focus().setFontFamily(font).run();
				}
			}),
			/* @__PURE__ */ jsx(SelectField, {
				size: "xs",
				w: 82,
				allowDeselect: false,
				value: currentFontSize,
				data: FONT_SIZE_OPTIONS,
				onChange: (size) => {
					if (size) editor.chain().focus().setFontSize(size).run();
				}
			}),
			full && /* @__PURE__ */ jsx(AppTooltip, {
				label: t("overlay.tooltip.lineHeight"),
				withArrow: true,
				children: /* @__PURE__ */ jsx("div", { children: /* @__PURE__ */ jsx(SelectField, {
					size: "xs",
					w: 84,
					allowDeselect: false,
					value: currentLineHeight,
					data: LINE_HEIGHT_OPTIONS.map((lh) => ({
						value: lh,
						label: `${lh}x`
					})),
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "lineHeight",
						size: 14
					}),
					onChange: (lh) => {
						if (lh) editor.chain().focus().setLineHeight(lh).run();
					}
				}) })
			}),
			/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.bold"),
				active: editor.isActive("bold"),
				onClick: () => editor.chain().focus().toggleBold().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "bold",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.italic"),
				active: editor.isActive("italic"),
				onClick: () => editor.chain().focus().toggleItalic().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "italic",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.underline"),
				active: editor.isActive("underline"),
				onClick: () => editor.chain().focus().toggleUnderline().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "underline",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.strike"),
				active: editor.isActive("strike"),
				onClick: () => editor.chain().focus().toggleStrike().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "strikethrough",
					size: 17
				})
			}),
			full && /* @__PURE__ */ jsxs(Fragment, { children: [
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.superscript"),
					active: editor.isActive("superscript"),
					onClick: () => editor.chain().focus().toggleSuperscript().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "superscript",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.subscript"),
					active: editor.isActive("subscript"),
					onClick: () => editor.chain().focus().toggleSubscript().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "subscript",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.highlight"),
					active: editor.isActive("highlight"),
					onClick: () => editor.chain().focus().toggleHighlight().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "highlight",
						size: 17
					})
				})
			] }),
			/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
			/* @__PURE__ */ jsx(AppTooltip, {
				label: t("overlay.tooltip.color"),
				children: /* @__PURE__ */ jsx(ColorInput, {
					size: "xs",
					w: 86,
					format: "hex",
					withEyeDropper: false,
					value: currentColor,
					swatches: [
						"#000000",
						"#343A40",
						"#1971C2",
						"#2F9E44",
						"#E03131",
						"#F08C00",
						"#7950F2"
					],
					onChangeEnd: (color) => {
						if (color) editor.chain().focus().setColor(color).run();
						else editor.chain().focus().unsetColor().run();
					}
				})
			}),
			full && /* @__PURE__ */ jsx(AppTooltip, {
				label: t("overlay.tooltip.backgroundColor"),
				children: /* @__PURE__ */ jsx(ColorInput, {
					size: "xs",
					w: 86,
					format: "hex",
					withEyeDropper: false,
					value: currentBgColor,
					swatches: [
						"#FFF3BF",
						"#D0EBFF",
						"#D3F9D8",
						"#FFE3E3",
						"#E5DBFF"
					],
					onChangeEnd: (color) => {
						if (color) editor.chain().focus().setBackgroundColor(color).run();
						else editor.chain().focus().unsetBackgroundColor().run();
					}
				})
			}),
			/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.alignLeft"),
				active: editor.isActive({ textAlign: "left" }),
				onClick: () => {
					if (isImageActive || isFigureActive) {
						handleSetImageAlign("left");
						return;
					}
					editor.chain().focus().setTextAlign("left").run();
				},
				children: /* @__PURE__ */ jsx(Icon, {
					name: "alignLeft",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.alignCenter"),
				active: editor.isActive({ textAlign: "center" }),
				onClick: () => {
					if (isImageActive || isFigureActive) {
						handleSetImageAlign("center");
						return;
					}
					editor.chain().focus().setTextAlign("center").run();
				},
				children: /* @__PURE__ */ jsx(Icon, {
					name: "alignCenter",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.alignRight"),
				active: editor.isActive({ textAlign: "right" }),
				onClick: () => {
					if (isImageActive || isFigureActive) {
						handleSetImageAlign("right");
						return;
					}
					editor.chain().focus().setTextAlign("right").run();
				},
				children: /* @__PURE__ */ jsx(Icon, {
					name: "alignRight",
					size: 17
				})
			}),
			full && /* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.alignJustified"),
				active: editor.isActive({ textAlign: "justify" }),
				onClick: () => editor.chain().focus().setTextAlign("justify").run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "alignJustified",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.bulletList"),
				active: editor.isActive("bulletList"),
				onClick: () => editor.chain().focus().toggleBulletList().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "list",
					size: 17
				})
			}),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.orderedList"),
				active: editor.isActive("orderedList"),
				onClick: () => editor.chain().focus().toggleOrderedList().run(),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "listNumbers",
					size: 17
				})
			}),
			full && /* @__PURE__ */ jsxs(Fragment, { children: [
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.taskList"),
					active: editor.isActive("taskList"),
					onClick: () => editor.chain().focus().toggleTaskList().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "checkbox",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.blockquote"),
					active: editor.isActive("blockquote"),
					onClick: () => editor.chain().focus().toggleBlockquote().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "blockquote",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.codeBlock"),
					active: editor.isActive("codeBlock"),
					onClick: () => editor.chain().focus().toggleCodeBlock().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "code",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.details"),
					active: editor.isActive("details"),
					onClick: () => editor.chain().focus().setDetails().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "layoutSidebarRightCollapse",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.horizontalRule"),
					onClick: () => editor.chain().focus().setHorizontalRule().run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "minus",
						size: 17
					})
				})
			] }),
			/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
			/* @__PURE__ */ jsx(Tool, {
				label: t("overlay.tooltip.link"),
				active: editor.isActive("link"),
				onClick: () => setModalKind("link"),
				children: /* @__PURE__ */ jsx(Icon, {
					name: "link",
					size: 17
				})
			}),
			full && /* @__PURE__ */ jsxs(Fragment, { children: [
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.image"),
					onClick: onImage,
					children: /* @__PURE__ */ jsx(Icon, {
						name: "photo",
						size: 17
					})
				}),
				isAnyImageSelected && /* @__PURE__ */ jsxs(Fragment, { children: [
					/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.imageAlt"),
						onClick: handleEditImageAlt,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "typography",
							size: 17
						})
					}),
					isFigureActive && /* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.imageCaption"),
						onClick: handleEditImageCaption,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "fileText",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.imageAlignLeft"),
						onClick: () => handleSetImageAlign("left"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "alignLeft",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.imageAlignCenter"),
						onClick: () => handleSetImageAlign("center"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "alignCenter",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.imageAlignRight"),
						onClick: () => handleSetImageAlign("right"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "alignRight",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.imageAlignFull"),
						onClick: () => handleSetImageAlign("full"),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "maximize",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.imageDelete"),
						onClick: () => editor.chain().focus().deleteSelection().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
						})
					})
				] }),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.audio"),
					onClick: () => {
						if (onAudio) onAudio();
						else setModalKind("audio");
					},
					children: /* @__PURE__ */ jsx(Icon, {
						name: "volume",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.videoEmbedding"),
					onClick: () => {
						if (onVideoEmbed) onVideoEmbed();
						else setModalKind("video");
					},
					children: /* @__PURE__ */ jsx(Icon, {
						name: "video",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.pdf"),
					onClick: onPdf,
					children: /* @__PURE__ */ jsx(Icon, {
						name: "fileTypePdf",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.attachment"),
					onClick: () => {
						if (onAttachment) onAttachment();
						else setModalKind("attachment");
					},
					children: /* @__PURE__ */ jsx(Icon, {
						name: "paperclip",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.table"),
					onClick: () => editor.chain().focus().insertTable({
						rows: 3,
						cols: 3,
						withHeaderRow: true
					}).run(),
					children: /* @__PURE__ */ jsx(Icon, {
						name: "table",
						size: 17
					})
				}),
				full && editor.isActive("table") && /* @__PURE__ */ jsxs(Fragment, { children: [
					/* @__PURE__ */ jsx(Divider, { orientation: "vertical" }),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.columnInsertRight"),
						onClick: () => editor.chain().focus().addColumnAfter().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "columnInsertRight",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.columnInsertLeft"),
						onClick: () => editor.chain().focus().addColumnBefore().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "columnInsertLeft",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.columnRemove"),
						onClick: () => editor.chain().focus().deleteColumn().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "columnRemove",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.rowInsertBelow"),
						onClick: () => editor.chain().focus().addRowAfter().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "rowInsertBottom",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.rowInsertAbove"),
						onClick: () => editor.chain().focus().addRowBefore().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "rowInsertTop",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.rowRemove"),
						onClick: () => editor.chain().focus().deleteRow().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "rowRemove",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.mergeOrSplit"),
						onClick: () => editor.chain().focus().mergeOrSplit().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "gitPullRequest",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.toggleHeaderRow"),
						onClick: () => editor.chain().focus().toggleHeaderRow().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "tableRow",
							size: 17
						})
					}),
					/* @__PURE__ */ jsx(Tool, {
						label: t("overlay.tooltip.deleteTable"),
						onClick: () => editor.chain().focus().deleteTable().run(),
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
						})
					})
				] }),
				onMath && /* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.math"),
					onClick: onMath,
					children: /* @__PURE__ */ jsx(Icon, {
						name: "math",
						size: 17
					})
				}),
				onMention && /* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.mention"),
					onClick: onMention,
					children: /* @__PURE__ */ jsx(Icon, {
						name: "at",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.specialCharacter"),
					onClick: onSpecialCharacter,
					children: /* @__PURE__ */ jsx(Icon, {
						name: "typography",
						size: 17
					})
				}),
				/* @__PURE__ */ jsx(Tool, {
					label: t("overlay.tooltip.emoji"),
					onClick: onEmoji,
					children: /* @__PURE__ */ jsx(Icon, {
						name: "moodSmile",
						size: 17
					})
				})
			] })
		]
	}), /* @__PURE__ */ jsx(EditorInsertModal, {
		kind: modalKind,
		opened: modalKind !== null,
		onClose: () => setModalKind(null),
		initialUrl: modalKind === "link" ? existingLinkHref : "",
		initialLabel: modalKind === "link" ? selectedText : "",
		hasExistingLink: editor.isActive("link"),
		onRemoveLink: () => editor.chain().focus().unsetLink().run(),
		onConfirmUrl: handleConfirmModalUrl,
		onUploadFile,
		maxFileSizeMb
	})] });
}
// resources/js/shared/ui/forms/TipTapRichEditor/components/SpecialCharacterDialog.tsx
var CHARACTER_GROUPS = {
	"Dấu câu": [
		"—",
		"–",
		"…",
		"‘",
		"’",
		"“",
		"”",
		"•",
		"·",
		"§",
		"¶"
	],
	"Toán học": [
		"±",
		"×",
		"÷",
		"≠",
		"≈",
		"≤",
		"≥",
		"∞",
		"√",
		"∑",
		"∏"
	],
	"Tiền tệ": [
		"₫",
		"$",
		"€",
		"£",
		"¥",
		"₹",
		"₩"
	],
	"Hy Lạp": [
		"α",
		"β",
		"γ",
		"δ",
		"ε",
		"θ",
		"λ",
		"μ",
		"π",
		"σ",
		"Ω"
	],
	"Mũi tên": [
		"←",
		"↑",
		"→",
		"↓",
		"↔",
		"⇒",
		"⇔",
		"➜"
	],
	"Khác": [
		"©",
		"®",
		"™",
		"°",
		"℃",
		"№",
		"†",
		"‡",
		"✓",
		"✦"
	]
};
function SpecialCharacterDialog({ opened, onClose, onSelect }) {
	const [activeGroup, setActiveGroup] = useState("Dấu câu");
	return /* @__PURE__ */ jsx(Modal, {
		opened,
		onClose,
		title: "Ký tự đặc biệt",
		centered: true,
		size: "lg",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(Group, {
					gap: "xs",
					children: Object.keys(CHARACTER_GROUPS).map((group) => /* @__PURE__ */ jsx(Button, {
						size: "xs",
						variant: activeGroup === group ? "filled" : "light",
						onClick: () => setActiveGroup(group),
						children: group
					}, group))
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: "Chọn ký tự để chèn tại vị trí con trỏ trong nội dung."
				}),
				/* @__PURE__ */ jsx(Grid, { children: CHARACTER_GROUPS[activeGroup].map((character) => /* @__PURE__ */ jsx(Grid.Col, {
					span: 2,
					children: /* @__PURE__ */ jsx(Button, {
						fullWidth: true,
						variant: "default",
						size: "lg",
						onClick: () => {
							onSelect(character);
							onClose();
						},
						children: character
					})
				}, character)) })
			]
		})
	});
}
// resources/js/shared/ui/forms/TipTapRichEditor/components/EmojiPickerDialog.tsx
var EMOJI_GROUPS = {
	"Biểu cảm": [
		"😀",
		"😃",
		"😄",
		"😁",
		"😊",
		"😍",
		"🥰",
		"🤔",
		"😢",
		"😭",
		"😎",
		"🙏"
	],
	"Hoạt động": [
		"🎉",
		"🎊",
		"🎯",
		"🏆",
		"🎓",
		"📚",
		"✍️",
		"💡",
		"🧘",
		"🪷"
	],
	"Biểu tượng": [
		"❤️",
		"💚",
		"💙",
		"✨",
		"⭐",
		"🔥",
		"✅",
		"❌",
		"⚠️",
		"📌"
	],
	"Thiên nhiên": [
		"🌸",
		"🌼",
		"🌻",
		"🌿",
		"🍀",
		"🌳",
		"🌞",
		"🌙",
		"🌈"
	]
};
function EmojiPickerDialog({ opened, onClose, onSelect }) {
	const [query, setQuery] = useState("");
	const emojis = useMemo(() => Object.values(EMOJI_GROUPS).flat(), []);
	const filtered = query ? emojis.filter((emoji) => emoji.includes(query)) : emojis;
	return /* @__PURE__ */ jsx(Modal, {
		opened,
		onClose,
		title: "Chèn biểu tượng cảm xúc",
		centered: true,
		size: "md",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "sm",
			children: [/* @__PURE__ */ jsx(TextInput, {
				placeholder: "Tìm emoji (lọc theo ký tự)...",
				value: query,
				onChange: (event) => setQuery(event.currentTarget.value)
			}), /* @__PURE__ */ jsx(Grid, {
				gutter: "xs",
				children: filtered.map((emoji, index) => /* @__PURE__ */ jsx(Grid.Col, {
					span: 2,
					children: /* @__PURE__ */ jsx(Tooltip, {
						label: emoji,
						children: /* @__PURE__ */ jsx(UnstyledButton, {
							onClick: () => {
								onSelect(emoji);
								onClose();
							},
							style: {
								width: "100%",
								padding: 8,
								textAlign: "center",
								fontSize: 24,
								borderRadius: 8
							},
							children: emoji
						})
					})
				}, `${emoji}-${index}`))
			})]
		})
	});
}
// resources/js/shared/ui/forms/TipTapRichEditor/components/EditorTableOfContents.tsx
function EditorTableOfContents({ anchors, onNavigate }) {
	if (anchors.length === 0) return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "md",
		p: "sm",
		children: /* @__PURE__ */ jsx(Text, {
			size: "xs",
			c: "dimmed",
			children: "Thêm tiêu đề H1, H2 hoặc H3 để tạo mục lục."
		})
	});
	return /* @__PURE__ */ jsx(Paper, {
		withBorder: true,
		radius: "md",
		p: "sm",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: 4,
			children: [/* @__PURE__ */ jsx(Text, {
				fw: 600,
				size: "sm",
				children: "Mục lục nội dung"
			}), anchors.map((anchor) => /* @__PURE__ */ jsx(NavLink, {
				label: anchor.textContent || "Tiêu đề chưa đặt tên",
				active: anchor.isActive,
				onClick: () => onNavigate(anchor.id),
				pl: 8 + Math.max(0, anchor.level - 1) * 14,
				py: 4
			}, anchor.id))]
		})
	});
}
// resources/js/shared/ui/forms/TipTapRichEditor/TipTapRichEditor.tsx
function TipTapRichEditor({ value, defaultValue, onChange, onJsonChange, label, description, placeholder = "Nhập nội dung bài viết", error, required = false, disabled = false, readOnly = false, minHeight = 360, maxHeight, toolbar = "full", showFooter = true, showWordCount = true, showCharacterCount = true, showTableOfContents = false, maxLength, extensions: customExtensions, onImageUpload, onFileUpload, onUploadFile, uploadUrl, uploadContext, onUploadError, onReady, className }) {
	const { t } = useTranslation();
	const imageInputRef = useRef(null);
	const pdfInputRef = useRef(null);
	const audioInputRef = useRef(null);
	const [specialCharacterOpened, setSpecialCharacterOpened] = useState(false);
	const [emojiOpened, setEmojiOpened] = useState(false);
	const [tocAnchors, setTocAnchors] = useState([]);
	const extensions = useMemo(() => {
		const base = createTipTapExtensions({
			placeholder,
			maxLength,
			onTocUpdate: setTocAnchors
		});
		return customExtensions?.length ? [...base, ...customExtensions] : base;
	}, [
		placeholder,
		maxLength,
		customExtensions
	]);
	const editor = useEditor({
		extensions,
		content: value ?? defaultValue ?? "",
		immediatelyRender: false,
		shouldRerenderOnTransaction: true,
		editable: !disabled && !readOnly,
		onUpdate: ({ editor: currentEditor }) => {
			onChange?.(currentEditor.getHTML());
			onJsonChange?.(currentEditor.getJSON());
		}
	});
	useEffect(() => {
		if (!editor) return;
		const incoming = value ?? "";
		if (incoming !== editor.getHTML()) editor.commands.setContent(incoming, { emitUpdate: false });
	}, [editor, value]);
	useEffect(() => {
		editor?.setEditable(!disabled && !readOnly);
	}, [
		editor,
		disabled,
		readOnly
	]);
	useEffect(() => {
		if (editor) onReady?.(editor);
	}, [editor, onReady]);
	const resolveUploadedUrl = useCallback(async (file, kind) => {
		if (kind === "image" && onImageUpload) return await onImageUpload(file);
		if (onFileUpload) return (await onFileUpload(file)).url;
		if (onUploadFile) return await onUploadFile(file, kind);
		return await uploadEditorFile(file, kind, uploadUrl, uploadContext);
	}, [
		onImageUpload,
		onFileUpload,
		onUploadFile,
		uploadUrl,
		uploadContext
	]);
	const insertImage = useCallback(async (file) => {
		if (!editor) return;
		if (!file.type.startsWith("image/")) throw new Error("Tệp được chọn không phải hình ảnh.");
		const url = await resolveUploadedUrl(file, "image");
		if (!url) throw new Error("Máy chủ không trả về URL hình ảnh.");
		editor.chain().focus().setImage({
			src: url,
			alt: file.name,
			title: file.name
		}).run();
	}, [editor, resolveUploadedUrl]);
	const insertPdf = useCallback(async (file) => {
		if (!editor) return;
		if (file.type !== "application/pdf") throw new Error("Vui lòng chọn tệp PDF.");
		const url = await resolveUploadedUrl(file, "attachment");
		if (!url) throw new Error("Máy chủ không trả về URL tài liệu.");
		editor.chain().focus().insertContent({
			type: "pdfEmbed",
			attrs: {
				src: url,
				title: file.name,
				width: "100%",
				height: "640px"
			}
		}).run();
	}, [editor, resolveUploadedUrl]);
	const insertAudio = useCallback(async (file) => {
		if (!editor) return;
		if (![
			"audio/mpeg",
			"audio/mp3",
			"audio/wav",
			"audio/ogg",
			"audio/mp4",
			"audio/aac",
			"audio/webm"
		].includes(file.type)) throw new Error("Định dạng audio không được hỗ trợ.");
		const url = await resolveUploadedUrl(file, "audio");
		if (!url) throw new Error("Máy chủ không trả về URL audio.");
		editor.commands.setAudio({
			src: url,
			controls: true,
			autoplay: false,
			loop: false,
			muted: false,
			preload: "metadata"
		});
	}, [editor, resolveUploadedUrl]);
	const handleFileInput = useCallback(async (event, handler) => {
		const input = event.currentTarget;
		const file = input.files?.[0];
		if (!file) return;
		try {
			await handler(file);
		} catch (uploadError) {
			console.error("[TipTapRichEditor] Upload failed:", uploadError);
			const message = uploadError instanceof Error ? uploadError.message : "Tải tệp lên thất bại. Vui lòng thử lại.";
			notifications.show({
				title: t("notifications.error"),
				message,
				color: "red"
			});
			if (onUploadError) onUploadError(uploadError);
		} finally {
			input.value = "";
		}
	}, [onUploadError]);
	const insertYoutube = useCallback(() => {
		if (!editor) return;
		const url = window.prompt(t("actions.insertYoutube") + " (https://www.youtube.com/watch?v=...)");
		if (!url) return;
		editor.chain().focus().setYoutubeVideo({
			src: url,
			width: 640,
			height: 360
		}).run();
	}, [editor, t]);
	const navigateToHeading = useCallback((id) => {
		const target = editor?.view.dom.querySelector(`[data-toc-id="${CSS.escape(id)}"], #${CSS.escape(id)}`);
		target?.scrollIntoView({
			behavior: "smooth",
			block: "center"
		});
		target?.classList.add("tiptap-toc-highlight");
		window.setTimeout(() => target?.classList.remove("tiptap-toc-highlight"), 1200);
	}, [editor]);
	const characterCount = editor?.storage.characterCount.characters() ?? 0;
	const wordCount = editor?.storage.characterCount.words() ?? 0;
	if (!editor) return /* @__PURE__ */ jsxs(Stack, {
		gap: "xs",
		w: "100%",
		className: `${className} w-full!`,
		children: [label && /* @__PURE__ */ jsx(AppText, {
			fw: 500,
			size: "sm",
			children: label
		}), /* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsx(FeedbackAlert, {
			color: "blue",
			icon: /* @__PURE__ */ jsx(Icon, {
				name: "infoCircle",
				size: 18
			}),
			title: t("validation.richTextEditorNotReadyTitle"),
			children: t("validation.richTextEditorNotReady")
		}) })]
	});
	return /* @__PURE__ */ jsxs(Stack, {
		gap: .5,
		className,
		children: [
			label && /* @__PURE__ */ jsxs(AppText, {
				fw: 600,
				size: "sm",
				children: [label, required && /* @__PURE__ */ jsx(AppText, {
					component: "span",
					c: "red",
					children: " *"
				})]
			}),
			description && /* @__PURE__ */ jsx(AppText, {
				size: "xs",
				c: "dimmed",
				children: description
			}),
			/* @__PURE__ */ jsxs(RichTextEditor, {
				editor,
				variant: "default",
				className: "tiptap-rich-editor",
				styles: {
					root: {
						overflow: "hidden",
						borderColor: error ? "var(--mantine-color-error)" : void 0
					},
					content: {
						minHeight,
						maxHeight,
						overflowY: maxHeight ? "auto" : void 0
					}
				},
				children: [!disabled && !readOnly && /* @__PURE__ */ jsx(RichTextEditor.Toolbar, {
					sticky: true,
					stickyOffset: 0,
					children: /* @__PURE__ */ jsx(EditorToolbar, {
						editor,
						mode: toolbar,
						onImage: () => imageInputRef.current?.click(),
						onPdf: () => pdfInputRef.current?.click(),
						onAudio: () => audioInputRef.current?.click(),
						onUploadFile: resolveUploadedUrl,
						onSpecialCharacter: () => setSpecialCharacterOpened(true),
						onEmoji: () => setEmojiOpened(true)
					})
				}), /* @__PURE__ */ jsx(RichTextEditor.Content, {})]
			}),
			/* @__PURE__ */ jsx("input", {
				ref: imageInputRef,
				type: "file",
				accept: "image/*",
				hidden: true,
				onChange: (event) => void handleFileInput(event, insertImage)
			}),
			/* @__PURE__ */ jsx("input", {
				ref: audioInputRef,
				type: "file",
				accept: "audio/*",
				hidden: true,
				onChange: (event) => void handleFileInput(event, insertAudio)
			}),
			/* @__PURE__ */ jsx("input", {
				ref: pdfInputRef,
				type: "file",
				accept: "application/pdf,.pdf",
				hidden: true,
				onChange: (event) => void handleFileInput(event, insertPdf)
			}),
			showTableOfContents && /* @__PURE__ */ jsx(EditorTableOfContents, {
				anchors: tocAnchors,
				onNavigate: navigateToHeading
			}),
			showFooter && /* @__PURE__ */ jsxs(Group, {
				justify: "space-between",
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: readOnly ? t("input.labels.readOnly") : disabled ? t("input.labels.disabled") : t("input.labels.richTextEditor")
				}), /* @__PURE__ */ jsxs(Group, {
					gap: "md",
					children: [showWordCount && /* @__PURE__ */ jsxs(AppText, {
						size: "xs",
						c: "dimmed",
						children: [
							wordCount,
							" ",
							t("input.labels.words")
						]
					}), showCharacterCount && /* @__PURE__ */ jsxs(AppText, {
						size: "xs",
						c: maxLength && characterCount >= maxLength ? "red" : "dimmed",
						children: [
							characterCount,
							maxLength ? ` / ${maxLength}` : "",
							" ",
							t("input.labels.characters")
						]
					})]
				})]
			}),
			error && /* @__PURE__ */ jsx(AppText, {
				size: "xs",
				c: "red",
				children: error
			}),
			/* @__PURE__ */ jsx(SpecialCharacterDialog, {
				opened: specialCharacterOpened,
				onClose: () => setSpecialCharacterOpened(false),
				onSelect: (character) => editor.chain().focus().insertContent(character).run()
			}),
			/* @__PURE__ */ jsx(EmojiPickerDialog, {
				opened: emojiOpened,
				onClose: () => setEmojiOpened(false),
				onSelect: (emoji) => editor.chain().focus().insertContent(emoji).run()
			}),
			/* @__PURE__ */ jsx(Box, {
				display: "none",
				children: /* @__PURE__ */ jsx("button", {
					type: "button",
					onClick: insertYoutube,
					children: t("actions.insertYoutube")
				})
			})
		]
	});
}
// resources/js/features/admin/temple-event/components/TempleEventForm/components/EventInformationSection.tsx
function EventInformationSection({ value, errors, categories, eventTypes, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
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
					children: /* @__PURE__ */ jsx(TipTapRichEditor, {
						label: t("input.labels.content"),
						placeholder: t("input.placeholders.content"),
						value: value.content,
						onChange: (nextValue) => onChange("content", nextValue),
						error: errors.content,
						toolbar: "full",
						minHeight: 450,
						required: true,
						showFooter: true,
						showWordCount: true,
						showCharacterCount: true,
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
	return /* @__PURE__ */ jsx(SectionCard, {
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
function EventContactSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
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
	return /* @__PURE__ */ jsx(SectionCard, {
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
function EventMediaSection({ value, onChange }) {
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
				children: /* @__PURE__ */ jsx(AppDropzone, {
					value: value.thumbnail ? [value.thumbnail] : [],
					onChange: (files) => onChange("thumbnail", files[0] ?? null),
					accept: APP_DROPZONE_PRESETS.image.accept,
					maxSize: 5242880,
					maxFiles: 1,
					maxTotalSize: 5242880,
					multiple: false,
					label: t("input.labels.thumbnail"),
					description: t("input.helptexts.thumbnailEvent")
				})
			}), /* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(AppDropzone, {
					value: value.banner ? [value.banner] : [],
					onChange: (files) => onChange("banner", files[0] ?? null),
					accept: APP_DROPZONE_PRESETS.image.accept,
					maxSize: 5242880,
					maxFiles: 1,
					maxTotalSize: 5242880,
					multiple: false,
					label: t("input.labels.banner"),
					description: t("input.helptexts.bannerEvent")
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
	return /* @__PURE__ */ jsx(SectionCard, {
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
function getTempleEventFormData(item) {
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
		contact_person: item?.contact_person ?? "",
		contact_phone: item?.contact_phone ?? "",
		contact_email: item?.contact_email ?? "",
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
		meta_title: item?.meta_title ?? "",
		meta_slug: item?.meta_slug ?? "",
		meta_description: item?.meta_description ?? "",
		meta_keywords: item?.meta_keywords ?? [],
		canonical_url: item?.canonical_url ?? "",
		version: item?.version
	};
}
// resources/js/features/admin/temple-event/components/TempleEventForm/hooks/useTempleEventForm.ts
function useTempleEventForm({ item, actionUrl }) {
	const form = useForm(getTempleEventFormData(item));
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
			form.put(actionUrl);
			return;
		}
		form.post(actionUrl);
	}
	return {
		form,
		submit
	};
}
// resources/js/features/admin/temple-event/components/TempleEventForm/TempleEventForm.tsx
function TempleEventForm({ item, categories, eventTypes, eventStatuses, defaultContact, indexUrl, actionUrl, deleteUrl }) {
	const { t } = useTranslation();
	const { form, submit } = useTempleEventForm({
		item,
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

//# sourceMappingURL=TempleEventForm-f86lz1ti.js.map