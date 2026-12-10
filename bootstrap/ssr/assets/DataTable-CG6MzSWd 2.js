import { Center, Checkbox, Divider, Group, Popover, ScrollArea, Stack, Text, ThemeIcon, Title } from "@mantine/core";
import { DataTable as DataTable$1, useDataTableColumns } from "mantine-datatable";
import clsx from "clsx";
import { IconAdjustmentsHorizontal, IconFilterX, IconInbox, IconSearch } from "@tabler/icons-react";
import { t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/DataTable-yQ97VrJU.js
import { s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { i as Icon } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/DataTable-CG6MzSWd 2.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/data-display/DataTableToolbar.tsx
function DataTableToolbar({ search, hasActiveFilters, clearFiltersLabel, onClearFilters, columnVisibility, columnsToggle, onToggleColumn, onResetColumns, fetching }) {
	function submitSearch(event) {
		event.preventDefault();
		search?.onSearch();
	}
	return /* @__PURE__ */ jsxs("div", {
		className: "flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between",
		children: [search && /* @__PURE__ */ jsxs("form", {
			onSubmit: submitSearch,
			className: "flex min-w-0 flex-1 flex-col gap-3 sm:flex-row sm:items-end",
			children: [/* @__PURE__ */ jsx(TextField, {
				className: "min-w-0 flex-1",
				label: search.label,
				type: "search",
				name: "search",
				autoFocus: true,
				autoComplete: "off",
				placeholder: search.placeholder,
				value: search.value,
				onChange: (event) => search.onChange(event.currentTarget.value)
			}), /* @__PURE__ */ jsx(AppButton, {
				type: "submit",
				loading: fetching,
				leftSection: /* @__PURE__ */ jsx(IconSearch, { size: 16 }),
				children: search.buttonLabel
			})]
		}), /* @__PURE__ */ jsxs(Group, {
			gap: "xs",
			justify: "flex-end",
			wrap: "wrap",
			children: [hasActiveFilters && clearFiltersLabel && onClearFilters && /* @__PURE__ */ jsx(AppButton, {
				type: "button",
				variant: "default",
				disabled: fetching,
				leftSection: /* @__PURE__ */ jsx(IconFilterX, { size: 16 }),
				onClick: onClearFilters,
				children: clearFiltersLabel
			}), columnVisibility && /* @__PURE__ */ jsxs(Popover, {
				position: "bottom-end",
				withArrow: true,
				shadow: "md",
				withinPortal: true,
				middlewares: {
					flip: true,
					shift: { padding: 8 }
				},
				children: [/* @__PURE__ */ jsx(Popover.Target, { children: /* @__PURE__ */ jsx("div", { children: /* @__PURE__ */ jsx(AppButton, {
					type: "button",
					variant: "default",
					leftSection: /* @__PURE__ */ jsx(IconAdjustmentsHorizontal, { size: 16 }),
					children: columnVisibility.label
				}) }) }), /* @__PURE__ */ jsx(Popover.Dropdown, {
					miw: 240,
					maw: "calc(100vw - 24px)",
					p: "sm",
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: "xs",
						children: [
							/* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 600,
								children: columnVisibility.label
							}),
							/* @__PURE__ */ jsx(Divider, {}),
							/* @__PURE__ */ jsx(ScrollArea.Autosize, {
								mah: 280,
								type: "auto",
								offsetScrollbars: true,
								children: /* @__PURE__ */ jsx(Stack, {
									gap: "xs",
									py: 2,
									children: columnsToggle.filter((column) => column.toggleable).map((column) => /* @__PURE__ */ jsx(Checkbox, {
										label: columnVisibility.labels?.[column.accessor] ?? column.accessor,
										checked: column.toggled,
										onChange: (event) => onToggleColumn(column.accessor, event.currentTarget.checked)
									}, column.accessor))
								})
							}),
							/* @__PURE__ */ jsx(Divider, {}),
							/* @__PURE__ */ jsx(AppButton, {
								type: "button",
								variant: "subtle",
								size: "xs",
								onClick: onResetColumns,
								leftSection: /* @__PURE__ */ jsx(Icon, {
									name: "refresh",
									size: 16
								}),
								children: columnVisibility.resetLabel
							})
						]
					})
				})]
			})]
		})]
	});
}
// resources/js/shared/ui/feedback/EmptyState.tsx
function EmptyState({ title, description, icon = /* @__PURE__ */ jsx(IconInbox, { size: 22 }) }) {
	return /* @__PURE__ */ jsx(Center, {
		py: "xl",
		px: "md",
		children: /* @__PURE__ */ jsxs(Stack, {
			align: "center",
			gap: "xs",
			maw: 360,
			children: [
				/* @__PURE__ */ jsx(ThemeIcon, {
					size: 48,
					radius: "xl",
					variant: "light",
					color: "gray",
					children: icon
				}),
				/* @__PURE__ */ jsx(Title, {
					order: 5,
					ta: "center",
					children: title
				}),
				description && /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					ta: "center",
					children: description
				})
			]
		})
	});
}
// resources/js/shared/ui/data-display/DataTable.tsx
function DataTable({ columns, records, idAccessor, storeColumnsKey, minHeight = 200, minWidth = 640, fetching = false, isLoading = false, emptyTitle, emptyDescription, search, hasActiveFilters = false, clearFiltersLabel, onClearFilters, columnVisibility, pagination, className, ...sortProps }) {
	const tableColumns = columnVisibility?.columns ? [...columns, ...columnVisibility.columns] : columns;
	const columnLabels = Object.fromEntries(tableColumns.map((column) => [String(column.accessor), column.title ?? String(column.accessor)]));
	const { effectiveColumns, columnsToggle, setColumnsToggle, resetColumnsToggle } = useDataTableColumns({
		key: storeColumnsKey,
		columns: tableColumns
	});
	const tableProps = {
		columns: effectiveColumns,
		storeColumnsKey,
		records,
		idAccessor,
		minHeight,
		style: {
			width: "100%",
			minWidth
		},
		withTableBorder: false,
		borderRadius: "md",
		highlightOnHover: true,
		fetching: fetching || isLoading,
		className: clsx(className, (fetching || isLoading) && "opacity-70"),
		noRecordsText: emptyTitle,
		emptyState: /* @__PURE__ */ jsx(EmptyState, {
			title: emptyTitle,
			description: emptyDescription
		}),
		...sortProps
	};
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "md",
		"aria-busy": fetching || isLoading,
		children: [(search || columnVisibility) && /* @__PURE__ */ jsx(DataTableToolbar, {
			search,
			hasActiveFilters,
			clearFiltersLabel,
			onClearFilters,
			columnVisibility: columnVisibility && {
				...columnVisibility,
				labels: {
					...columnLabels,
					...columnVisibility.labels
				}
			},
			columnsToggle,
			onToggleColumn: (accessor, toggled) => {
				setColumnsToggle(columnsToggle.map((column) => column.accessor === accessor ? {
					...column,
					toggled
				} : column));
			},
			onResetColumns: resetColumnsToggle,
			fetching: fetching || isLoading
		}), pagination ? /* @__PURE__ */ jsx(DataTable$1, {
			...tableProps,
			page: pagination.page,
			onPageChange: pagination.onPageChange,
			totalRecords: pagination.totalRecords,
			recordsPerPage: pagination.recordsPerPage,
			onRecordsPerPageChange: pagination.onRecordsPerPageChange,
			recordsPerPageOptions: pagination.recordsPerPageOptions,
			recordsPerPageLabel: pagination.recordsPerPageLabel,
			paginationWithEdges: true,
			paginationWithControls: true,
			paginationText: pagination.paginationText
		}) : /* @__PURE__ */ jsx(DataTable$1, { ...tableProps })]
	});
}
export { DataTable as t };

<<<<<<<< HEAD:bootstrap/ssr/assets/DataTable-yQ97VrJU.js
//# sourceMappingURL=DataTable-yQ97VrJU.js.map
========
//# sourceMappingURL=DataTable-CG6MzSWd.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/DataTable-CG6MzSWd 2.js
