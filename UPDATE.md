## Profile, settings and yearly reports

Apply the update ZIP to the previous version with monthly PDF support. Back up your database and any custom files first. Merge the update into the directory containing artisan, preserving .env. Run these commands from that directory before opening the app.

    php artisan optimize:clear
    php artisan migrate

The migration adds an optional unique username and a default_currency column to users. Existing accounts start with MYR and can keep signing in with email. Open your name or initial in the header to edit your profile, change settings or sign out. Changing your email or username requires your current password. Usernames use lowercase letters, digits, dots, underscores or hyphens and must start with a letter or digit.

Settings preselects MYR or IDR for new entries and new bills. Existing records, CSV currencies and MYR reporting are unaffected.

Use Reports > Yearly report to select a calendar year and download its PDF. Each month uses its own exchange rate. Unpaid bills include scheduled future bills through December. The report does not create new bill records. Select a month for itemized details. Downloaded PDFs show full amounts.
