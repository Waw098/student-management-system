# Student Management System

## Project Description

The Student Management System is a web-based application developed to manage student records efficiently. It allows users to register new students, view student information, update existing records, delete records, and search for students.

This project was developed as a practical learning project to improve my skills in PHP, MySQL, database management, and web development.

## Features

- **Register Students:** Add new student records with personal and academic information.
- **View Students:** Display all registered students in a table.
- **Update Students:** Edit existing student information.
- **Delete Students:** Remove student records with a confirmation message.
- **Search Students:** Search by student ID, first name, last name, and course.
- **Form Validation:** Validate required fields and email addresses.
- **Security:** Use PDO prepared statements, CSRF tokens, session cookie settings, and output escaping to improve application security.

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- PDO
- XAMPP
- Visual Studio Code

## Installation and Setup

1. Install XAMPP on your computer.
2. Clone or download this repository.
3. Move the project folder into the XAMPP `htdocs` directory.
4. Start Apache and MySQL from the XAMPP Control Panel.
5. Open phpMyAdmin and create a database named `studentmanagementdb`.
6. Create the `students` table with the required columns.
7. Configure your database connection in `database.php`.
8. Open the following URL in your browser:
9. Copy `database.example.php` and rename the copy to `database.php`.
10. Update the database credentials in `database.php` according to your local MySQL configuration.
11. Open the following URL in your browser:

`http://localhost/student-management-system/`


## Database Structure
### Create the Students Table

Run the following SQL in phpMyAdmin:

```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NULL,
    gender VARCHAR(20) NULL,
    date_of_birth DATE NULL,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

The application uses a MySQL database named `studentmanagementdb`.

The `students` table contains the following fields:

- `id`
- `student_id`
- `first_name`
- `last_name`
- `email`
- `phone`
- `gender`
- `date_of_birth`
- `course`
- `created_at`
## Screenshots

### Student List
![Student List](screenshots/student-list.png)

### Register Student
![Register Student](screenshots/register-student.png)

### Edit Student
![Edit Student](screenshots/edit.png)



## Future Improvements

- Add user authentication and authorization.
- Improve the user interface and user experience.
- Add pagination for student records.
- Improve validation and error handling.
- Deploy the application online.

## Author

Developed as a personal web development learning project.
