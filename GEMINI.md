# Project Overview

This is a web application built with the TALL stack: Laravel, Filament, and Livewire. It also uses React for some frontend components. The application appears to be a platform for managing "SAEs" (Structures d'Accompagnement à l'Entrepreneuriat), entrepreneurs, coaches, and their projects.

## Key Technologies

*   **Backend:** Laravel 12, PHP 8.2
*   **Admin Panel:** Filament 4
*   **Frontend:** Inertia.js, React, Tailwind CSS, Vite
*   **Database:** Not specified, but likely MySQL or PostgreSQL

## Architecture

The application is structured as a standard Laravel project. It uses Filament for the admin panels, which are separated by user roles (Admin, SAE, Coach, Entrepreneur). The frontend is built with React and Inertia.js, and styled with Tailwind CSS.

# Building and Running

## Development

To run the application in a local development environment, use the following command:

```bash
composer run dev
```

This will start the PHP development server, the queue listener, and the Vite development server.

## Testing

To run the test suite, use the following command:

```bash
composer run test
```

# Development Conventions

## Coding Style

The project uses Prettier for code formatting and ESLint for linting. You can format the code and fix linting errors with the following commands:

```bash
npm run format
npm run lint
```

## Database Migrations

Database migrations are located in the `database/migrations` directory. To run the migrations, use the following command:

```bash
php artisan migrate
```
