# FTP deployment

The `Build and deploy over FTP` workflow runs on pushes to `FixedCodingStyle` and
can also be started from the Actions tab. It builds the Laravel dependencies and
Vite assets, then uploads the contents of `public/` to the host's `htdocs/` and
the application (including `vendor/`) to its sibling `LifeClinic/` directory.
It never uploads `.env`. The production `.env` must be created on the host and
kept there.

## GitHub Actions configuration

Add these repository **secrets** under Settings → Secrets and variables →
Actions:

| Secret         | Value                                  |
| -------------- | -------------------------------------- |
| `FTP_SERVER`   | FTP hostname only (no `ftp://` prefix) |
| `FTP_USERNAME` | FTP account username                   |
| `FTP_PASSWORD` | FTP account password                   |

Add these repository **variables** under the same Actions settings:

| Variable         | Value                                                                      |
| ---------------- | -------------------------------------------------------------------------- |
| `FTP_PROTOCOL`   | `ftp` (or `ftps` if supported by the host)                                 |
| `FTP_PORT`       | FTP port, usually `21`                                                     |
| `FTP_HTDOCS_DIR` | FTP-root-relative path to the web root, ending in `/`                      |
| `FTP_APP_DIR`    | FTP-root-relative path to the sibling application directory, ending in `/` |

For example, if the FTP account starts in the parent directory of both folders,
the last two values are `htdocs/` and `LifeClinic/`. Do not include credentials
in variables or commit them. Plain FTP does not encrypt credentials or traffic;
use FTPS if the host offers it.

## First-time host setup

1. Confirm the FTP account can access both sibling directories and that the host
   provides PHP 8.3 or newer.
2. Create the production `.env` in `LifeClinic/`. Set `APP_ENV=production`,
   `APP_DEBUG=false`, `APP_URL`, `APP_KEY`, the host's MySQL connection values,
   `CACHE_STORE=file`, `SESSION_DRIVER=file`, and `QUEUE_CONNECTION=sync`.
   Generate a new key locally with `php artisan key:generate --show`, then add
   it only to the host `.env`; do not commit or share it.
3. The app defaults public uploads to the sibling `htdocs/storage` directory,
   so you do not need to know its absolute server path or set
   `PUBLIC_STORAGE_ROOT`. Ensure PHP can write to that directory, as well as
   `LifeClinic/storage` and `LifeClinic/bootstrap/cache`. If the host places
   the folders differently, set `PUBLIC_STORAGE_ROOT` in `.env` to the
   absolute path of the actual public storage directory. The workflow
   preserves files under `htdocs/storage` and disables PHP access in that
   upload directory.
4. Add the GitHub secrets and variables, then push to `FixedCodingStyle` or
   start the workflow manually.
5. Download `database-initial.sql` from the workflow run and import it into the
   empty database with phpMyAdmin. It contains the schema and Laravel migration
   history, but no application data or seeded admin account.
6. After adding a migration, download `database-migrations.sql` from that run
   and import it into the existing database. It contains only newly added
   migrations and migration-history inserts. Never import the initial schema
   file over an existing database. Applied migration files should not be edited;
   add a new migration instead.

The public `index.php` is adjusted only in the deployment package to load
`../LifeClinic/vendor/autoload.php` and `../LifeClinic/bootstrap/app.php`.
`@vite` remains unchanged: the workflow also deploys the built `public/build`
assets and manifest in the application package. Production uploads are served
from `htdocs/storage` without a Laravel storage symlink.
