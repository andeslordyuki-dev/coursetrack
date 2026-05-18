# CourseTrack — PHP + MySQL (XAMPP)
### Final Exam: Tracking Activity Logs from One-to-Many System

---

## One-to-Many Relationship Chosen

**Course (Parent) → Classes (Child)**

One course (e.g., "Understanding The Self") can have many class sections
(e.g., UCOS1-1, UCOS1-2). This mirrors real academic scheduling where
one subject has multiple sections with different instructors and schedules.

---

## How to Run (XAMPP)

1. Make sure **XAMPP** is installed
2. Copy the `coursetrack_php` folder into:
   ```
   C:\xampp\htdocs\coursetrack_php\
   ```
3. Open **XAMPP Control Panel** → Start **Apache** and **MySQL**
4. Go to `http://localhost/phpmyadmin`
5. Click **Import** → choose `coursetrack.sql` → click **Go**
6. Open browser and go to:
   ```
   http://localhost/coursetrack_php/
   ```

---

## Database Schema (SQL)

```sql
CREATE DATABASE IF NOT EXISTS coursetrack;
USE coursetrack;

CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(150) NOT NULL,
    description TEXT,
    units       INT NOT NULL DEFAULT 3,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE classes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    course_id   INT NOT NULL,
    class_code  VARCHAR(30) NOT NULL UNIQUE,
    instructor  VARCHAR(100) NOT NULL,
    schedule    VARCHAR(100) NOT NULL,
    room        VARCHAR(50) NOT NULL,
    max_slots   INT NOT NULL DEFAULT 40,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE activity_logs (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50) NOT NULL,
    action       VARCHAR(20) NOT NULL,
    entity_type  VARCHAR(30) NOT NULL,
    entity_id    INT DEFAULT NULL,
    details      TEXT NOT NULL,
    performed_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

---

## File Structure

```
coursetrack_php/
├── coursetrack.sql         ← Import this in phpMyAdmin
├── index.php               ← Dashboard (homepage)
├── login.php               ← User login
├── register.php            ← User registration
├── logout.php              ← Logout handler
├── courses.php             ← List + search courses (parent)
├── course_add.php          ← Add course
├── course_edit.php         ← Edit course
├── course_delete.php       ← Delete course
├── classes.php             ← List + search classes (child)
├── class_add.php           ← Add class
├── class_edit.php          ← Edit class
├── class_delete.php        ← Delete class
├── logs.php                ← Activity logs (read-only)
└── includes/
    ├── db.php              ← DB connection + session helpers
    └── layout.php          ← Shared sidebar + header layout
```

---

## Features Covered

| Requirement | Done |
|---|---|
| User Registration (no duplicate usernames) | ✅ |
| User Login / Logout | ✅ |
| Dashboard with stats | ✅ |
| Search Courses | ✅ |
| Search Classes | ✅ |
| Course CRUD (Insert, Update, Delete) | ✅ |
| Class CRUD (Insert, Update, Delete) | ✅ |
| Activity Logs with username tracking | ✅ |
| Activity Logs are read-only (no edit/delete) | ✅ |
