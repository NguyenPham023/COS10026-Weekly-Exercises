# COS10026 Weekly Labs

This repository contains weekly exercises for COS10026. Each lab is kept in its
own folder and can be opened or run independently.

## Labs

| Folder | Topics and files |
| --- | --- |
| [lab01](./lab01/) | Introductory HTML exercise. |
| [lab02](./lab02/) | Unit outline page and related course materials. |
| [lab03](./lab03/) | Helpdesk form and student details. |
| [lab04](./lab04/) | HTML page with accompanying images and styles. |
| [lab05](./lab05/) | HTML and CSS layout exercise. |
| [lab05-optional](./lab05-optional/) | Optional responsive layout exercise. |
| [lab06](./lab06/) | Accessibility and web ethics improvements; see its README. |
| [lab07-part1](./lab07-part1/) | Introductory PHP and arrays. |
| [lab07-part2](./lab07-Part2/) | PHP booking form and form processing. |
| [lab08](./lab08/) | PHP login form, sessions, and welcome page. |
| [lab09](./lab09/) | PHP and MySQL car search. |
| [lab10](./lab10/) | Database-backed login, profile display, and email editing. |
| [lab11](./lab11/) | Optional signup/login security using password hashing and validation. |

## Running the PHP and database labs

For Labs 8–11, use a PHP environment with MySQL/MariaDB as appropriate. For
Labs 10 and 11:

1. Start your MySQL/MariaDB server.
2. Import the lab's `setup.sql` file using phpMyAdmin or the MySQL command line.
   Each script creates its own database and required table.
3. Check `settings.php` in that lab folder and update the database host, username,
   password, or database name if your local setup differs.
4. Serve the repository through a PHP-capable web server and open the relevant
   page in your browser:
   - Lab 10: `lab10/login.php`
   - Lab 11: `lab11/signup.php` or `lab11/login.php`

The Lab 10 setup script creates a sample account:

- Username: `Phuong Nguyen`
- Password: `106393049`

Lab 10 is a basic exercise and stores its sample password as plain text to match
the lab requirements. Do not use that approach for real accounts. Lab 11
demonstrates storing passwords with `password_hash()` and checking them with
`password_verify()`.
