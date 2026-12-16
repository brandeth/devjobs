# Demo mode

devjobs is a portfolio project, so anyone can try the employer dashboard without signing up, and nothing they write is ever shown to anyone else. That handles abuse (offensive job posts, unwanted images) at the root instead of trying to filter it out once it's public.

## How it works

1. **Try the demo** (in the header, and on the log in and sign up pages) sends a `POST /demo`. [`DemoController`](../app/Http/Controllers/DemoController.php) runs [`CreateDemoAccount`](../app/Actions/Demo/CreateDemoAccount.php) and signs the visitor in. The account comes with a sample company ("Demo Studio") and two jobs to edit.
   - It's verified straight away. Its email is on the reserved `.invalid` domain, so no mail can reach anyone, and its password is random, so nobody can sign back in to it.
   - `users.demo_expires_at` marks it as a demo account (`User::isDemo()`) and says when it's deleted.
2. **Private content.** A demo account's jobs appear on the board, in search and on their job page only for that account (`JobListing::scopeVisibleTo()` and `isVisibleTo()`). Everyone else gets a 404, as if the job didn't exist. The account's company and logo only appear alongside those jobs. Uploaded logos get random file names, so they can't be guessed either.
   - The seeded companies (no owner) and real accounts' jobs are public as usual.
3. **Notices.** The dashboard tells demo accounts their content is private and when it's deleted, and their job pages say "Only you can see this job".
4. **No settings.** Demo accounts can't open Settings ([`EnsureNotDemoAccount`](../app/Http/Middleware/EnsureNotDemoAccount.php)). Changing the email would send mail to any address a visitor typed.
5. **Cleanup.** A demo account is deleted with its company, jobs and logo file:
   - as soon as it logs out (a `Logout` listener in `AppServiceProvider`), and
   - once it has expired, the next time anyone starts a demo (`DemoController`), or by the hourly `model:prune` where a scheduler runs (`routes/console.php`). Both use `User::prunable()`.

## Limits

Set in [`config/demo.php`](../config/demo.php), from the environment:

| Setting | Default | What it limits |
|---|---|---|
| `DEMO_ENABLED` | `true` | Shows "Try the demo" and allows `POST /demo` (404 when off). |
| `DEMO_LIFETIME_HOURS` | 24 | How long a demo account lasts. |
| `DEMO_PER_IP_PER_HOUR` | 5 | Demo accounts one IP address can start an hour (then a 429 page). |
| `DEMO_MAX_ACCOUNTS` | 500 | Demo accounts at once, so scripts can't fill the database by switching IP addresses. |
| `DEMO_MAX_JOBS` | 10 | Jobs per demo account (`JobListingPolicy::create()`). |

Logos are already limited to PNG, JPG or WebP, 1 MB and 2000×2000px, and one per company (a replaced logo's file is deleted).

## Blocked words

Company names, websites and every job field are checked against [`config/blocklist.php`](../config/blocklist.php) by [`NoBlockedWords`](../app/Rules/NoBlockedWords.php). It matches whole words, ignoring case and common letter swaps (`sh1t`, `$hit`), so "assistant" and "Scunthorpe" still pass. An entry ending in `*` also matches longer words. It's easy to get around, so it's a second line of defence; add words to the list as needed.

## Running it publicly

The full Railway setup is in [Deploying to Railway](deploy-railway.md). In short:

For the portfolio deployment, in `.env`:

```dotenv
DEMO_ENABLED=true
REGISTRATION_ENABLED=false
```

- `REGISTRATION_ENABLED=false` removes the sign-up page and link, so the only accounts are demo ones and yours. Otherwise, accounts created by signing up post publicly like a real job board. It's read when the app boots, so run `php artisan config:cache` again after changing it.
- Expired accounts are cleared out whenever a new demo starts, so no scheduler is needed. Where one runs, the hourly `model:prune` in `routes/console.php` also removes them.
- If logos are stored on a cloud disk instead of the local `public` disk, check that `User::pruning()` still deletes them.
