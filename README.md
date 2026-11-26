# CampusBooking

CampusBooking is an Indonesian-language room and laboratory booking portal. Users browse facilities, check the calendar, submit bookings and request cancellations. Administrators manage campus facilities, users, approvals, reports and audit records. Administrators enroll an authenticator on their first sign-in.

## Run on Laragon

Use PHP 8.3 with PDO MySQL, OpenSSL, mbstring, intl and the standard Laravel PHP extensions, MySQL 8 with InnoDB, Composer and a compatible Node.js runtime. Create a dedicated MySQL database and application account. Point the Laragon virtual host’s document root to the repository’s public directory.

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
npm ci
npm run build
```

Set the database connection to your MySQL database in .env, then run the migrations with a database account that can manage the schema. The default seeder adds fictitious buildings and facilities.

```powershell
php artisan migrate --seed
php artisan campus:admin admin@example.test --name="Admin Demo"
php -S 127.0.0.1:8000 -t public
```

The administrator command prompts for a password privately. Scan the enrollment QR code with an authenticator, enter the current code, then use **Pengguna** to provision synthetic User accounts. All dashboard data comes from the database.

For an HTTPS Laragon virtual host, use its HTTPS origin for APP_URL and set APP_REQUIRE_HTTPS=true. Configure SMTP to deliver password reset email. The local array mailer discards outgoing mail after the request. Use a local test mail sink for synthetic reset demonstrations.

## Verification

The default PHPUnit configuration uses disposable in-memory SQLite for portable feature tests. Set the environment variables below to run the same suite and the two concurrent transaction tests against MySQL. Supply the test database password through your environment. Use a disposable database and choose a name ending in _test.

```powershell
$env:DB_CONNECTION = "mysql"
$env:DB_DATABASE = "campus_booking_test"
$env:DB_USERNAME = "campus_booking_test"
$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3306"
php artisan test
php vendor/bin/phpstan analyse --memory-limit=512M
php vendor/bin/pint --test
composer audit --locked
npm audit
```

The test schema is migrated and reset during verification. Concurrency tests start two independent PHP processes against the same room.

See the [requirement matrix](docs/requirements.md) and [security and deployment notes](docs/security.md).
