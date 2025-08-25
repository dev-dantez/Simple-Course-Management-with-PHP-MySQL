# PHP Course Management

A simple PHP web application to manage courses - add, edit, delete, and view courses from a MySQL database.

---

## Features

- Add new courses (title, description)
- View all courses in a table
- Edit and delete existing courses (bonus)
- Modular code (separate files for config, functions, main)
- Uses PDO and prepared statements for security

---

## Setup Instructions

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/php-course-management.git
cd php-course-management
```

### 2. Create the Database

1. Log in to your MySQL server and create the database:

```sql
CREATE DATABASE lms_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lms_test;
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);
```

2. Update `config.php` with your MySQL username and password if needed.

### 3. Run the Application

- Copy the folder to your web server’s document root (e.g., `htdocs` for XAMPP or `www` for WAMP).
- Access `index.php` via your browser:  
  `http://localhost/php-course-management/index.php`

---

## Screenshots

_Add screenshots of your application's UI in the `screenshots/` directory and embed them here:_

![Add Course Screenshot](screenshots/add-course.png)
![View Courses Screenshot](screenshots/view-courses.png)

---

## Assumptions & Notes

- No authentication for simplicity.
- Uses only pure PHP (no frameworks).
- For demo, assumes local MySQL with no password for `root`. Change as needed in `config.php`.
- Bonus features: Edit and Delete course functionality.

---

## License

MIT
