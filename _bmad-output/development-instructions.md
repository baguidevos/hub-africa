# Development & Deployment Guide

## Prerequisites
- **PHP**: 8.2+
- **Node.js**: 18+
- **Database**: SQLite (default configuration) or MySQL/PostgreSQL.
- **Composer**: PHP Dependency Manager.
- **npm**: Node Package Manager.

## Local Setup
1. **Clone & Install**:
   ```bash
   composer install
   npm install
   ```
2. **Environment**:
   - Copy `.env.example` to `.env`.
   - Run `php artisan key:generate`.
3. **Database**:
   - Run `php artisan migrate --seed` to initialize the database with sample data.
4. **Development Server**:
   ```bash
   npm run dev
   ```
   *This command runs Vite and the Laravel dev server concurrently.*

## Build for Production
```bash
composer install --no-dev --optimize-autoloader
npm run build
```

## CI/CD Workflow
- **Linting**: Automated via GitHub Actions (`lint.yml`).
- **Deployment**: Automated via GitHub Actions (`deploy.yml`) on push to `main` branch.
    - Uses `FTP-Deploy-Action` to sync built files to the target server.
    - Excludes standard folders like `node_modules`, `vendor`, and `.git`.
