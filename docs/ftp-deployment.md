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

## Clinic operations rollout

Pushing to `FixedCodingStyle` starts an FTP deployment automatically. Do not
push a release until the clinic has approved the change and a restorable backup
of the production database and private application files has been verified.
The workflow uploads code; it does not apply migrations or seed production
data.

Before enabling the new clinic workflows:

1. Deploy to a staging host first and verify the patient evaluation-to-treatment
   flow, reception queue, package use, lab-result access, payments, inventory
   receipt, GPS attendance, Arabic/English UI, and role restrictions with
   synthetic data.
2. Before production, take and verify a backup of the existing database and
   `LifeClinic/storage` (which contains private laboratory-result uploads).
3. After the approved code upload, download that run's
   `database-migrations.sql` artifact and import it into the existing database.
   Do not import `database-initial.sql` into a populated clinic database.
4. Run `php artisan db:seed --class='Database\Seeders\RbacSeeder' --force` and
   then `php artisan db:seed --class='Database\Seeders\MenuItemSeeder' --force`
   from the application directory. Review staff permissions before they use
   the new pages; the RBAC seeder also refreshes built-in role names in English
   and Arabic. The seeders add permissions but do not decide which staff roles
   should receive access.
5. In clinic setup, configure each branch's latitude, longitude, and attendance
   radius. Create the clinic's actual services, packages, clinicians,
   insurance companies, and role permissions; the application does not seed
   clinic-specific package or payer rules.
6. Confirm the clinic's manual insurance-claim and payroll procedures, privacy
   and retention requirements, and who is authorized to access clinical
   records and lab files before real patient use.

The application tracks insurance coverage, claim status, invoice payments,
attendance, and payroll inputs, but it does not integrate with insurers or
calculate insurer adjudication, payroll rules, or statutory deductions.
Insurance visits-used counts are manually maintained. GPS geofencing validates
reported browser coordinates and is not a tamper-proof attendance device.
