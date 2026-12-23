# Finance Planner

A personal Laravel 12 and MySQL expense tracker. It starts empty. Your Google Sheet stays separate. There is no bank connection, wallet balance, or spreadsheet sync.

For Apache, PHP 8.4-FPM and subdirectory hosting, see the [deployment guide](DEPLOYMENT.md).

## Quick start

Install 64-bit PHP 8.2.28 with PDO MySQL, BCMath, mbstring, XML, DOM, ctype, curl, fileinfo, OpenSSL and the other Laravel extensions, Composer 2, and MySQL 8. Use a fresh database. From a MySQL client run

    CREATE DATABASE finance_planner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

Extract the ZIP including hidden files. In the folder containing artisan, run

    composer install
    cp .env.example .env

In Windows PowerShell use Copy-Item .env.example .env for the second command. Edit .env for your database host, port, database, username and password. Use a dedicated database user with permissions on this database. Then run

    php artisan key:generate
    php artisan migrate
    php artisan serve

Visit http://127.0.0.1:8000/login?join=1 and create your account. Use the server address printed by Artisan if it differs. Blade, CSS and JavaScript are included directly. No Node build, external fonts or scheduled worker are required. Composer needs internet access on first install. Keep the included composer.lock for repeatable installs.

## Using the planner

- On Overview and Reports, use the eye beside each summary amount to reveal or hide it. The amounts start hidden on every page load. This is a visual mask only.

- Add one receipt per place and date. Enter the entire price of each line, including separate lines for tax and service charges when needed. Categories accept custom text. Select any journal entry to edit or delete it.
- Mark wallet top-ups as transfers to exclude them from spending. Record purchases when you spend the money. Older spreadsheet totals may include top-ups.
- Set your monthly rate under Plan. The default is 4,000 IDR per MYR from the sheet. Each line converts separately, rounded half up to sen. Rates apply to the selected month. Updating one recalculates that month. This is a reporting rate, not a live quote.
- Bills appear automatically when you open a month. The last day is used if a month is too short. Expand a bill to edit its amount or mark it paid or skipped. Stop a series after the chosen month and create a new series to change future defaults. Future paid records are retained. Avoid recording the same bill in the journal.
- Daily totals show gross journal expenses. Net spending adds paid bills and subtracts refunds and fully received claims. Claims are credited to the original expense month and bills to their scheduled month. Split partial claims into separate items. Projected spending adds unpaid bills. The monthly budget counts only journal receipts marked as expenses. Monthly bills, transfers, income, refunds and reimbursements do not change the remaining budget. Reports show recorded income separately.
- Settings default to Asia/Kuala_Lumpur. Registration is enabled for setup. For private hosting, set APP_ALLOW_REGISTRATION=false after registering, APP_DEBUG=false, APP_ENV=production, APP_URL to your HTTPS URL and SESSION_SECURE_COOKIE=true. Run php artisan config:clear after changes. Serve only public/ via a production web server. Keep .env private, back up MySQL and APP_KEY, and allow PHP to write storage and bootstrap/cache. Password recovery by email is not included.

## Verification

Run composer test with PDO SQLite enabled. Tests use an in-memory database. For a MySQL smoke check, create an expense for RM 3.25 and RM 6.00, add a transfer of RM 20, and mark an IDR 176,590 bill paid at the default rate. Expect RM 9.25 in daily expenses and RM 53.40 net spending. Check that the next month's bill starts unpaid.

Verified on XAMPP PHP 8.2.28 with Laravel 12.77.0 and PHPUnit 11.5.58. All 5 tests passed with 57 assertions using SQLite. MySQL was not tested. Composer resolves dependencies for PHP 8.2.28.


