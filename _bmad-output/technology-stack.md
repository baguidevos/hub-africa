# Technology Stack Analysis

## Backend Core
- **Framework**: Laravel 12.0
- **Admin/Panel Framework**: Filament 4.0
- **Language**: PHP 8.2+
- **Key Libraries**:
  - `openspout/openspout` (Excel exports)
  - `inertiajs/inertia-laravel` (Frontend coupling)

## Frontend Core
- **Framework**: React 19
- **Glue**: Inertia.js 2.1
- **Build Tool**: Vite 7.0
- **Language**: TypeScript 5.7
- **Styling**: TailwindCSS 4.1
- **Component Primitives**: Radix UI (via `radix-ui/react-*`)
- **Icons**: Lucide React

## Architecture Pattern
- **Type**: Modular Monolith with Inertia.js
- **Pattern**:
    - **Filament Panels**: Isolated business logic for Admin/Coach/Entrepreneur panels.
    - **Inertia Pages**: Seamless SPA experience for custom flows (if any outside Filament).
    - **Service Layer**: Likely present (to be verified in Step 4).
