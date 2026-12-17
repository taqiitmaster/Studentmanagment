# Student Management System (with login)

Opening the site shows a login page first. After a correct username and password
the students page opens. The Logout button is at the top right.

Default login:  username `admin`  password `admin123`

## Change the username / password on Vercel
Settings -> Environment Variables -> add:
- ADMIN_USERNAME = your username
- ADMIN_PASSWORD = your password
Then Deployments -> ... -> Redeploy.

## Files
- api/login.php  - login page (Bootstrap CSS only, with the university logo)
- api/logout.php - logs out
- api/auth.php   - checks the username/password and the login cookie
- api/logo.php   - the university logo
- api/index.php  - the students page (now requires login)
- api/api.php    - the data API (now requires login)
