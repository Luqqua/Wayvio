# Wayvio source code

This is the source code of the web application behind [wayvio.de](https://wayvio.de), published under the
[GNU Affero General Public License v3.0 or later](LICENSE).

Wayvio is a modified version of [LinkStack](https://github.com/LinkStackOrg/LinkStack). It has been changed extensively
since 2025. This release is dated 2026-12-30.

## What is not included

This repository contains the application itself. These parts are not in it:

- separate programs that the application talks to over internal interfaces
- texts and images that are not program code: logos, screenshots, blog articles and legal texts. The images and articles
  are replaced by empty placeholders with the same file names, so the application runs without them
- the operator's contact details, which are replaced by placeholders in `config/legal.php` and `.env.example`
- compiled files in `public/js` and `public/css`, which `npm run production` creates

The license covers the source code. It grants no rights to the name "Wayvio" or its logos.

## Installation

You need PHP 8.3, Composer, Node.js with npm, and MySQL.

```bash
cp .env.example .env    # then enter your database
composer install
npm install
npm run production
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

The application reads its legal texts from the folder `../legal_docs`. The file names are in `config/legal.php`.
