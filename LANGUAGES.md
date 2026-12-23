# Finance Planner languages

For the Guides release, back up your project and database. Extract the Update ZIP into the project root next to artisan, merging folders and replacing matching files. Keep your .env. Run these commands from that directory with PHP 8.2.28.

    php artisan optimize:clear
    php artisan migrate

For a fresh installation use the full package and follow README.md. Keep resources/fonts intact for PDF generation. The Chinese font is a static subset of Noto Sans SC distributed under the included OFL. Keep storage/framework/cache writable.

Open the avatar menu and choose Settings. Set Interface language and PDF report language independently, then save. Both default to English for new and existing accounts. The report preference applies to monthly and yearly PDF downloads. On-screen reports use the interface language. Download a new file after changing the report language. Signed-out pages default to English.

English, Bahasa Indonesia, Bahasa Melayu and Mandarin (Simplified Chinese) are available. Changing languages preserves user-entered text, numbers, currencies and CSV headers.
