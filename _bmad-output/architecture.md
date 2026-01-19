# System Architecture Documentation

## Executive Summary
**Entrepreneuriat IYBA Seed** is a multi-role management platform for entrepreneurship support. It utilizes a modern "Monolith-First" approach, leveraging Laravel 12 for robust backend logic and React 19 via Inertia.js 2 for a dynamic user experience. The administrative and portal features are powered by Filament 4, providing a highly productive development environment for complex table/form management.

## Architecture Pattern: Multi-Panel Monolith
The application is structured around four distinct **Filament Panels**, each isolated with its own authentication, resources, and navigation logic:

1.  **Admin Panel**: The command center for super-administrators. Manages global configurations, users, and system-wide data.
2.  **SAE Panel**: For "Structures d'Accompagnement à l'Entrepreneuriat". Allows agencies to manage their programs, members, and documents.
3.  **Coach Panel**: Dedicated to mentors and coaches to track entrepreneur progress and session notations.
4.  **Entrepreneur Panel**: A personalized workspace for startup founders to manage their projects and deliverables.

## Frontend: Inertia-Driven React
Instead of a traditional decoupled API/SPA, the project uses **Inertia.js**. This allows:
- **Server-Side Routing**: Laravel handles all routes, passing data directly to React components.
- **Unified Auth**: No need for JWT/OAuth for the main web app; standard Laravel sessions are used across both Blade and React.
- **Modern UI**: Built with React 19, TailwindCSS 4, and shadcn-inspired components for high interactivity (e.g., Landing Page, Event Details).

## Data Architecture
The system uses a relational database with several key domains:
- **Identity & Access**: `User`, `Admin`, `Entrepreneur`, `Sae`, `TypeUser`.
- **Engagement**: `ProgrammeAccompagnement`, `DemandeAccompagnement`, `AccompagnementActif`.
- **Core Assets**: `Projet`, `Post`, `Evenement`, `BusinessPlan`.
- **Dynamic Content**: A sophisticated `Form` system that allows creating custom questionnaires with JSON definitions (`corps_formulaire`) and tracking submissions via `FormResponse`.

## Integration Points
- **Internal**: Panels share the same database models but offer different "lenses" (Resources/Pages) through which to view and edit that data.
- **External**: CI/CD via GitHub Actions pushes the built application to the server via FTP.
