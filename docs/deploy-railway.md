# Deploying to Railway

devjobs runs on [Railway](https://railway.com) as one app service and a Postgres database, with an optional volume for uploaded logos. The live site is a portfolio demo: sign-up is off, and visitors use [demo mode](demo-mode.md).

Railway builds the app with **Railpack**. It detects Laravel, installs PHP (8.4, from `composer.json`) with the extensions `composer.json` asks for (`ext-pdo_pgsql`), runs `composer install` and `npm run build`, and serves `public/`. Each time the app starts, Railpack's start script runs `migrate --force`, `storage:link`, `optimize:clear` (which includes clearing the cache) and `optimize`. (Railway's Laravel guide and the Railpack docs differ on the web server, php-fpm with Caddy or FrankenPHP; nothing here depends on which.)

Railway's file-based config (`railway.json`) can't be used by new services any more, so the settings below are made in the dashboard, once. Everything else is in the repo:

| In the repo | What it does |
|---|---|
| [`railway/pre-deploy.sh`](../railway/pre-deploy.sh) | Runs migrations and refreshes the sample jobs before each deploy goes live. |
| `bootstrap/app.php` (`trustProxies`) | Trusts Railway's proxy, for https URLs and visitors' real IPs (the demo's per-IP limit needs them). |
| `DatabaseSeeder` | Never creates the `test@example.com` account in production. |
| `JobListingSeeder` | Updates the sample jobs in place, so their links keep working across deploys. |

## 1. Create the project

1. In Railway, **New Project → Deploy from GitHub repo**, and pick this repository. That creates the app service. Let the first build fail or cancel it; it needs the variables below.
2. In the project, **Create → Database → PostgreSQL**. Railway names the service `Postgres`.

## 2. App variables

On the app service, **Variables → Raw Editor**, paste this, and fill in the two marked values:

```dotenv
APP_NAME=devjobs
APP_ENV=production
APP_DEBUG=false
APP_KEY=                                  # see below
APP_URL=https://YOUR-DOMAIN               # see step 3

DB_CONNECTION=pgsql
DB_URL=${{Postgres.DATABASE_URL}}

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync

LOG_CHANNEL=stderr
LOG_STDERR_FORMATTER=\Monolog\Formatter\JsonFormatter

# No email is ever needed: sign-up is off, and demo addresses can't receive mail.
MAIL_MAILER=log

DEMO_ENABLED=true
REGISTRATION_ENABLED=false
```

Don't set `RAILPACK_SKIP_MIGRATIONS`. Railpack's start-up step migrates, then clears the cache, and with `CACHE_STORE=database` clearing the cache needs the `cache` table. If migrations were skipped there and the pre-deploy command hadn't run, the app would crash on start. Migrating in both places is harmless: the second run finds nothing to do.

- **APP_KEY:** run `php artisan key:generate --show` on your computer and paste the output (it starts with `base64:`). Keep it the same from then on: changing it signs everyone out.
- `${{Postgres.DATABASE_URL}}` is a reference: Railway fills in the database's URL. If you renamed the database service, use its name instead of `Postgres`.
- The demo limits (`DEMO_LIFETIME_HOURS`, `DEMO_PER_IP_PER_HOUR`, `DEMO_MAX_ACCOUNTS`, `DEMO_MAX_JOBS`) can be added too; see [demo mode](demo-mode.md).

## 3. App settings

On the app service, **Settings**:

- **Networking → Public Networking → Generate Domain** (or add your own domain). Put the address in `APP_URL`, with `https://`.
- **Deploy → Pre-Deploy Command:** `sh railway/pre-deploy.sh`
  It runs in a separate container before the new version goes live. If a migration fails, the deploy stops and the old version keeps running. It also seeds the sample jobs, so without it the board stays empty. Check it ran: the deployment's logs have a pre-deploy section ending in "15 job listings in the database."
- **Deploy → Healthcheck Path:** `/up` (Laravel's health check page), so a broken version never replaces a working one.

Then **Deploy**. The first pre-deploy creates the tables and the 15 sample jobs.

## 4. Logo uploads (volume)

Uploaded logos are saved in `storage/app/public`. A container's files are wiped on every deploy, so without a volume a demo's logo would disappear after a redeploy (seeded logos aren't affected).

Add a volume to the app service (in the project canvas, or **Create → Volume** and attach it to the app), with the mount path:

```
/app/storage/app/public
```

- One volume per service, and a service with a volume can't have replicas. Redeploys have a few seconds of downtime, since the old and new versions can't share the volume.
- If uploads fail with a permission error, add the variable `RAILWAY_RUN_UID=0`.
- Size: demo logos are 1 MB at most and deleted with their demo, so the smallest volume is plenty.

## 5. Cleaning up demo accounts

Nothing extra is needed. Demo accounts are deleted when they log out, and expired ones are cleared out every time someone starts a new demo.

If you'd still like expired demos removed on a schedule, add a **cron service**: **Create → GitHub Repo**, the same repository, with the same variables (copy them, or use shared variables), and in its settings:

- **Custom Start Command:** `php artisan model:prune --model="App\Models\User"`
- **Cron Schedule:** `0 * * * *` (hourly, in UTC; Railway allows at most one run every 5 minutes)
- No public domain, pre-deploy command or volume.

## 6. Check it

After the first deploy, on the live site:

- [ ] The board shows the 15 sample jobs, and the tab reads "devjobs | Find developer jobs".
- [ ] The header has **Log in** and **Try the demo**; `/register` gives the 404 page.
- [ ] **Try the demo** opens the dashboard with "You're using a demo account".
- [ ] Post a job in the demo, then open its link in a private window: it gives the 404 page.
- [ ] Upload a logo in the demo; it shows in the company preview and on your job page.
- [ ] Log out of the demo, and its job link gives the 404 page for you too.
- [ ] `/design-system` gives the 404 page (it's only available outside production).
- [ ] Links and assets use `https://` (view the page source).

## Updating

Push to the branch the service deploys from (usually `main`). Railway builds the new version, runs the pre-deploy command, checks `/up`, then switches over.

- New migrations run automatically.
- The sample jobs are refreshed on each deploy: same links, with fresh "posted" times. To change them, edit [`JobListingSeeder`](../database/seeders/JobListingSeeder.php).
- To change a variable, edit it in **Variables**; Railway redeploys.

## Logs and troubleshooting

- **Logs:** the service's **Deployments → View Logs**. Errors appear as JSON lines (`LOG_CHANNEL=stderr`).
- **Pre-deploy failed:** its log shows the failing migration or seeder. Nothing changed on the live site.
- **`relation "cache" does not exist` on start:** the database hasn't been migrated. Check the pre-deploy command is set (step 3) and that `RAILPACK_SKIP_MIGRATIONS` isn't set, then redeploy.
- **The board is empty:** the pre-deploy command didn't run, so the sample jobs weren't seeded. Set it (step 3) and redeploy.
- **"No application encryption key":** `APP_KEY` is missing.
- **Mixed-content warnings or `http://` links:** check `APP_URL` starts with `https://`.
- **Every visitor hits the demo's "Too many tries" page:** the app isn't seeing visitors' IPs. Check that `bootstrap/app.php` still trusts proxies.
