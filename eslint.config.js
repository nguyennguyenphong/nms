import js from '@eslint/js';
import babelParser from '@babel/eslint-parser';
import reactHooks from 'eslint-plugin-react-hooks';
import globals from 'globals';

const sourceFiles = ['resources/js/**/*.{js,jsx,ts,tsx}'];
const scriptFiles = ['scripts/**/*.{js,mjs,cjs}'];

const hooksRules = reactHooks.configs.recommended.rules;

export default [
    {
        ignores: [
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'vendor/**',
            'dist/**',
            '.github/modernize/.runtime/**',
        ],
    },

    js.configs.recommended,

    // Node.js scripts
    {
        files: scriptFiles,

        languageOptions: {
            globals: {
                ...globals.node,
            },
        },
    },

    // Frontend
    {
        files: sourceFiles,

        languageOptions: {
            globals: {
                ...globals.browser,
                ...globals.node,
            },
        },

        plugins: {
            'react-hooks': reactHooks,
        },

        rules: {
            ...hooksRules,
        },
    },

    {
        files: ['resources/js/**/*.{jsx,tsx}'],

        rules: {
            'no-unused-vars': 'off',
        },
    },

    {
        files: ['resources/js/**/*.{ts,tsx}'],

        languageOptions: {
            parser: babelParser,

            parserOptions: {
                requireConfigFile: false,

                babelOptions: {
                    parserOpts: {
                        plugins: [
                            'jsx',
                            ['typescript', { isTSX: true }],
                        ],
                    },
                },
            },
        },

        rules: {
            'no-undef': 'off',
            'no-unused-vars': 'off',
        },
    },
];
