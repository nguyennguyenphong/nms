# Admin i18n Architecture

All admin translations live in `lang/{vi,en,zh}/` with strict key parity across all 3 supported locales (`vi`, `en`, `zh`).

```text
app/Modules/Common/Presentation/Http/
├── Controllers/
│   └── LocaleController.php
└── Middleware/
    ├── SetLocale.php
    └── HandleInertiaRequests.php

config/
└── app.php                         # Supported locales & default locale

lang/
├── vi/
│   ├── admin.php                   # Aggregates components/* and pages/*
│   ├── components/                 # Shared reusable UI/domain keys
│   │   ├── actions.php
│   │   ├── cards.php
│   │   ├── errors.php
│   │   ├── input.php
│   │   ├── layout.php
│   │   ├── messages.php
│   │   ├── notifications.php
│   │   ├── overlay.php
│   │   ├── pageHeader.php
│   │   ├── stats.php
│   │   ├── table.php
│   │   └── validation.php
│   └── pages/                      # Per-module translation files
├── en/                             # Same structure & keys as vi/
└── zh/                             # Same structure & keys as vi/

resources/js/shared/
├── i18n/
│   ├── dateLocale.ts
│   ├── index.ts
│   ├── translate.ts
│   ├── types.ts
│   └── useTranslation.ts
└── types/
    └── admin-translations.ts       # Generated from lang/**/admin.php

scripts/
└── generate-admin-translations.mjs # Generates TS types (`npm run i18n:generate`)
```

## Conventions

- **No default/fallback values**: Always define the translation key in `vi`, `en`, and `zh` instead of hardcoding inline fallback strings in PHP enums, ViewModels, or React components.
- **Always use the `admin.*` prefix on backend**: Call `trans('admin.<group>.<key>')` (not `trans('pages/...')`).
- **Reuse shared keys**: Prefer keys from `components/` (`table.*`, `actions.*`, `stats.*`, `validation.*`, `messages.*`, `overlay.*`, `layout.*`) instead of duplicating identical labels in every `pages/*.php` file.
- **Keep generated types in sync**: Run `npm run i18n:generate` after adding or removing keys, and `npm run i18n:check` in CI.
