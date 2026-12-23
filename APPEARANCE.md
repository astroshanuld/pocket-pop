## Appearance

New users choose Light, Dark or System after registration. Existing users and signed-out pages default to System. This follows the browser or operating system color scheme. Select your name or initial, then Settings, to preview and save a theme. Preferences are stored per account. Reports remain light for printing.

For an existing installation with yearly reports, back up your database and merge the update files into the folder containing artisan, including the app folder. Keep your .env file. Run these commands from the project root.

    php artisan optimize:clear
    php artisan migrate

The migration adds users.theme with a default of system. No new Composer dependencies are needed.
