# Student Management System (PHP + Bootstrap 5 + jQuery DataTables)

- On Vercel it uses a **Neon (PostgreSQL)** database -> run `database-postgres.sql`
- On XAMPP it uses **MySQL** -> import `database.sql`
`api/config.php` picks the right one automatically.

## Deploy on Vercel with Neon
1. Push this folder to GitHub and import it in Vercel (Framework Preset: Other).
2. Vercel project -> Storage -> Create Database -> Neon -> Continue -> create -> Connect to this project
   (leave the environment variable prefix empty / default).
   Vercel adds PGHOST, PGUSER, PGPASSWORD, PGDATABASE, DATABASE_URL automatically.
3. Open the Neon database -> "Open in Neon" -> SQL Editor -> paste `database-postgres.sql` -> Run.
4. Deployments -> ... -> Redeploy.

## Run locally (XAMPP)
Copy to htdocs, import database.sql in phpMyAdmin, open http://localhost/student-crud/api/index.php
