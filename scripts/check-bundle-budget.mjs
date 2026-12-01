import { readFileSync, statSync } from 'node:fs';
import { resolve } from 'node:path';
import { gzipSync } from 'node:zlib';

const buildDirectory = resolve('public/build');
const manifest = JSON.parse(
    readFileSync(resolve(buildDirectory, 'manifest.json'), 'utf8'),
);

const budgets = {
    appJavaScript: 160 * 1024,
    dashboardJavaScript: 70 * 1024,
    initialCss: 50 * 1024,
    lazyPageJavaScript: 75 * 1024,
};

function compressedSize(file) {
    return gzipSync(readFileSync(resolve(buildDirectory, file))).byteLength;
}

function reportBudget(label, file, budget) {
    const bytes = compressedSize(file);
    const passed = bytes <= budget;

    console.log(
        `[bundle-budget] ${passed ? 'PASS' : 'FAIL'} ${label}: `
        + `${(bytes / 1024).toFixed(1)} KiB / ${(budget / 1024).toFixed(0)} KiB gzip `
        + `(${(statSync(resolve(buildDirectory, file)).size / 1024).toFixed(1)} KiB raw)`,
    );

    return passed;
}

const appEntry = manifest['resources/js/app.tsx'];
const dashboardEntry = manifest['resources/js/pages/admin/dashboard/index.tsx'];
const cssFiles = new Set([
    ...(manifest['resources/css/app.css']?.file ? [manifest['resources/css/app.css'].file] : []),
    ...(appEntry?.css ?? []),
]);

if (!appEntry || !dashboardEntry || cssFiles.size === 0) {
    throw new Error('The Vite manifest is missing an expected frontend entry.');
}

let passed = reportBudget('app entry', appEntry.file, budgets.appJavaScript);
passed = reportBudget('dashboard page', dashboardEntry.file, budgets.dashboardJavaScript) && passed;

const cssBytes = [...cssFiles].reduce((total, file) => total + compressedSize(file), 0);
const cssPassed = cssBytes <= budgets.initialCss;
console.log(
    `[bundle-budget] ${cssPassed ? 'PASS' : 'FAIL'} initial CSS: `
    + `${(cssBytes / 1024).toFixed(1)} KiB / ${(budgets.initialCss / 1024).toFixed(0)} KiB gzip`,
);
passed = cssPassed && passed;

for (const [key, entry] of Object.entries(manifest)) {
    if (entry.isDynamicEntry && key !== 'resources/js/pages/admin/dashboard/index.tsx') {
        passed = reportBudget(`lazy page ${key}`, entry.file, budgets.lazyPageJavaScript) && passed;
    }
}

if (!passed) {
    process.exitCode = 1;
}
