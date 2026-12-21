# Local development

## Requirements

- **PHP 8.4 or newer** (developed on 8.6). These extensions must be enabled in `php.ini`: `pdo_pgsql` and `pgsql` for the app database, and `pdo_sqlite` for the test suite. Run `php -m` to check.
- **PostgreSQL 16** for the app database. The production target is Railway's managed Postgres.
- **Node 22** for Vite and Tailwind.

## Database

The app uses PostgreSQL locally, matching production. `.env.example` expects:

| Setting | Value |
| --- | --- |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `5432` |
| `DB_DATABASE` | `devjobs` |
| `DB_USERNAME` | `devjobs` |
| `DB_PASSWORD` | your own local password (never commit it) |

Create the role and database once, as the Postgres superuser. `psql` prompts for the superuser password:

```sql
CREATE ROLE devjobs WITH LOGIN PASSWORD 'choose-a-local-password';
CREATE DATABASE devjobs OWNER devjobs;
```

Then put the same password in `.env` as `DB_PASSWORD` and run `php artisan migrate --seed`.

The seed adds a test user and the 12 companies and 15 jobs from the designs. To reset just the jobs to that sample data, run `php artisan db:seed --class=JobListingSeeder`. It replaces the jobs it added before rather than duplicating them. Company sites and apply links point at `example.com`.

Uploaded company logos are stored in `storage/app/public/logos`. Run `php artisan storage:link` once so the site can serve them from `/storage`.

## Employer dashboard

Sign in (the seeded account is `test@example.com`, with the password from `UserFactory`) and open `/dashboard`. Set up a company first, then post, edit and delete its jobs. Each user manages one company and can only change that company's jobs. The seeded sample companies have no owner.

## Tests

`phpunit.xml` runs the test suite against an in-memory SQLite database. This keeps tests fast and independent of your local data, which is why `pdo_sqlite` must stay enabled.

CI runs the same tests against Postgres, which production uses, so it catches anything that behaves differently there. To do the same locally, point the tests at a separate, empty database (never your app database: each test wipes it). Environment variables override `phpunit.xml`:

```powershell
$env:DB_CONNECTION='pgsql'; $env:DB_DATABASE='devjobs_testing'; php artisan test; Remove-Item Env:DB_CONNECTION, Env:DB_DATABASE
```

## CI

The GitHub Actions workflow (`.github/workflows/tests.yml`) starts a throwaway `postgres:16` service. `composer setup` runs the migrations against it, then lint, static analysis and the test suite run, with the tests on that Postgres database rather than SQLite.

## Running the app

```powershell
composer dev
```

This runs the app's development processes, including the Laravel server and Vite, together. If pages load without styles while the dev server isn't running, delete the leftover `public/hot` file.

If you add a new Blade file while `composer dev` is running and some of its classes don't apply, Vite's Tailwind scan hasn't picked up the new file yet. Save `resources/css/app.css` (or restart `composer dev`) to trigger a full rescan.

To try the employer dashboard without an account, use **Try the demo** in the header (see [demo mode](demo-mode.md)). To clear out expired demo accounts by hand, run `php artisan model:prune --model="App\Models\User"`.

To deploy, see [Deploying to Railway](deploy-railway.md).

The design system page lives at `/design-system` in local and other non-production environments. Its Pages section links to previews of every error page and the account emails.

Locally, emails aren't sent: with `MAIL_MAILER=log` they're written to `storage/logs/laravel.log`, so look there for the verification and password-reset links.
