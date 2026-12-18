# Motogarahe

The source code of **Motogarahe.com**, a Philippine motorcycle marketplace: browse and compare motorcycles from many brands, find dealers, read guides and blogs, and send inquiries. Dealers, brands, agencies and admins each have their own portal.

Built with **PHP**, **CodeIgniter 3**, and **MySQL**. In 2026 the whole project was upgraded from CodeIgniter 2.2.6 and PHP 5 to **CodeIgniter 3.1.11 and PHP 8** (see [UPGRADE_CHANGELOG.md](UPGRADE_CHANGELOG.md)).

## Features

- **Motorcycle catalog:** listings by brand (including TVS and Royal Enfield) and e-bikes, detailed specs, prices, and side-by-side comparison.
- **Dealers:** dealer directory with Google Maps, dealer inquiries, and repossessed-unit (repo) listings.
- **Portals:** separate areas for admins, dealers, brands, agencies, and customers, each with its own login.
- **Content:** blogs, buying guides, promos, an online moto festival page, and the MG Club membership program.
- **Payments and reports:** PayPal Express Checkout for pricing plans, invoices, and Excel exports of sales and inquiries.
- **Email:** inquiry and notification emails through PHPMailer.

## Tech stack

| Part | Tech |
| --- | --- |
| Backend | PHP 8, CodeIgniter 3.1.11 (MVC) |
| Database | MySQL |
| Frontend | jQuery, Bootstrap, AdminLTE (admin and member portals) |
| Integrations | PayPal Express Checkout, Google Maps, AWS SDK, PHPMailer, PhpSpreadsheet |
| Deployment | GitHub Actions with FTP deploy (workflow not included here) |

## Project structure

```
application/controllers   Public site, plus admin/, dealer/, brand/, agency/, customer/ portals
application/models        Database access
application/views         Page templates for each portal
application/libraries     PayPal, Google Maps and other helpers
resources/                CSS, JavaScript, images and fonts
db/                       SQL scripts for schema changes and indexes
system/                   CodeIgniter 3.1.11 core
```

## Running it locally

Requirements: PHP 8, Composer, MySQL, and Apache (for example WAMP or XAMPP).

```bash
composer install
cp .env.example .env
```

Fill in `.env` with your base URL and a new encryption key. Then create `application/config/database.php` with your database settings (start from CodeIgniter 3's default template). It is git-ignored so credentials never get committed. API keys (PayPal, Google Maps) are optional and go in `.env`.

## Not included in this repository

- **User uploads** (motorcycle, product and blog photos, receipts) and other private data.
- **Paid theme files** from ThemeForest templates and a third-party Excel library whose license does not allow redistribution, so some pages will look unstyled.
- **Composer dependencies** (`vendor/`); run `composer install`.

## Author

Paul Ezekhiele F. Fradejas, [github.com/paulzkie](https://github.com/paulzkie)
