# Online Store — PHP & AJAX Final Exam (Topic A)

**Student:** Meas Vathanakvisal
**Course:** Developing Server-Side Applications Using PHP and AJAX  
**Selected topic:** Topic A — Online Store (E-commerce)

## 1. Project overview

A Laravel-based online store where visitors can browse products, search and filter by category, add products to a session-based shopping cart, and place orders. Customers can view their order history. Administrators can manage products and categories and review/update orders.

## 2. Features

### Topic A features

- Product catalog with product names, descriptions, prices, stock quantities, categories, and product images.
- Product search and category filtering.
- Session-based cart with add, update quantity, and remove actions.
- Checkout creates an order and order items and reduces product stock.
- Customer registration, login, and personal order history.
- Admin area for product/category management and order viewing/status updates.
- AJAX add-to-cart endpoint returns JSON so the cart count can update without a full page reload.

### Common exam requirements

- Registration/login with hashed passwords.
- Admin and customer roles, enforced by server-side middleware.
- CRUD with server-side validation.
- One-to-many relationships (category → products, user → orders).
- Many-to-many relationship (orders ↔ products through `order_items`, including quantity and unit price).
- Product image upload with validation and generated stored filenames.
- Search/filter and AJAX using `fetch()` with a JSON response.
- Eloquent database access, Blade output escaping, and CSRF-protected state-changing forms.
- Database migrations, factories, and seed data.

## 3. Technology stack

- PHP **8.3 or newer**
- Laravel **13.17** (see `composer.json` and `composer.lock`)
- SQLite (default database configuration; MySQL can be configured if desired)
- Composer
- Bootstrap 5 for the application interface
- PHPUnit / Laravel feature testing

> The project archive also contains the Laravel starter Vite/Tailwind configuration. The store pages use the Bootstrap-based application layout. Do not run a frontend build unless you are intentionally using the Vite assets.

## 4. Prerequisites

Install:

- PHP 8.3+ with the Laravel-required extensions, including `pdo_sqlite` (or the PDO driver for your chosen database), `mbstring`, `dom`, `xml`, `xmlwriter`, `fileinfo`, `openssl`, `tokenizer`, `ctype`, and `json`.
- Composer 2.
- A web browser.

Check your PHP version and extensions:

```bash
php -v
php -m
composer --version
```

## 5. Installation and setup

### 5.1 Clone the repository

```bash
git clone <YOUR_REPOSITORY_URL>
cd online-store-app
```

### 5.2 Install PHP dependencies

```bash
composer install
```

### 5.3 Create the environment file

```bash
cp .env.example .env
php artisan key:generate
```

On Windows Command Prompt, use:

```bat
copy .env.example .env
php artisan key:generate
```

### 5.4 Configure SQLite

In `.env`, make sure the database connection is SQLite:

```dotenv
DB_CONNECTION=sqlite
```

Create the SQLite file if it does not exist:

```bash
# macOS / Linux / Git Bash
 touch database/database.sqlite
```

```bat
:: Windows Command Prompt
if not exist database\database.sqlite type nul > database\database.sqlite
```

If your environment does not resolve the default database path, set `DB_DATABASE` to the absolute path of `database/database.sqlite` in `.env`.

### 5.5 Run migrations and seed demo data

```bash
php artisan migrate --seed
```

To completely rebuild the local database and reload sample data (this deletes existing local database records):

```bash
php artisan migrate:fresh --seed
```

### 5.6 Create the public storage link

```bash
php artisan storage:link
```

### 5.7 Start the application

```bash
php artisan serve
```

Open <http://127.0.0.1:8000> in your browser.

## 6. Demo accounts

The database seeder creates these accounts. Both seeded accounts use the password `password`.

| Role          | Email             | Password   |
| ------------- | ----------------- | ---------- |
| Administrator | `admin@store.com` | `password` |
| Customer      | `user@store.com`  | `password` |

Change or remove demo credentials before deploying the application publicly. These are development/demo accounts only.

## 7. Run automated tests

The project uses PHPUnit through Laravel's test runner. Tests use an in-memory SQLite database configured in `phpunit.xml`; they do not need the development database to be seeded.

Run the full suite:

```bash
php artisan test
```

Alternative:

```bash
vendor/bin/phpunit
```

Run only feature tests:

```bash
php artisan test --testsuite=Feature
```

Run one test class:

```bash
php artisan test --filter=CartCheckoutTest
```

Run one named test:

```bash
php artisan test --filter=test_checkout_creates_the_order_and_decrements_stock
```

A successful run should finish with **0 failures** and show the total tests/assertions. See [TESTPLAN.md](TESTPLAN.md) for the manual verification plan.

If PHPUnit reports missing PHP extensions, enable/install them for the same PHP executable used by your terminal.

**Windows / XAMPP / Laragon:**

1. Run `php --ini` and note the path shown as **Loaded Configuration File**.
2. Open that `php.ini` file in a text editor.
3. Make sure the following extensions are enabled (remove the leading `;` if present; extension names can differ slightly by PHP distribution):

    ```ini
    extension=mbstring
    extension=dom
    extension=xml
    extension=xmlwriter
    extension=sqlite3
    extension=pdo_sqlite
    extension=fileinfo
    ```

4. Save `php.ini`, close and reopen Command Prompt/PowerShell, then run:

    ```bash
    php -m
    ```

5. Confirm `dom`, `mbstring`, `xmlwriter`, `pdo_sqlite`, and `sqlite3` appear, then retry `php artisan test`.

If you use a different PHP installation for Composer and the terminal, make sure both point to the same PHP version. `composer check-platform-reqs` can help identify missing requirements.

## 8. Useful Artisan commands

```bash
php artisan route:list
php artisan migrate:status
php artisan db:seed
php artisan optimize:clear
php artisan test
```

## 9. Main project structure

```text
app/
  Http/Controllers/       Store, cart, checkout, auth, order, admin controllers
  Http/Middleware/        Admin authorization middleware
  Http/Requests/          Server-side form validation
  Models/                 User, Category, Product, ProductImage, Order
  Policies/                Order access policy
  Services/                 Product and order business logic
  Support/                  Cart and slug helpers
database/
  factories/                Model factories for tests
  migrations/               Database schema
  seeders/                  Demo users, categories, and products
resources/views/             Blade templates
routes/web.php               Web routes
tests/Feature/               Application feature tests
tests/Unit/                  Unit tests
TESTPLAN.md                  Manual test scenarios and security checklist
```

## 10. Security and submission notes

- Never commit `.env`, passwords, application keys, or other secrets. Commit `.env.example` only.
- Keep `vendor/` and `node_modules/` out of Git; install dependencies with Composer on the target machine.
- Use server-side validation and authorization; hiding an admin link is not authorization.
- Before submission, run the automated suite and complete the manual checklist in `TESTPLAN.md`.
- Add your real name and repository URL above. Do not claim a manual test passed until you have performed it yourself.

## 11. License

This project is prepared for an academic PHP/AJAX final exam. Add the license required by your instructor if applicable.
