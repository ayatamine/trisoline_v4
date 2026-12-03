# TRISOLINE GLOBAL v4 migration workspace

This is a migration starter, not a completed or deployable application. The original source remains in ayatamine/trisoline_main_chat (develop). Target: Laravel 12, Filament 4, PHP 8.4, MariaDB 10.11, Tailwind 4.1+.

## Start locally
Run the accompanying bootstrap script from Git Bash, Linux or WSL, using an authenticated GitHub account with access to both repositories. It copies the original tracked source into a separate local directory, excluding known environment and database dump files. Review all tracked files for credentials before publishing. The script does not run migrations or connect to production.

## Migration sequence
1. Install the original locked dependencies in isolation, using composer install --no-scripts.
2. Upgrade Laravel 10 to 11, then 12, reviewing each framework upgrade guide and dependency constraints.
3. Audit compatibility of Shield, Apex Charts, FullCalendar, Excel, blog, access management, media library, Dropzone, FilePond, Firebase and Sanctum. Do not silently remove business features.
4. Use the official Filament v4 upgrade tool (composer require filament/upgrade:"^4.0" -W --dev; vendor/bin/filament-v4). Follow the tool's project-specific output. Update the three pinned Filament core/plugin requirements together.
5. Migrate custom themes to Tailwind 4; audit published Filament views and JS. Avoid duplicate Alpine startup on Livewire pages. Replace CommonJS Pusher import in Vite code after checking chat initialization.
6. Retain the admin/client panels, authorization rules, Arabic/English, models, financial calculations, PDF/Excel exports and chat. Make settings lookups safe on empty databases.
7. Use a sanitized copy of the existing SQL dump in a separate database; disable outgoing mail, push notifications and production integrations. Never commit the SQL dump or .env.
8. Test Orders filter apply/remove, empty results, selection, pagination and export in both languages. Verify client isolation and financial balances before deployment.

Official guide: https://filamentphp.com/docs/4.x/upgrade-guide

## Preview
Once the dependency and migration work passes tests, run npm ci && npm run build (after updating the lockfile), then php artisan serve --host=127.0.0.1 --port=8000 against an isolated database. This repository does not provide hosted PHP or MariaDB.
