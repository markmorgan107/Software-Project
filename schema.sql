CREATE TABLE IF NOT EXISTS users (
 id varchar(40) PRIMARY KEY, role enum('student','advisor','admin') NOT NULL,
 name varchar(120) NOT NULL, email varchar(180) UNIQUE, hash varchar(255) NOT NULL,
 major varchar(120), year varchar(40), dept varchar(120), advisor_id varchar(40),
 credits_required smallint unsigned NOT NULL DEFAULT 120, version int NOT NULL DEFAULT 1,
 FOREIGN KEY(advisor_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS courses (
 code varchar(40) PRIMARY KEY, title varchar(180) NOT NULL, credits tinyint unsigned NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS records (
 student varchar(40), code varchar(40), term varchar(60) NOT NULL,
 study_load varchar(20), grade varchar(3), PRIMARY KEY(student,code),
 FOREIGN KEY(student) REFERENCES users(id), FOREIGN KEY(code) REFERENCES courses(code)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS announcements (
 id int AUTO_INCREMENT PRIMARY KEY, title varchar(180) NOT NULL, message text NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS appointments (
 id int AUTO_INCREMENT PRIMARY KEY, student varchar(40) NOT NULL, advisor_id varchar(40) NOT NULL,
 starts datetime NOT NULL, type enum('Online','On campus') NOT NULL,
 status enum('Pending','Confirmed','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
 slot datetime GENERATED ALWAYS AS (IF(status='Cancelled',NULL,starts)) STORED,
 UNIQUE(student,slot), UNIQUE(advisor_id,slot),
 FOREIGN KEY(student) REFERENCES users(id), FOREIGN KEY(advisor_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS room_notes (
 meeting int, owner varchar(40), body text NOT NULL, PRIMARY KEY(meeting,owner),
 FOREIGN KEY(meeting) REFERENCES appointments(id), FOREIGN KEY(owner) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS signals (
 id int AUTO_INCREMENT PRIMARY KEY, meeting int NOT NULL, sender varchar(40) NOT NULL, payload text NOT NULL,
 sent timestamp DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(meeting) REFERENCES appointments(id), FOREIGN KEY(sender) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS tickets (
 id int AUTO_INCREMENT PRIMARY KEY, student varchar(40) NOT NULL, advisor_id varchar(40) NOT NULL,
 topic varchar(80) NOT NULL, subject varchar(180) NOT NULL, details text NOT NULL, answer text,
 created timestamp DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(student) REFERENCES users(id), FOREIGN KEY(advisor_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS login_attempts (
 id int AUTO_INCREMENT PRIMARY KEY, ip varchar(45) NOT NULL,
 attempted_at timestamp DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_ip_time (ip, attempted_at)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS messages (
 id int AUTO_INCREMENT PRIMARY KEY, sender varchar(40) NOT NULL, recipient varchar(40) NOT NULL,
 subject varchar(180) NOT NULL, message text NOT NULL, created timestamp DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(sender) REFERENCES users(id), FOREIGN KEY(recipient) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS notes (
 id int AUTO_INCREMENT PRIMARY KEY, student varchar(40) NOT NULL, advisor_id varchar(40) NOT NULL,
 date date NOT NULL, topic varchar(80) NOT NULL, note text NOT NULL, follow_up text NOT NULL,
 FOREIGN KEY(student) REFERENCES users(id), FOREIGN KEY(advisor_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS media_chunks (
 id bigint AUTO_INCREMENT PRIMARY KEY, meeting int NOT NULL, sender varchar(40) NOT NULL,
 token char(36) NOT NULL, seq int unsigned NOT NULL, chunk mediumblob NOT NULL,
 sent timestamp DEFAULT CURRENT_TIMESTAMP, INDEX(meeting,sender,id),
 FOREIGN KEY(meeting) REFERENCES appointments(id), FOREIGN KEY(sender) REFERENCES users(id)
) ENGINE=InnoDB;
