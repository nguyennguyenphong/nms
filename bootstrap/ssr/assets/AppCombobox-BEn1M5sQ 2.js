import { ActionIcon, Combobox, Group, Loader, Text, TextInput, useCombobox } from "@mantine/core";
import { IconX } from "@tabler/icons-react";
import { useMemo, useState } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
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
export { AppCombobox as t };

//# sourceMappingURL=AppCombobox-BEn1M5sQ.js.map