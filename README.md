Library Management System (PHP + Supabase)

This project is a simple library management system with admin and student dashboards built using HTML, CSS, JavaScript and PHP, using Supabase (Postgres) as the database backend via the REST API.

Features:
- Role-based login (admin / student)
- Admin dashboard: manage books, members, transactions
- Student dashboard: browse books and request a book

Prerequisites
- PHP (7.4+), enabled cURL extension
- A Supabase project (https://supabase.com/)
- A web server that serves the `library_management` folder (e.g., XAMPP placed in `htdocs`).

Quick Setup
1. Create a Supabase project and save the `Project URL` and `anon`/`service_role` keys.
2. Run the SQL schema in `sql/schema.sql` in the Supabase SQL editor to create tables.
3. Copy `config.sample.php` to `config.php` and update `SUPABASE_URL` and `SUPABASE_KEY` (use the service_role key for server-side operations or a key with needed privileges).
4. (Optional) Run `scripts/create_seed.php` from the browser or CLI to create sample users and books. This script uses `config.php`.
5. Open `http://localhost/library_management/` in your browser.

Default sample users (from seed script):
- admin@example.com / password: `Admin@123` (role: admin)
- student@example.com / password: `Student@123` (role: student)

Security notes
- Keep your Supabase service role key secret. In production, protect server files and never expose service keys to client-side code.
- This example is for demo/learning. Add proper validation, CSRF protection, and rate limiting for production.

Files created
- `config.sample.php` - sample config (copy to `config.php`)
- `supabase.php` - helper functions for Supabase REST API
- `index.php`, `login.php`, `logout.php` - authentication
- `admin/` and `student/` dashboards and pages
- `assets/` - CSS and JS
- `sql/schema.sql` - DB schema for Supabase
- `scripts/create_seed.php` - seed helper

If you want help connecting this to your Supabase project or running the seed script, tell me and I'll guide you step-by-step.

AY88$wzSN2M!/Ng
