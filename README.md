# Student Management System on Vercel

PHP runs on Vercel through the community runtime `vercel-php` (see `vercel.json`).
The database is an online MySQL service, because Vercel has no MySQL of its own.

## 1. Create an online MySQL database
Use a MySQL service (not PostgreSQL): Aiven for MySQL (free plan), TiDB Cloud Serverless, or Railway.
Open its SQL console / query editor and run `database.sql`.
If the service already created a database for you, delete the first two lines
(`CREATE DATABASE ...` and `USE student_db;`) before running it.

## 2. Push to GitHub
    git init
    git add .
    git commit -m "Student CRUD on Vercel"
    git branch -M main
    git remote add origin https://github.com/YOUR-USERNAME/student-crud.git
    git push -u origin main

## 3. Import into Vercel
vercel.com -> Add New -> Project -> import the repo -> Framework Preset: Other -> Deploy.

## 4. Add Environment Variables
Project -> Settings -> Environment Variables:

| Name    | Value (from your MySQL provider) |
|---------|----------------------------------|
| DB_HOST | e.g. mysql-xxxx.aivencloud.com   |
| DB_PORT | e.g. 12345                       |
| DB_NAME | e.g. defaultdb                   |
| DB_USER | e.g. avnadmin                    |
| DB_PASS | your database password           |
| DB_SSL  | true                             |

Then Deployments -> ... -> Redeploy so the variables are picked up.

## Or deploy with the Vercel CLI
    npm i -g vercel
    vercel login
    vercel            # preview deploy
    vercel env add DB_HOST    (repeat for each variable)
    vercel --prod     # production deploy

## Running locally (XAMPP) still works
Copy the folder to htdocs and open http://localhost/student-crud/api/index.php
(config.php falls back to root / no password / student_db).
