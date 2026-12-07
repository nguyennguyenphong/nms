# NMS — Temple Management System

**An enterprise-grade temple administration, content management, and community operations platform** built with **Modular Clean Architecture (DDD)** on **Laravel 13**, **Inertia.js**, **React 19**, **TypeScript**, and **Mantine v9**.

[![Architecture](https://img.shields.io/badge/Architecture-Clean%20Architecture%20%2F%20DDD-blueviolet?style=for-the-badge)](https://learn.microsoft.com/en-us/dotnet/architecture/modern-web-apps-azure/common-web-application-architectures)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-%5E13.17-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![Inertia.js](https://img.shields.io/badge/Inertia.js-%5E3.8-9553E9?style=for-the-badge&logo=inertia&logoColor=white)](https://inertiajs.com/)
[![React](https://img.shields.io/badge/React-%5E19.3-61DAFB?style=for-the-badge&logo=react&logoColor=black)](https://react.dev/)
[![TypeScript](https://img.shields.io/badge/TypeScript-%5E7.0-3178C6?style=for-the-badge&logo=typescript&logoColor=white)](https://www.typescriptlang.org/)
[![Mantine](https://img.shields.io/badge/Mantine-%5E9.8-339AF0?style=for-the-badge&logo=mantine&logoColor=white)](https://mantine.dev/)
[![Tiptap](https://img.shields.io/badge/Tiptap-%5E3.35-000000?style=for-the-badge&logo=tiptap&logoColor=white)](https://tiptap.dev/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-%5E4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Vite](https://img.shields.io/badge/Vite-%5E8.0-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vite.dev/)
[![Pest](https://img.shields.io/badge/Pest-%5E5.0-F28B50?style=for-the-badge&logo=pestphp&logoColor=white)](https://pestphp.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](https://opensource.org/licenses/MIT)

---

## Table of Contents

- [Overview](#overview)
- [Architecture & Data Flow](#architecture--data-flow)
- [Technology Stack](#technology-stack)
- [Core Domain Modules](#core-domain-modules)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Getting Started](#getting-started)
- [Quality Assurance & Scripts](#quality-assurance--scripts)
- [Internationalization (i18n)](#internationalization-i18n)
- [License](#license)

---

## Overview

**NMS** (`nguyennguyenphong/nms`) unifies temple operations, editorial publishing, event & retreat management, charitable donations, and role-based access control into a single full-stack monorepo.

Key enterprise engineering characteristics:
- **Modular Clean Architecture / DDD**: Strict separation between `Domain`, `Application`, `Infrastructure`, and `Presentation` layers under `app/Modules/Admin/`.
- **Optimistic Concurrency Control**: Version-checked updates (`version` column) prevent silent lost updates across concurrent admin sessions.
- **Transactional Media Lifecycle**: Physical file deletions are deferred to `DB::afterCommit()`, and orphaned uploads are rolled back on validation or persistence failures.
- **Server-Driven + Type-Safe Frontend**: Inertia.js SSR/CSR rendering backed by Laravel `ViewModel` serialization and strict TypeScript contracts.
- **Automated i18n Synchronization**: Multi-locale PHP dictionaries (`vi`, `en`, `zh`) compile directly into typed frontend translation bundles (`npm run i18n:generate`).

---

## Architecture & Data Flow

### 1. Layered Request & Response Flow

```mermaid
flowchart LR
    UI["React 19 + Mantine v9 UI"] -->|"Inertia / XHR Request"| Route["Admin Web Routes"]
    Route --> Req["FormRequest Validation & Normalization"]
    Req --> Ctrl["Presentation Controller"]
    Ctrl --> UC["Application UseCase"]
    UC --> DTO["Immutable DTO"]
    DTO --> Svc["Application Service (DB Transaction)"]
    Svc --> RepoIf["Repository Interface"]
    RepoIf -.->|"Bound via ServiceProvider"| RepoImpl["Repository Implementation"]
    RepoImpl --> Domain["Domain Entity & Enums"]
    RepoImpl --> Model["Eloquent Model & Observer"]
    Model --> DB[("Database")]
    Model -->|"created / updated / deleted"| Obs["Cache Invalidation & ActivityLog"]
    Svc -->|"Entity / Paginator"| VM["Presentation ViewModel"]
    VM -->|"Inertia Props / JSON"| UI
```

### 2. Transactional Write, Optimistic Locking & Media Cleanup Flow

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Form as "React Form (Inertia)"
    participant Ctrl as "Controller + FormRequest"
    participant Svc as "Application Service"
    participant Repo as "Repository + Eloquent"
    participant Store as "MediaStorage (Public Disk)"

    Admin->>Form: Submit create / update payload
    Form->>Ctrl: POST / PUT (multipart/form-data or JSON)
    Ctrl->>Ctrl: Validate rules, enums & unique constraints
    alt New media uploaded
        Ctrl->>Store: Store file if hash differs from existing
        Store-->>Ctrl: Public storage path
    end
    Ctrl->>Svc: Execute UseCase(DTO)
    Svc->>Svc: Begin DB::transaction()
    Svc->>Repo: Load existing entity & check version
    alt Version mismatch
        Repo-->>Svc: Throw ConcurrencyException
        Svc-->>Ctrl: Rollback transaction
        Ctrl->>Store: Cleanup newly uploaded files
        Ctrl-->>Form: Redirect back with concurrency error
    else Version matches
        Svc->>Repo: Persist entity & sync ContentSetting / Tags
        Repo-->>Svc: Trigger Observer (clear stats cache + ActivityLog)
        Svc->>Svc: Commit transaction
        Svc->>Store: DB::afterCommit() delete replaced/removed files
        Svc-->>Ctrl: Return UpdateResult / Entity
        Ctrl-->>Form: Redirect with success / noChanges flash
    end
```

---

## Technology Stack

### Backend

| Layer | Technology | Badge |
| --- | --- | --- |
| **Language** | PHP `^8.3` | [![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/) |
| **Framework** | Laravel `^13.17` | [![Laravel](https://img.shields.io/badge/Laravel-%5E13.17-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/) |
| **Full-Stack Adapter** | Inertia Laravel `^3.8` | [![Inertia](https://img.shields.io/badge/Inertia-%5E3.8-9553E9?style=for-the-badge&logo=inertia&logoColor=white)](https://inertiajs.com/) |
| **Reactive UI** | Livewire `^4.2` | [![Livewire](https://img.shields.io/badge/Livewire-%5E4.2-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)](https://livewire.laravel.com/) |
| **Realtime & Search** | Laravel Reverb `^1.0`, Scout `^11.1` | [![Laravel Reverb](https://img.shields.io/badge/Reverb-%5E1.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://reverb.laravel.com/) |
| **RBAC & Audit** | Spatie Permission `^8.3`, ActivityLog `^4.11`, Owen-It Auditing `^14.0` | [![Spatie](https://img.shields.io/badge/Spatie-Permission%20%26%20Audit-00B1B0?style=for-the-badge)](https://spatie.be/) |
| **Media & Documents** | Spatie MediaLibrary `^11.21`, Intervention Image `^3.11`, DomPDF / Spatie PDF / Browsershot, FFmpeg `^8.7` | [![Media](https://img.shields.io/badge/Media-Intervention%20%26%20Spatie-4B5563?style=for-the-badge)](https://image.intervention.io/) |
| **SEO & Utilities** | Artesaos SEOTools `^1.3`, Simple QRCode `^4.2`, Overtrue Chinese Calendar `^1.0` | [![SEO](https://img.shields.io/badge/SEO-SEOTools%20%5E1.3-0EA5E9?style=for-the-badge)](https://github.com/artesaos/seotools) |

### Frontend

| Layer | Technology | Badge |
| --- | --- | --- |
| **UI Library** | React `^19.3.1` | [![React](https://img.shields.io/badge/React-%5E19.3-61DAFB?style=for-the-badge&logo=react&logoColor=black)](https://react.dev/) |
| **Language** | TypeScript `^7.0.2` | [![TypeScript](https://img.shields.io/badge/TypeScript-%5E7.0-3178C6?style=for-the-badge&logo=typescript&logoColor=white)](https://www.typescriptlang.org/) |
| **Component System** | Mantine `^9.8.3` & `mantine-datatable ^9.8.5` | [![Mantine](https://img.shields.io/badge/Mantine-%5E9.8-339AF0?style=for-the-badge&logo=mantine&logoColor=white)](https://mantine.dev/) |
| **Rich Text Editor** | Tiptap `^3.35.1` (Table, ToC, KaTeX, Emoji, Lowlight, Media) | [![Tiptap](https://img.shields.io/badge/Tiptap-%5E3.35-000000?style=for-the-badge&logo=tiptap&logoColor=white)](https://tiptap.dev/) |
| **Styling & Charts** | Tailwind CSS `^4.0.0`, Recharts `^3.11.3` | [![Tailwind CSS](https://img.shields.io/badge/Tailwind-%5E4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/) |
| **Bundler & SSR** | Vite `^8.0.0` | [![Vite](https://img.shields.io/badge/Vite-%5E8.0-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vite.dev/) |

### Quality & Testing

| Tool | Purpose | Badge |
| --- | --- | --- |
| **Pest `^5.0` & PHPUnit `^13.4`** | Feature & Unit testing | [![Pest](https://img.shields.io/badge/Pest-%5E5.0-F28B50?style=for-the-badge&logo=pestphp&logoColor=white)](https://pestphp.com/) |
| **Laravel Pint `^1.27`** | PSR-12 / Laravel PHP code style enforcement | [![Pint](https://img.shields.io/badge/Laravel%20Pint-%5E1.27-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/docs/pint) |
| **ESLint `^10.0`** | React Hooks, Accessibility (`jsx-a11y-x`) & TypeScript linting | [![ESLint](https://img.shields.io/badge/ESLint-%5E10.0-4B32C3?style=for-the-badge&logo=eslint&logoColor=white)](https://eslint.org/) |

---

## Core Domain Modules

- **Temple & Editorial Operations**: `TempleInfo`, `TempleAbbot`, `TempleHistoryTimeline`, `TempleNews`, `TempleEvent`, `EventRegistration`, `Retreat`, `DharmaVoice`, `TempleScripture`, `TempleGallery`, `TempleHero`, `TempleMenu`, `TempleTag`, `TempleRule`, `Faq`.
- **Community, Charity & Volunteering**: `Buddhist`, `Monastic`, `MemorialTablet`, `PrayerRequest`, `Donation`, `DonationFund`, `CharityActivity`, `VolunteerTeam`, `VolunteerAssignment`.
- **Platform, Security & Observability**: `User`, `Role`, `Permission`, `ActivityLog`, `SecurityLog`, `ContentRevision`, `ContentSetting`, `TempleMedia`, `MediaFolder`, `TempleNotificationCampaign`, `TempleNotificationTemplate`, `Setting`.

---

## Project Structure

```text
nms/
├── app/
│   ├── Helpers/                    # Shared formatters (DateTimeHelper, slug, helpers.php)
│   ├── Models/                     # Eloquent ORM models & casts
│   ├── Support/                    # Cross-cutting helpers (MediaStorage, ErrorResponseRenderer)
│   └── Modules/Admin/
│       ├── Domain/                 # Entities, Enums, Domain Exceptions
│       ├── Application/            # UseCases, Services, DTOs, Repository Contracts
│       ├── Infrastructure/         # RepositoryImpls, Observers, ServiceProviders
│       └── Presentation/           # Controllers, FormRequests, ViewModels
├── database/
│   ├── factories/                  # Model factories for testing & seeding
│   ├── migrations/                 # Versioned schema migrations
│   └── seeders/                    # Initial data seeders
├── lang/
│   ├── en/                         # English translation dictionaries
│   ├── vi/                         # Vietnamese translation dictionaries
│   └── zh/                         # Chinese translation dictionaries
├── resources/js/
│   ├── features/admin/             # Feature-scoped components, hooks, types & constants
│   ├── pages/                      # Inertia page entrypoints (admin/*, errors/*)
│   └── shared/                     # Reusable UI kit, DataTable, Forms, i18n & providers
├── routes/admin/web/               # Modular admin route definitions
├── scripts/                        # Build & i18n codegen scripts (bundle budget, translations)
└── tests/                          # Pest Feature & Unit test suites
```

---

## Prerequisites

- **PHP** `>= 8.3` (extensions: `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd` or `imagick`)
- **Composer** `>= 2.x`
- **Node.js** `>= 20.x` & **npm**
- **Database**: PostgreSQL, MySQL/MariaDB, or SQLite

---

## Getting Started

### Automated Setup (Recommended)

```bash
composer run setup
```

### Manual Setup

```bash
# 1. Install PHP and Node dependencies
composer install
npm ci

# 2. Configure environment and application key
cp .env.example .env
php artisan key:generate

# 3. Run database migrations and link public storage
php artisan migrate
php artisan storage:link

# 4. Build client & SSR production bundles
npm run build
```

### Running in Development

```bash
# Start Laravel server, queue worker, Pail logs, and Vite HMR concurrently
composer run dev
```

Or run the Vite dev server independently:

```bash
npm run dev
```

---

## Quality Assurance & Scripts

| Command | Scope | Description |
| --- | --- | --- |
| `composer test` | Backend | Clears config cache and executes the full Pest/PHPUnit test suite |
| `php artisan test --compact` | Backend | Runs tests with concise output |
| `vendor/bin/pint` | Backend | Enforces Laravel Pint formatting rules across PHP files |
| `npm run lint` | Frontend | Runs ESLint across `resources/js` (React Hooks & a11y rules) |
| `npm run lint:fix` | Frontend | Auto-fixes ESLint violations in `resources/js` |
| `npm run build` | Frontend | Runs client Vite build, bundle-budget verification, and SSR build |

---

## Internationalization (i18n)

Translations are maintained centrally in PHP under `lang/{vi,en,zh}/` and synchronized to TypeScript via `scripts/generate-admin-translations.mjs`:

```bash
# Regenerate frontend TypeScript translation files after editing lang/*.php
npm run i18n:generate

# Verify frontend translations are in sync with PHP lang/ files (CI check)
npm run i18n:check
```

---

## License

This project is open-sourced software licensed under the [MIT License](https://opensource.org/licenses/MIT).
