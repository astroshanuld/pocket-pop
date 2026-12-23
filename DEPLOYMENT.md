# Deploy Finance Planner at a domain root or under an Apache Alias

Laravel reads the public base path from the HTTP request. Keep the mount point out of routes and templates. Use the same application files for every deployment.

## 1. Configure the environment

Keep the existing private `.env`, application key and database connection. For a new installation, create `.env` from `.env.example` and generate the key once with `php8.4 artisan key:generate`. Never replace an existing key. Use `APP_ENV=production` and `APP_DEBUG=false` on the server. Set `APP_ALLOW_REGISTRATION=false` if public signups should be closed.

For the current HTTP test site, set these values in `.env`.

```dotenv
APP_URL=http://pocketpop.test/finance-planner
SESSION_COOKIE=finance_planner_session
SESSION_PATH=/finance-planner
SESSION_SECURE_COOKIE=false
```

Choose the matching values for other environments.

| Deployment | APP_URL | SESSION_PATH | SESSION_SECURE_COOKIE |
| --- | --- | --- | --- |
| Local development | http://localhost:8000 | / | false |
| Dedicated HTTPS host | https://finance.example.com | / | true |
| HTTPS under an alias | https://example.com/finance-planner | /finance-planner | true |

- Set `APP_URL` to the external address without a trailing slash or `/public`. It supplies the URL for console commands. The web server must also preserve the incoming host, scheme and mount point.
- Leave `ASSET_URL` **unset** for automatic detection. To pin the asset location on the test site, use `ASSET_URL=http://pocketpop.test/finance-planner`. It replaces the asset base. Include the mount once. A separate static host must serve the favicon, all of `assets/` and `receipt-template.csv`.
- Give each installation a unique `SESSION_COOKIE` name. Keep `SESSION_DOMAIN` unset for host-only cookies. `SESSION_PATH` also scopes the CSRF cookie. Avoid overlapping installations on one host when possible. A cookie path does not isolate mutually untrusted sites.
- During an HTTP to HTTPS move, configure the certificate and HTTPS virtual host first. Change `APP_URL`, any explicit `ASSET_URL` and `SESSION_SECURE_COOKIE=true` together, refresh caches and verify HTTPS before redirecting traffic. Scope redirects to this app. Use HTTP only for testing with disposable data. If TLS terminates upstream, forward the original host and scheme and trust only the known proxy addresses.

## 2. Scope Apache and PHP to this application

On the existing Ubuntu host, check the enabled modules, site and actual PHP 8.4 socket.

```bash
sudo apache2ctl -S
sudo apache2ctl -M | grep -E 'alias|dir|rewrite|proxy|proxy_fcgi'
systemctl is-active php8.4-fpm
ls -l /run/php/php8.4-fpm.sock
php8.4 -v
```

For the shared host, check the existing site virtual host against this example. Keep one Alias, with no trailing slash on either side. Leave the existing `/var/www/html` document root and PHP 7.4 configuration intact. If these directives already work, keep them. Substitute the actual PHP 8.4 pool socket if it differs.

```apache
Alias "/finance-planner" "/var/www/laravel/finance-planner/public"

<Directory "/var/www/laravel/finance-planner/public">
    Options +FollowSymLinks -Indexes -MultiViews
    AllowOverride FileInfo
    DirectoryIndex index.php
    Require all granted
    <FilesMatch "\.php$">
        SetHandler "proxy:unix:/run/php/php8.4-fpm.sock|fcgi://localhost/"
    </FilesMatch>
</Directory>
```

For a **dedicated host** use `DocumentRoot "/var/www/laravel/finance-planner/public"` in its own virtual host, omit the Alias and retain the Directory block. Serve only `public/`. Keep `public/.htaccess` in the deployment. It rewrites non-file requests to the relative front controller `index.php`. Apache 2.4.52 supports deriving the rewrite base from the Alias. Keep the standard directory slash redirect so the plain mount resolves to `/finance-planner/`. See Apache's [Alias](https://httpd.apache.org/docs/2.4/mod/mod_alias.html#alias), [RewriteBase](https://httpd.apache.org/docs/2.4/mod/mod_rewrite.html#rewritebase) and [FastCGI handler](https://httpd.apache.org/docs/2.4/mod/mod_proxy_fcgi.html) documentation.

Check for conflicting virtual-host-wide handlers or rewrites if the wrong PHP pool serves this directory. Do not enable PHP 8.4 globally, change CLI alternatives, or add aliases for individual routes. Only if site configuration changed, run `sudo apache2ctl configtest && sudo systemctl reload apache2`.

## 3. Deploy the release

Use the deploy account. Confirm it and the PHP 8.4 pool can write `storage/` and `bootstrap/cache/`. Keep the existing lock file. On this server the plain `php` command selects PHP 7.4.

```bash
cd /var/www/laravel/finance-planner
php8.4 /usr/local/bin/composer install --no-dev --optimize-autoloader
php8.4 /usr/local/bin/composer check-platform-reqs --no-dev
php8.4 artisan config:clear
php8.4 artisan route:clear
php8.4 artisan view:clear
php8.4 artisan route:list --except-vendor
```

This URL fix needs no schema migration. For a fresh database follow the README setup with `php8.4 artisan migrate --force` after checking the database target. Blade, CSS and JavaScript ship directly. There is no Vite, npm or frontend compilation step. Include `resources/fonts/` for PDFs.

Once the configuration is correct, optionally rebuild production caches.

```bash
php8.4 artisan config:cache
php8.4 artisan route:cache
php8.4 artisan view:cache
```

Repeat the clear and rebuild steps after changing environment values. Avoid clearing unrelated application caches.

## 4. Verify the deployment

Use the public URL without a trailing slash. For a dedicated host substitute its origin.

```bash
base=http://pocketpop.test/finance-planner
curl -fsS "$base/login" | grep -F "action=\"$base/login\""
curl -sS -D - -o /dev/null "$base/journal?month=2026-05" | grep -i '^location:'
curl -sS -D - -o /dev/null "$base/login" | grep -i '^set-cookie:' | sed -E 's/=[^;]+;/=<redacted>;/'
for path in / /favicon.svg /assets/pop.css /assets/pop.js /receipt-template.csv; do
    curl -fsSL -o /dev/null -w '%{http_code} %{url_effective}\n' "$base$path"
done
```

Expect the login form and protected-page redirect to target `$base/login`. Check the cookie path and Secure flag. With a test account, open a protected month before signing in, confirm that month reopens, try the mobile menu, download a report and sign out. Verify a known legacy application still responds as before.

For development tests use an isolated checkout with development dependencies, SQLite and no production configuration cache. Run `php8.4 vendor/bin/phpunit --filter DeploymentTest` followed by `php8.4 vendor/bin/phpunit`. The tests set the script path and send full request URLs, including nested aliases.

## Troubleshooting

- **Missing prefix or Apache 404** — check the selected virtual host, Alias, rewrite module and `AllowOverride FileInfo`. For the test login, PHP should see `REQUEST_URI=/finance-planner/login` and `SCRIPT_NAME=/finance-planner/index.php`. Check the site logs privately. An incorrect script path cannot be repaired by changing `APP_URL` alone.
- **Duplicate prefix or broken CSS** — remove manual route prefixes and clear stale configuration and views. Unset an obsolete `ASSET_URL`. Verify the external host and scheme.
- **Login loop or 419** — reload the form after session expiry. Check cookie path, Secure flag, host and session storage permissions. Clear stale Finance Planner cookies at both the old and new paths or choose a fresh unique session cookie name. Preserve other applications' cookies. Keep CSRF verification enabled.
- **Wrong PHP version or 503** — check the site's handler, pool status and socket permissions. A successful CLI check only identifies the CLI binary. Verify FPM separately.
