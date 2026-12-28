
app/
└── Http/
    ├── Controllers/
    │   └── LocaleController.php
    └── Middleware/
        ├── SetLocale.php
        └── HandleInertiaRequests.php

config/
└── app.php

lang/
├── vi/
│   ├── admin.php
│   ├── admin/
│   │   ├── common.php
│   │   ├── login.php
│   │   ├── header.php
│   │   └── ...
│   ├── validation.php
│   └── auth.php
├── en/
│   ├── admin.php
│   ├── admin/
│   ├── validation.php
│   └── auth.php
└── zh/
    ├── admin.php
    ├── admin/
    ├── validation.php
    └── auth.php

resources/js/shared/
├── i18n/
│   ├── index.ts
│   ├── types.ts
│   ├── translate.ts
│   └── useTranslation.ts
├── components/
│   └── LanguageSwitcher/
│       ├── LanguageSwitcher.tsx
│       ├── LanguageSwitcher.types.ts
│       └── index.ts
├── providers/
└── types/
    ├── admin-translations.ts
    └── inertia.d.ts

scripts/
└── generate-admin-translations.mjs
