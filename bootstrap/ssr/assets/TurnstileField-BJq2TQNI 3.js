import { usePage } from "@inertiajs/react";
import { Box, Text } from "@mantine/core";
import { useEffect, useRef } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/forms/TurnstileField.tsx
var TURNSTILE_SCRIPT_SRC = "https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit";
var scriptPromise = null;
function loadTurnstileScript() {
	if (typeof window === "undefined") return Promise.resolve(null);
	if (window.turnstile) return Promise.resolve(window.turnstile);
	if (scriptPromise) return scriptPromise;
	scriptPromise = new Promise((resolve) => {
		const existingScript = document.querySelector(`script[src="${TURNSTILE_SCRIPT_SRC}"]`);
		if (existingScript) {
			existingScript.addEventListener("load", () => resolve(window.turnstile ?? null), { once: true });
			existingScript.addEventListener("error", () => {
				scriptPromise = null;
				resolve(null);
			}, { once: true });
			return;
		}
		const script = document.createElement("script");
		script.src = TURNSTILE_SCRIPT_SRC;
		script.async = true;
		script.defer = true;
		script.onload = () => resolve(window.turnstile ?? null);
		script.onerror = () => {
			scriptPromise = null;
			resolve(null);
		};
		document.head.appendChild(script);
	});
	return scriptPromise;
}
function TurnstileField({ error, resetKey = 0, onTokenChange }) {
	const { turnstile, locale } = usePage().props;
	const containerRef = useRef(null);
	const widgetIdRef = useRef(null);
	const onTokenChangeRef = useRef(onTokenChange);
	useEffect(() => {
		onTokenChangeRef.current = onTokenChange;
	}, [onTokenChange]);
	const enabled = Boolean(turnstile?.enabled && turnstile.siteKey);
	const siteKey = turnstile?.siteKey ?? "";
	useEffect(() => {
		if (!enabled || !siteKey) return;
		let cancelled = false;
		loadTurnstileScript().then((api) => {
			if (cancelled || !api || !containerRef.current) return;
			if (widgetIdRef.current) {
				api.remove(widgetIdRef.current);
				widgetIdRef.current = null;
			}
			widgetIdRef.current = api.render(containerRef.current, {
				sitekey: siteKey,
				language: locale,
				theme: "light",
				callback: (token) => onTokenChangeRef.current(token),
				"expired-callback": () => onTokenChangeRef.current(""),
				"error-callback": () => onTokenChangeRef.current("")
			});
		});
		return () => {
			cancelled = true;
			if (widgetIdRef.current && window.turnstile) {
				window.turnstile.remove(widgetIdRef.current);
				widgetIdRef.current = null;
			}
		};
	}, [
		enabled,
		siteKey,
		locale
	]);
	useEffect(() => {
		if (resetKey === 0 || !widgetIdRef.current || !window.turnstile) return;
		window.turnstile.reset(widgetIdRef.current);
		onTokenChangeRef.current("");
	}, [resetKey]);
	if (!enabled) return null;
	return /* @__PURE__ */ jsxs(Box, { children: [/* @__PURE__ */ jsx("div", { ref: containerRef }), error && /* @__PURE__ */ jsx(Text, {
		c: "red",
		size: "xs",
		mt: 4,
		children: error
	})] });
}
export { TurnstileField as t };

//# sourceMappingURL=TurnstileField-BJq2TQNI.js.map