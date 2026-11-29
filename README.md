# PerkNest — Customer Loyalty Rewards System

PerkNest is a separate visual version of the Customer Loyalty Rewards System, using a warm editorial plum-and-coral theme, serif display typography and asymmetric rounded panels.
PerkNest is a PHP + MySQL/MariaDB loyalty platform for a factory that sells physical products in boxes. The factory generates unique one-time codes and places them inside sealed product packaging. Customers create accounts, enter a code to prove purchase, earn points, and redeem points for rewards. The factory owner can monitor code usage, customers, batches, reward inventory and redemption requests.

## Main features

### Customer
- Register/login with mobile number and password.
- Claim a unique 12-character code found inside an eligible product box.
- Earn points only when a valid unused code is accepted.
- View point balance and points ledger.
- Browse rewards and request redemption.

### Factory owner
- Dashboard with registered customers, redeemed codes, unused codes and recent claims.
- Generate code batches with configurable points per box.
- Download newly generated codes as CSV for packaging/printing.
- Review batch usage and detect unusual claim activity.
- Add/deactivate rewards and manage stock.
- Approve, fulfil, or cancel redemption requests. Cancelling refunds points and restores stock.

### Fraud controls
- Codes are generated using a cryptographically secure random generator.
- Only SHA-256 hashes of codes are stored in the database.
- Each code has a unique database constraint and can move from unused to redeemed once.
- Claim runs inside a database transaction and locks the code row (`FOR UPDATE`) to reduce race-condition double claims.
- Code format validation and IP-based attempt limit (10 attempts/hour).
- Customer passwords are stored using PHP `password_hash`; prepared SQL statements and CSRF tokens protect form actions.

## Technology stack

PHP 8.1+, MySQL 8+ or compatible MariaDB, HTML, CSS, vanilla JavaScript, PDO. No Composer dependencies.

## Requirements

PHP extensions: `pdo_mysql`, `mbstring`, `fileinfo`. WAMP/Apache or another PHP-capable web server. InnoDB support is required.

## Run locally with WAMP

1. Extract the project to `C:\wamp64\www\perknest-rewards\`.
2. Start WAMP and use the database server that is running (MySQL or MariaDB).
3. Open phpMyAdmin using the same database server/port that PHP will use.
4. Import `database/schema.sql`. This creates the `perknest` database and tables.
5. Open `config/config.php`. Set `DB_PORT` to the active database port shown by WAMP. This project defaults to `3307` for a common WAMP MariaDB setup; change it if your active DB uses another port.
6. Set `DB_USER` and `DB_PASS` to match your local DB login. For a local root account with no password, leave `DB_PASS` empty.
7. Create the upload folder if needed and ensure it is writable by Apache.
8. Configure the factory-owner admin password securely using the ADMIN_PASSWORD_HASH environment variable. Do not publish demo credentials or use a classroom demo password on a public server.
9. For a real deployment, generate your own hash with `php -r "echo password_hash('ChooseYourOwnPassword', PASSWORD_DEFAULT), PHP_EOL;"` and set it as the `ADMIN_PASSWORD_HASH` environment variable. This environment value overrides the local demo hash. Do not use the demo password on a public server.
10. Open `http://localhost/perknest-rewards/`.

## Important URLs

| Page | Link |
|---|---|
| Customer Home | [Open Customer Home](http://localhost/perknest-rewards/) |
| Customer Registration | [Register](http://localhost/perknest-rewards/register.php) |
| Customer Login | [Login](http://localhost/perknest-rewards/login.php) |
| Factory Owner Login | [Admin Login](http://localhost/perknest-rewards/admin/login.php) |
## Demo workflow

1. Sign in as the factory owner.
2. Open Code batches and create a small batch, e.g. 5 codes worth 10 points each.
3. Download the CSV immediately. These plaintext codes are shown only once; the database stores hashes, not recoverable original codes.
4. Create a customer account.
5. Claim one code from the CSV as if it were printed inside a purchased product box.
6. Try to claim the same code again from the same or another account; it must be rejected.
7. Open Rewards and redeem an item if the balance is sufficient.
8. Return to the owner dashboard and review the claim and redemption request.

## Factory owner login

- Local admin URL: `http://localhost/perknest-rewards/admin/login.php`
- Admin authentication uses a password hash configured locally.
- Keep all admin credentials private and never commit passwords or private hashes to the public repository.

## Faculty Demo Access

The following credentials are provided for the classroom demonstration only.

**Admin Login URL:** `http://localhost/perknest-rewards/admin/login.php`

**Demo Password:** `PerkNest@2026`

**Setup:** Start WAMP (Apache and MySQL), import the database, and open the project locally before accessing the admin panel.

**Note:** This is a local classroom demo credential. It is not intended for public production use.

## Deployment

No public deployed link is provided because this project has not been deployed. Use HTTPS, configure real secrets as environment variables, secure the admin account, and review privacy/data-retention requirements before collecting real customer data.

## Limitations and production hardening

- Mobile number is not OTP-verified; account ownership is protected by the password chosen at registration.
- A one-time code is proof that the holder has a valid code from a box, but copied/unsealed codes can still be stolen. Print inside packaging under a scratch-off label or tamper-evident seal.
- IP-based rate limiting is a basic classroom control. Production should add per-account/device limits, CAPTCHA or risk scoring, alerts, and audit logs.
- Admin password hash is configured through environment variables. Production should use managed admin accounts, MFA, CSRF protection for every admin action, and role-based access.
- Code plaintext is displayed once after generation. Secure the CSV and delete it after packaging.
