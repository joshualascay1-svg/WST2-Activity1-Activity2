USE wst2_auth;
DROP TABLE IF EXISTS posts;
CREATE TABLE posts (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 title VARCHAR(150) NOT NULL,
 body TEXT NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NULL,
 action VARCHAR(50) NOT NULL,
 details VARCHAR(255) NULL,
 ip_address VARCHAR(45) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
SET @s1 = (SELECT MIN(id) FROM users WHERE role='student');
SET @s2 = (SELECT MAX(id) FROM users WHERE role='student');
INSERT INTO posts (user_id,title,body) VALUES
(@s1,'XAMPP will not start Apache','Port 80 is already used. Any tips?'),
(@s1,'Study group for the quiz','Who wants to review authorization tonight?'),
(@s2,'password_hash vs md5','Why is md5 not enough for passwords?'),
(@s2,'Sharing my notes on sessions','Remember to regenerate the session ID after login.');