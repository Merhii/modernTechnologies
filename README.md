# Computer Listing MVP

A simple computer listing web application built with plain PHP, PDO, MySQL, and Bootstrap. It includes a customer-facing catalog and an open admin CMS for CRUD and basic analytics.

## Project Structure

```text
modernTechnologies/
├── admin/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
├── config/
│   └── database.php
├── includes/
│   ├── footer.php
│   ├── form.php
│   ├── functions.php
│   └── header.php
├── sql/
│   ├── analytics.sql
│   └── schema.sql
├── index.php
├── product.php
└── README.md
```

## Database Schema

Import `sql/schema.sql` into MySQL. It creates the `computer_listing` database, the `computers` table, and a few sample rows.

## Analytics Queries

The analytics used by the admin dashboard are also documented in `sql/analytics.sql`.

## Local Setup (XAMPP)

1. Copy the project into your XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP control panel.
3. Create the database by importing `sql/schema.sql` in phpMyAdmin or run:

   ```bash
   mysql -u root < sql/schema.sql
   ```

4. Update database credentials in `config/database.php` if your local MySQL password is not blank.
5. Visit:
   - Public catalog: `http://localhost/modernTechnologies/index.php`
   - Product detail: `http://localhost/modernTechnologies/product.php?id=1`
   - Admin dashboard: `http://localhost/modernTechnologies/admin/index.php`

## Notes

- The app uses PDO with prepared statements for CRUD operations.
- Admin authentication is intentionally omitted for this MVP.
- Styling is provided via Bootstrap CDN with a few small custom CSS rules.
