# HMR Project Notes (SQL Migration + Hosting + Security)

## Current Architecture Status

- Content management has been migrated from XML to SQL-backed storage.
- Admin and site reads/writes now go through a repository layer using Eloquent models.
- Existing XML content was imported into the database.

### Data Migration Completed

- Migrations created:
  - `pages`
  - `page_sections`
  - `site_settings`
- Import command executed successfully:
  - `php artisan import:xml-to-db --force`
- Imported data summary:
  - Pages: 9
  - Sections: 38

## Security Posture

### SQL Injection Protection

- No raw SQL string concatenation is used in the migration/repository path.
- Database access uses Laravel Eloquent / query builder (parameterized queries via PDO).
- This significantly reduces SQL injection risk.

### Existing App Hardening (already applied)

- Admin login uses server-side validation and rate limiting.
- Login comparison uses timing-safe checks.
- Session regeneration on login and full invalidation on logout.
- `ADMIN_PASSWORD` comes from environment config (no insecure fallback).

## Local Database Access (SQLite)

Current local DB file:

- `database/database.sqlite`

Ways to inspect tables:

1. VS Code extension: SQLite Viewer / Database Client
2. DB Browser for SQLite (desktop app)
3. Artisan/Tinker:
   - `php artisan tinker`
   - `\App\Models\Page::all();`
   - `\App\Models\PageSection::all();`
   - `\App\Models\SiteSetting::all();`
4. Table overview commands:
   - `php artisan db:table pages`
   - `php artisan db:table page_sections`
   - `php artisan db:table site_settings`

## Measured Size and Capacity Snapshot

Measured on current workspace:

- Full project folder: ~851.7 MB
- App + vendor + public + database footprint: ~791.5 MB
- node_modules only: ~62.1 MB
- SQLite DB file: ~188 KB
- Program assets folder: ~1.13 MB

### Interpretation

- SQL data is currently very small.
- Most storage is code/dependencies, not database rows.
- Future storage growth will mostly come from uploaded media and logs, not table size.

## Performance Expectations

- Current content scale (9 pages / 38 sections) is lightweight.
- SQL-backed reads at this size should be fast on standard shared hosting.
- Likely bottlenecks on shared hosting are CPU/IO limits and uncached rendering, not DB size.

## Suggested Bluehost Capacity Plan

### Starter

- Traffic: ~5k to 20k visits/month
- Practical storage target: 2 to 3 GB

### Growth

- Traffic: ~20k to 80k visits/month
- Practical storage target: 5 to 10 GB

### High Growth

- Traffic: 80k+ visits/month
- Practical storage target: 15+ GB

Recommendation for this project: choose a plan with at least 10 GB practical room to include growth, logs, and backups.

## Bluehost Go-Live Checklist

## 1) Prepare Production Environment Values

Set these on server `.env`:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://yourdomain.com`
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=your_bluehost_db`
- `DB_USERNAME=your_bluehost_user`
- `DB_PASSWORD=your_strong_db_password`
- `ADMIN_PASSWORD=your_strong_admin_password`

## 2) Build Frontend Assets (before upload)

- `npm install`
- `npm run build`

Ensure built assets exist under `public/build`.

## 3) Bluehost Setup

- Create MySQL DB + user + privileges in cPanel.
- Enable SSL certificate (Lets Encrypt/free SSL in cPanel).
- Point domain DNS to Bluehost.

## 4) Upload and Web Root

- Upload project files to server.
- Preferred: set document root to Laravel `public` folder.
- If `public` cannot be document root, move/copy `public` contents to `public_html` and update `index.php` paths accordingly.

## 5) Laravel Init Commands

Run on server:

- `php artisan key:generate` (if needed)
- `php artisan optimize:clear`
- `php artisan migrate --force`

If importing XML content on production:

- `php artisan import:xml-to-db --force`

## 6) Performance Caches

- `php artisan config:cache`
- `php artisan route:cache`
- `php artisan view:cache`

## 7) File Permissions / Links

- Ensure writable permissions for:
  - `storage`
  - `bootstrap/cache`
- If needed:
  - `php artisan storage:link`

## 8) HTTPS Enforcement

- Keep `APP_URL` as `https://...`
- Enable and force HTTPS at hosting layer.
- Optionally force HTTPS in app service provider for production.

## 9) Smoke Test

- Homepage and key internal pages load
- Admin login works
- Admin edit persists to DB
- No critical errors in `storage/logs/laravel.log`

## Ongoing Ops Recommendations

- Keep `APP_DEBUG=false` in production always.
- Rotate logs and monitor disk use monthly.
- Back up DB regularly.
- Monitor upload/media growth, since it will outpace SQL table growth.
