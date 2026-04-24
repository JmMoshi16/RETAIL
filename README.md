# SMRO — Secure Multi-Tenant Resource Orchestrator
### Retail & Apparel Hub | CodeIgniter 4 Final Project

A "Resource-as-a-Service" platform for multi-variant clothing inventory, sales, and returns management. Built with CodeIgniter 4.6.1, PHP 8.4, and Bootstrap 5.

---

## Features

| Module | Implementation |
|---|---|
| Auth & RBAC | 3 roles: SuperAdmin, Manager, Staff |
| Products | Multi-variant inventory (size, color, stock, price) |
| Sales | Record sales with automatic stock deduction |
| Returns | Process returns with automatic stock restoration |
| API | RESTful product feed with Bearer Token auth |
| Security | CSRF, XSS filtering, SecureHeaders, password hashing |
| Pagination | CI4 built-in pager on products, sales, staff catalog |
| Image Upload | Product image upload with manipulation |
| Unit Tests | 10 PHPUnit test cases covering domain models & logic |

---

## Setup

```bash
git clone <repo>
composer install
cp env .env          # set baseURL and database credentials
php spark db:create
php spark migrate
php spark db:seed Users
php spark key:generate
mkdir -p public/uploads/products public/uploads/profiles
php spark serve
```

---

## Roles

| Role | Access |
|---|---|
| **SuperAdmin** | Full access: products, sales, returns, roles, users |
| **Manager** | Products, sales, returns (no role/user management) |
| **Staff** | Read-only product catalog + own profile |

Registration requires a verification code/ID per role (see `app/Config/RegistrationCodes.php`).

---

## API Endpoints

All API routes are prefixed `/api/v1/` and require `Authorization: Bearer <token>`.

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/v1/auth/token` | Get Bearer token |
| GET | `/api/v1/products` | Paginated product feed with variants |
| GET | `/api/v1/products/{id}` | Single product with variants |
| POST | `/api/v1/products` | Create product |
| PUT | `/api/v1/products/{id}` | Update product |
| DELETE | `/api/v1/products/{id}` | Delete product |

---

## Running Tests

```bash
php vendor/bin/phpunit tests/unit/SmroTest.php
php vendor/bin/phpunit tests/unit/HealthTest.php
```

---

## Server Requirements

- PHP 8.4 with extensions: `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `mysqlnd`, `openssl`
- MySQL 5.7+ / MariaDB 10.3+
