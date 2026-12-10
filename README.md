# WST2 – Authentication, Authorization & Access Control

Combined PHP/MySQL source for Activities 1–3, based on the supplied NEMSU Cantilan student handout.

## Structure
- `wst2_auth/` – combined application source
- Activity 1 – registration, secure login, password hashing, session management and 15-minute lockout after five failures
- Activity 2 – admin/instructor/student role checks, protected pages, 403 page and student-own-grades restriction
- Activity 3 – forum post deletion protected by login, POST, CSRF token, ownership condition and audit logging

## Local setup
1. Start Apache and MySQL in XAMPP.
2. Copy `wst2_auth` into `C:\xampp\htdocs\` and keep the folder name unchanged.
3. Create database `wst2_auth` with collation `utf8mb4_unicode_ci`.
4. Run, in order: `database/01_users_table.sql`, `database/02_grades_table.sql`, `database/03_posts_table.sql`.
5. Check `config/db.php` if your local MySQL credentials differ.
6. Register four test accounts; change one to admin and one to instructor in phpMyAdmin. Keep two as students.
7. Enter sample grades and test the role access matrix.

## Role access matrix
| Page | Admin | Instructor | Student |
|---|---|---|---|
| admin/manage_users.php | Allow | Deny | Deny |
| instructor/encode_grades.php | Allow | Allow | Deny |
| student/my_grades.php | Deny | Deny | Allow |

## Security controls
Prepared statements, password_hash/password_verify, generic login errors, session ID regeneration, hardened session cookies, logout destruction, failed-login lockout, server-side role enforcement, session-derived student ID, POST-only deletion, CSRF verification, owner-only deletion and audit logging.

## Submission evidence still to collect
- Activity 1: actual users SQL export and three genuine screenshots (password hashes, successful login, failed login).
- Activity 2: filled typed-URL test plan and 1–2 minute recording showing all roles plus tests 10 and 11.
- Activity 3: one-page PDF write-up, then confirm it matches the final tested code.

**Important:** Source code is prepared from the provided starter kit. It has not been run against your local XAMPP database in this workspace. Test all features locally and record actual results before submitting. Do not claim untested results.
