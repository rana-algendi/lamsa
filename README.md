# Lamsa

A multi-vendor gift marketplace built with Laravel. Independent sellers list gifts and handmade products, customers shop from many sellers and check out once, and an admin manages the platform.

> **Status: in development.** The database layer and the authentication API are complete. Vendor registration is the next milestone. See the [Roadmap](#roadmap).

---

## Roles

| Role | What they can do |
|------|------------------|
| **Customer** | Browse and filter products, manage a cart, check out, pay, track orders, review purchased products |
| **Vendor** | Register a store (admin approval required), manage products and stock, fulfil their part of an order, view earnings |
| **Admin** | Approve and suspend vendors, manage categories and tags, oversee orders and payments, set commissions and platform settings |

Each account has exactly one role.

## Key design decisions

- **Multi-vendor orders.** One order can contain items from several vendors. A `vendor_orders` table tracks shipping status per vendor, and the overall order status is derived from them.
- **Price snapshot.** `order_items` stores the price and commission at purchase time, so later price changes never affect past orders.
- **Stock safety.** Stock is re-checked at checkout, and products are reserved for a limited time while payment is pending.
- **Soft deletes for products.** Products with order history are hidden, never removed.
- **Payments.** Gateway responses are stored as JSON. No card data is stored on the platform.
- **Roles and permissions** use [spatie/laravel-permission](https://github.com/spatie/laravel-permission).

## Tech stack

- PHP and Laravel
- MySQL
- Laravel Sanctum (API token authentication)
- Spatie Laravel Permission
- Pest (testing)

## Database

17 application tables:

`users`, `vendors`, `categories`, `tags`, `product_tag`, `products`, `product_images`, `carts`, `cart_items`, `addresses`, `orders`, `vendor_orders`, `order_items`, `payments`, `reviews`, `payouts`, `settings`

Plus the role and permission tables from Spatie and Laravel's default tables (sessions, jobs, cache).

## Getting started

Requirements: PHP 8.2 or higher, Composer, MySQL.

```bash
git clone https://github.com/rana-algendi/lamsa.git
cd lamsa
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `lamsa`, then edit `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lamsa
DB_USERNAME=root
DB_PASSWORD=

ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=choose-a-strong-password
```

Build the schema and seed the initial data:

```bash
php artisan migrate --seed
php artisan serve
```

The seeders create:

- the three roles (`admin`, `vendor`, `customer`)
- the admin account from `ADMIN_EMAIL` and `ADMIN_PASSWORD`
- default platform settings (reservation time, delivery estimate, commission rate, currency)

## Roadmap

- [x] Requirements and user stories for customer, vendor and admin
- [x] Database design (ERD)
- [x] Migrations and Eloquent models with relationships
- [x] Seeders for roles, admin account and settings
- [x] Authentication API (register, login, logout) with Sanctum
- [ ] Vendor registration and admin approval
- [ ] Products, categories and image upload API
- [ ] Cart and checkout
- [ ] Payment gateway integration with webhooks
- [ ] Vendor order fulfilment and earnings
- [ ] Admin panel
- [ ] Automated tests with Pest
- [ ] Docker and CI

## Author

**Rana Algendi**
[GitHub](https://github.com/rana-algendi)