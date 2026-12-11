import { spawnSync } from 'node:child_process';
import { readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { basename, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { URL } from 'node:url';

const projectRoot = fileURLToPath(new URL('../', import.meta.url));
const langDirectory = join(projectRoot, 'lang');
const outputFile = join(
    projectRoot,
    'resources/js/shared/types/admin-translations.ts',
);

function findAdminTranslationFiles(directory) {
    return readdirSync(directory, { withFileTypes: true })
        .sort((left, right) => left.name.localeCompare(right.name))
        .flatMap((entry) => {
            const entryPath = join(directory, entry.name);

            if (entry.isDirectory()) {
                return findAdminTranslationFiles(entryPath);
            }

            return entry.isFile() && basename(entryPath) === 'admin.php'
                ? [entryPath]
                : [];
        });
}

function readTranslationFile(filePath) {
    const result = spawnSync(
        'php',
        [
            '-r',
            'echo json_encode(require $argv[1], JSON_THROW_ON_ERROR | JSON_FORCE_OBJECT);',
            filePath,
        ],
        { encoding: 'utf8' },
    );

    if (result.error) {
        throw new Error(
            `Could not read ${relative(projectRoot, filePath)}: ${result.error.message}`,
            { cause: result.error },
        );
    }

    if (result.status !== 0) {
        throw new Error(
            `Could not read ${relative(projectRoot, filePath)}: ${result.stderr.trim()}`,
        );
    }

    let translations;

    try {
        translations = JSON.parse(result.stdout);
    } catch (error) {
        throw new Error(
            `Could not parse ${relative(projectRoot, filePath)} as JSON: ${error.message}`,
            { cause: error },
        );
    }

    if (
        translations === null ||
        typeof translations !== 'object' ||
        Array.isArray(translations)
    ) {
        throw new Error(
            `${relative(projectRoot, filePath)} must return a translation array.`,
        );
    }

    return translations;
}

function isTranslationGroup(value) {
    return value !== null && typeof value === 'object' && !Array.isArray(value);
}

function mergeTranslations(target, source, sourceFile, keyPath = '') {
    for (const [key, value] of Object.entries(source)) {
        const currentPath = keyPath === '' ? key : `${keyPath}.${key}`;

        if (typeof value !== 'string' && !isTranslationGroup(value)) {
            throw new Error(
                `Unsupported translation value at ${currentPath} in ${relative(projectRoot, sourceFile)}.`,
            );
        }

        if (!Object.hasOwn(target, key)) {
            target[key] = isTranslationGroup(value)
                ? mergeTranslations(Object.create(null), value, sourceFile, currentPath)
                : value;

            continue;
        }

        const existingValue = target[key];

        if (isTranslationGroup(existingValue) && isTranslationGroup(value)) {
            mergeTranslations(existingValue, value, sourceFile, currentPath);

            continue;
        }

        if (typeof existingValue !== typeof value) {
            throw new Error(
                `Conflicting translation structure at ${currentPath} in ${relative(projectRoot, sourceFile)}.`,
            );
        }
    }

    return target;
}

function formatPropertyName(key) {
    return /^[A-Za-z_$][\w$]*$/.test(key) ? key : JSON.stringify(key);
}

function renderProperties(group, depth) {
    const indentation = '    '.repeat(depth);

    return Object.entries(group)
        .map(([key, value]) => {
            const renderedValue = isTranslationGroup(value)
                ? `{\n${renderProperties(value, depth + 1)}\n${indentation}}`
                : 'string';

            return `${indentation}${formatPropertyName(key)}: ${renderedValue};`;
        })
        .join('\n');
}

export function generateAdminTranslations() {
    const translationFiles = findAdminTranslationFiles(langDirectory);

    if (translationFiles.length === 0) {
        throw new Error(`No admin translation files found in ${langDirectory}.`);
    }

    const translations = Object.create(null);

    for (const filePath of translationFiles) {
        mergeTranslations(
            translations,
            readTranslationFile(filePath),
            filePath,
        );
    }

    const generatedFile = [
        '// This file is generated from lang/**/admin.php. Do not edit directly.',
        '',
        'export interface AdminTranslations {',
        renderProperties(translations, 1),
        '}',
        '',
    ].join('\n');

    let existingFile = '';

    try {
        existingFile = readFileSync(outputFile, 'utf8');
    } catch (error) {
        if (error.code !== 'ENOENT') {
            throw error;
        }
    }

    if (existingFile === generatedFile) {
        return false;
    }

    writeFileSync(outputFile, generatedFile);

    return true;
}

if (process.argv[1] && resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
    const didGenerate = generateAdminTranslations();

    console.log(
        didGenerate
            ? `Generated ${relative(projectRoot, outputFile)}.`
            : `${relative(projectRoot, outputFile)} is up to date.`,
    );
}
