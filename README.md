# Event Management System

A PHP + MySQL web application for planning and managing events, built as a learning project. It includes an event-planning storefront, contact and registration forms, and database setup scripts.

## Features

- Static site pages for the welcome screen, event home, about and contact.
- User registration form with server-side validation and password hashing (`register.php`).
- Contact form that stores messages in MySQL (`contact_process.php`).
- Event planning form that saves event type, date, guest count and selected services (`plan_process.php`).
- Database setup helpers:
  - `schema.sql` — complete schema for the `event_management` database.
  - `setup.php` — creates the database and `events` table if they do not exist.
  - `db_test.php` — quick connection check.
- Shared styling in `style.css` and `event.css`.

## Tech stack

- PHP 8+ with MySQLi
- MySQL / MariaDB
- HTML, CSS and vanilla JavaScript

## Project structure

The application files live in the `web event/` folder:

| File | Purpose |
| --- | --- |
| `index.html` | Welcome / landing page |
| `home.html` | Events overview page |
| `about.html` | About page |
| `contact.html`, `contact_process.php` | Contact form and handler |
| `plan.html`, `plan_process.php` | Event planning form and handler |
| `register.html`, `register.php` | User registration |
| `login.html` | Login form markup |
| `welcome.php` | Session-protected welcome page |
| `setup.php` | Creates the database and `events` table |
| `db_test.php` | Database connection test |
| `style.css`, `event.css` | Page styles |

## Getting started

1. Install a PHP/MySQL stack such as XAMPP, WAMP or Laragon and start Apache and MySQL.
2. Create the database and tables by importing `schema.sql` in phpMyAdmin, or run:

   ```bash
   mysql -u root -p < schema.sql
   ```

3. Check the database credentials in `web event/register.php`, `web event/contact_process.php`, `web event/plan_process.php` and `web event/db_test.php`. The defaults expect MySQL on `localhost` with user `root`, an empty password and database `event_management`. Update them if your local setup differs.
4. Copy the `web event/` folder into your web server root (for example `htdocs/event-management`) or serve it directly:

   ```bash
   cd "web event"
   php -S localhost:8000
   ```

5. Open `http://localhost:8000/` in your browser.

## Notes and limitations

- This is a coursework-style demo and is not hardened for production (no CSRF protection, rate limiting or full authentication flow).
- Some links in the page navigation refer to endpoints that are not included in this snapshot (`login.php`, `logout.php`, `events.php`).
- The sample image on the About page is an external URL and may change.

## Author

Abdul Moiz — [github.com/moiz055](https://github.com/moiz055)
