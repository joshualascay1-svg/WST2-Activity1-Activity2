USE wst2_auth;
CREATE TABLE IF NOT EXISTS grades (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id INT UNSIGNED NOT NULL,
 subject VARCHAR(100) NOT NULL,
 grade DECIMAL(5,2) NOT NULL,
 encoded_by INT UNSIGNED NOT NULL,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_student_subject (student_id, subject),
 FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (encoded_by) REFERENCES users(id)
) ENGINE=InnoDB;
-- Create four accounts using register.php. Change one to admin and one to instructor in phpMyAdmin.
-- UPDATE users SET role='admin' WHERE username='admin1';
-- UPDATE users SET role='instructor' WHERE username='instructor1';