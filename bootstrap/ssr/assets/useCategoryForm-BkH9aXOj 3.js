import { useForm } from "@inertiajs/react";
import { useEffect, useRef } from "react";
// resources/js/features/admin/shared/category/useCategoryForm.ts
function useCategoryForm(item, getInitialData, serializeData) {
	const form = useForm(getInitialData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	const getInitialDataRef = useRef(getInitialData);
	const serializeDataRef = useRef(serializeData);
	useEffect(() => {
		itemRef.current = item;
		getInitialDataRef.current = getInitialData;
		serializeDataRef.current = serializeData;
	}, [
		item,
		getInitialData,
		serializeData
	]);
	useEffect(() => {
		transform((data) => serializeDataRef.current(data));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getInitialDataRef.current(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.version,
		setData,
		setDefaults
	]);
	return form;
}
export { useCategoryForm as t };

//# sourceMappingURL=useCategoryForm-BkH9aXOj.js.map