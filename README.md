# Student Management System (PHP + MySQL + Bootstrap 5 + jQuery DataTables)

## Files
- `index.php`   – the page: DataTable, Add/Edit modal, Delete confirm (Bootstrap, jQuery, DataTables from CDN)
- `api.php`     – JSON API: list, get, create, update, delete
- `config.php`  – MySQL connection settings
- `database.sql` – creates `student_db` and the `students` table with 5 sample rows

## 10 fields
Roll No, First Name, Last Name, Email, Phone, Gender, Date of Birth, Course, Semester, City

## How to run (XAMPP / WAMP)
1. Copy the `student-crud` folder into `C:\xampp\htdocs\`
2. Start **Apache** and **MySQL** in the XAMPP Control Panel
3. Open http://localhost/phpmyadmin → **Import** → choose `database.sql` → Go
4. If your MySQL user/password differ from `root` / empty, edit `config.php`
5. Open http://localhost/student-crud/

## Usage
- **Add Student** button → modal → Save (row is inserted into MySQL)
- Yellow pencil button → edit the row
- Red trash button → confirm → delete the row
- Search, sort and paging are handled by DataTables
