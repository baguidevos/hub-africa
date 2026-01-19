# Source Tree Analysis

## Backend Structure (Laravel 12)
- **`app/Models/`**: Domain entities (28 total), including `User`, `Entrepreneur`, `Sae`, `Form`, `Projet`.
- **`app/Filament/`**: Core of the administration and portal experience.
    - `Admin/`: Super-admin panel logic.
    - `Coachs/`: Specific resources for Coach roles.
    - `Entrepreneur/`: Dashboard for entrepreneurs.
    - `Forms/`: Custom form building components.
- **`app/Http/Controllers/`**: Traditional controllers, largely serving Inertia responses for the frontend.
- **`routes/`**:
    - `web.php**: Main routing file (16KB), heavily using Inertia.
    - `api.php**: API endpoints.

## Frontend Structure (React 19 + Inertia 2)
- **`resources/js/Pages/`**: Routed components.
    - `auth/`: Multi-role login and registration flows.
    - `landing-page.tsx`: Main entry for anonymous users.
    - `sae-detail.tsx`, `projet-detail.tsx`: Comprehensive detail views.
- **`resources/js/Components/`**: Reusable units.
    - `ui/`: Design system primitives (shadcn-like).
    - `layouts/`: Master templates for different parts of the app.

## Database & Data
- **`database/migrations/`**: 41 migrations defining the relational schema.
- **`database/seeders/`**: Extensive seeding logic for development and testing.

## Critical Files
- **`composer.json`**: Backend dependencies (Laravel 12, Filament 4).
- **`package.json`**: Frontend dependencies (React 19, Inertia 2, Tailwind 4).
- **`vite.config.ts`**: Frontend build orchestration.
