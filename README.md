# Schonell Reader

Minimal implementation of the Schonell Reading Test in pure PHP and MySQL.

## Setup

1. Create a MySQL database named `schonell` and import `sql/schema.sql`.
2. Update database credentials in `includes/config.php`.
3. Place the contents of `public` in your web root.
4. Default admin login: `admin` / `admin` (you will be prompted to change the password on first login).
5. Sample words can be imported from `sql/seed_words.csv` into the `words` table.

## Features

- User registration and login with CSRF protection and rate limiting.
- Take the Schonell test with keyboard shortcuts and automatic scoring.
- View attempt history and reading-age score.

This project is a starting point and does not include all production features.
