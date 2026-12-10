# Activity 2 – Typed-URL Test Plan

Record the ACTUAL result from localhost. Do not mark a test passed until performed.

| # | Logged in as | URL typed | Expected result | Actual result |
|---|---|---|---|---|
| 1 | admin | admin/manage_users.php | Page opens | |
| 2 | admin | instructor/encode_grades.php | Page opens | |
| 3 | admin | student/my_grades.php | 403 page | |
| 4 | instructor | admin/manage_users.php | 403 page | |
| 5 | instructor | instructor/encode_grades.php | Page opens | |
| 6 | instructor | student/my_grades.php | 403 page | |
| 7 | student | admin/manage_users.php | 403 page | |
| 8 | student | instructor/encode_grades.php | 403 page | |
| 9 | student | student/my_grades.php | Own grades only | |
| 10 | student1 | student/my_grades.php?student_id=(student2 id) | Still student1's grades | |
| 11 | logged out | admin/manage_users.php | Login page | |

Recording (1–2 minutes): show all three roles, allowed/denied pages, test 10 and test 11.
