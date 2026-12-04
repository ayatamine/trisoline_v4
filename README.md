# Trisoline Global

Laravel 12, Filament 4 and PHP 8.4 application for Trisoline's public site, employee administration portal and client portal.

## Development installation

Use PHP 8.4 with Composer 2, Node.js 22 or 24 with npm, and MariaDB 10.11. Enable the PHP extensions reported by `composer check-platform-reqs`, including BCMath, cURL, GD, Intl, Mbstring, PDO MySQL, XML and Zip. The automated tests also require PDO SQLite.

1. Clone this repository and check out `migration/laravel12-filament4`.
2. Create an empty MariaDB database and a dedicated account with privileges on that database. Copy `.env.example` to `.env` and set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` for that account. Set `APP_URL=http://127.0.0.1:3000`.
3. Run these commands from the application root.

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm ci
   npm run build
   php artisan serve --host=127.0.0.1 --port=3000
   ```

4. Open `/` for the public site, `/admin/login` for employees and `/client/login` for clients. Seeding adds site defaults and the USD currency if they are absent. The seed does not create users. Register a development client and use the log mailer to retrieve a verification link. For a development employee, create a verified user with `is_admin=true` and assign the relevant existing permission names through Spatie Permission. For example, an Orders moderator needs the `view_any_order` permission and a client assigned through `clients.moderated_by`.

   ```sh
   php -d memory_limit=512M artisan tinker
   ```

   In Tinker, create an employee with a development email and grant the permissions needed for the scenario.

   ```php
   $employee = App\Models\User::create([
       'name' => 'Development Employee',
       'email' => 'employee@example.test',
       'password' => Illuminate\Support\Facades\Hash::make(Laravel\Prompts\password('Development password')),
       'is_admin' => true,
       'email_verified_at' => now(),
   ]);
   $employee->givePermissionTo(Spatie\Permission\Models\Permission::findOrCreate('view_any_order', 'web'));
   ```

## Integrations

The example environment uses log mail and log broadcasting and leaves Firebase delivery disabled. Set Pusher, Firebase and AWS variables only when testing against dedicated sandbox services. Set `LIVEWIRE_UPLOAD_DISK=s3` and configure S3 for the original storage workflow. Features that explicitly use S3, including discussion attachments, require a configured bucket. Use credentials outside the web root for `FIREBASE_CREDENTIALS`. Public-site Firebase analytics and Zoho SalesIQ are enabled through their optional environment variables.

Run `php artisan test` for the PHPUnit suite. PHPUnit uses a forced in-memory SQLite connection independently of the application database. See [MIGRATION.md](MIGRATION.md) for validation results.
