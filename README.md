# ICTWEB513 Capstone — The Meat and Wine Co

MVC rebuild of the restaurant capstone. No frameworks, no Composer, PHP 8 + SQLite only.

## Structure

```
513wk11/
├── index.php               single entry point, ?page= router
├── db.php                  PDO connection + helpers (e, money, url, redirect)
├── config.php              site settings, support address, SMTP loader
├── schema.sql              all CREATE TABLE + INSERT statements
├── init_db.php             one-off setup script (delete after use)
├── models/                 data + SQL only
│   ├── MenuModel.php       categories, menu, array menu, stock, reviews, top sellers
│   ├── CartModel.php       session cart with server-side stock checks
│   ├── OrderModel.php      order create, lifecycle, cancel, revenue queries
│   ├── UserModel.php       customer accounts (password_hash / password_verify)
│   ├── StaffModel.php      staff accounts (password_verify)
│   └── SupportModel.php    support_tickets
├── views/                  HTML + foreach only, no SQL
│   ├── partials/           header, footer, staff navigation
│   └── *.php               one file per page
├── controllers/            call the model, pass data to the view, no SQL, no HTML
├── api/menu.php            live JSON endpoint
├── send_email/             support webform (index.php) + handler (send.php)
├── uploads/                dish photography
├── style.css
└── _legacy/                the old page-per-file build (not part of the submission)
```

## Setup (local XAMPP)

1. Copy the folder to `C:\xampp\htdocs\513wk11`.
2. Run `http://localhost/513wk11/init_db.php` once. It builds `C:\xampp\menu.db` (two levels above the app folder)
   (one level above the web root) and seeds 5 categories, 15 dishes, 9 orders, reviews.
3. Delete `init_db.php`.
4. Open `http://localhost/513wk11/index.php`.

Demo login credentials are issued privately to the assessor and are not written into
this README or shown on any public page.

## Pages

| Page | URL |
|------|-----|
| Home | `index.php?page=home` |
| About + map | `index.php?page=about` |
| Menu (PHP array, public) | `index.php?page=menu-array` |
| Menu (SQLite, customer login) | `index.php?page=menu` |
| Dish detail + reviews | `index.php?page=item&id=1` |
| Cart | `index.php?page=cart` |
| Checkout | `index.php?page=checkout` |
| Payment (simulated) | `index.php?page=payment&id=1` |
| Thank you | `index.php?page=thankyou&id=1` |
| Order status | `index.php?page=status&id=1` |
| Order lookup + reorder | `index.php?page=lookup` |
| Support form | `send_email/index.php` |
| Staff login | `index.php?page=staff-login` |
| Inventory | `index.php?page=inventory` |
| Kitchen queue | `index.php?page=kitchen` |
| Orders | `index.php?page=orders` |
| Order detail | `index.php?page=order-detail&id=1` |
| Revenue dashboard | `index.php?page=dashboard` |
| JSON API | `api/menu.php` |

## Deploying to the teacher host

1. Upload the folder to `public_html/513/week13/code` (or your course folder).
2. Put `menu.db` **outside** `public_html`, for example `~/menu.db`, and make sure the
   web server user can write to it. `db.php` looks for `dirname(dirname(app))/menu.db` first,
   then two levels up, then a local file.
   If your layout differs, set the environment variable `MENU_DB=/home/sXXXXX/menu.db`.
3. Run `…/init_db.php` once from the browser, then delete it.
4. Do **not** upload `_legacy/`, `init_db.php`, `smtp_config.sample.php` or any local `menu.db` in the final ZIP.

## Email (support form)

`send_email/send.php` always saves the ticket to `support_tickets` first. It only tries
SMTP when both of these exist:

* `send_email/PHPMailer/src/PHPMailer.php` (already included, PHPMailer 6.9.3), and
* a credentials file **outside the web root**, e.g. `~/smtp_config.php`:

```php
<?php
return [
    'host'     => 'smtp.qq.com',
    'port'     => 465,
    'secure'   => 'ssl',
    'username' => 'your@qq.com',
    'password' => 'authorisation-code',
];
```

Never commit that file and never paste the authorisation code into the worksheet,
screenshots or the ZIP. If SMTP is blocked by the host, the page reports
`not-configured` / `failed` while the ticket is still stored.

## Security

* every query uses a prepared statement
* all output escaped with `e()` / `htmlspecialchars`
* passwords hashed with `password_hash`, checked with `password_verify`
* every POST form carries a session-bound CSRF token; the controller verifies it with `hash_equals`
* session cookies are set with `HttpOnly`, `SameSite=Lax` and `Secure` over HTTPS
* a customer can only open payment, thank-you or status pages for an order granted to the session
* staff pages call `StaffController::guard()` and redirect to `?page=staff-login&denied=1`
* stock is re-checked server-side in the cart and again inside the order transaction
* card numbers are never stored, only the last four digits
