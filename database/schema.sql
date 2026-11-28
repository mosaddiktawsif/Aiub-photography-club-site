
CREATE DATABASE IF NOT EXISTS aiub_photography CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aiub_photography;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS results, story_images, stories, submissions, exhibitions, blogs, notices, users;
SET FOREIGN_KEY_CHECKS = 1;

-- Phase 1: users, roles, email verification
CREATE TABLE users (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(100) NOT NULL,
  email          VARCHAR(150) NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,
  role           ENUM('member','admin') NOT NULL DEFAULT 'member',
  photo_role     VARCHAR(30) NOT NULL DEFAULT 'General',      -- photography category chosen by the user (PRD 1.3)
  status         ENUM('active','blocked') NOT NULL DEFAULT 'active',
  email_verified TINYINT(1) NOT NULL DEFAULT 0,
  verify_token   CHAR(64) NULL,
  last_login     DATETIME NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_token (verify_token)
) ENGINE=InnoDB;

-- Phase 4: exhibitions (4.1)
CREATE TABLE exhibitions (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  type        VARCHAR(30)  NOT NULL,
  category    VARCHAR(30)  NOT NULL DEFAULT 'Any',
  deadline    DATE NOT NULL,
  description TEXT NULL,
  status      ENUM('open','closed') NOT NULL DEFAULT 'open',
  created_by  INT UNSIGNED NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Phase 2: photo submissions (2.1 - 2.4)
CREATE TABLE submissions (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NOT NULL,
  exhibition_id INT UNSIGNED NULL,
  title         VARCHAR(120) NOT NULL,
  category      VARCHAR(30)  NOT NULL,
  description   TEXT NULL,
  image_path    VARCHAR(255) NOT NULL,
  thumb_path    VARCHAR(255) NOT NULL,
  file_size     INT UNSIGNED NOT NULL DEFAULT 0,
  status        ENUM('Submitted','Accepted','Rejected') NOT NULL DEFAULT 'Submitted',
  admin_note    VARCHAR(255) NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_status (status), KEY idx_created (created_at),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (exhibition_id) REFERENCES exhibitions(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Phase 2: photo stories (2.5)
CREATE TABLE stories (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  title       VARCHAR(120) NOT NULL,
  description TEXT NULL,
  status      ENUM('Submitted','Accepted','Rejected') NOT NULL DEFAULT 'Submitted',
  admin_note  VARCHAR(255) NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE story_images (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  story_id   INT UNSIGNED NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  thumb_path VARCHAR(255) NOT NULL,
  file_size  INT UNSIGNED NOT NULL DEFAULT 0,
  FOREIGN KEY (story_id) REFERENCES stories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Phase 3: blog, notices, results
CREATE TABLE blogs (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(160) NOT NULL,
  content    MEDIUMTEXT NOT NULL,
  image_path VARCHAR(255) NULL,
  author_id  INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE notices (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(160) NOT NULL,
  body       TEXT NOT NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE results (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  exhibition_id     INT UNSIGNED NULL,
  participant_name  VARCHAR(100) NOT NULL,
  participant_email VARCHAR(150) NOT NULL,
  award             VARCHAR(100) NOT NULL,
  photo_title       VARCHAR(120) NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_name (participant_name), KEY idx_email (participant_email),
  FOREIGN KEY (exhibition_id) REFERENCES exhibitions(id) ON DELETE SET NULL
) ENGINE=InnoDB;


/*Default admin login:  tawsif@aiub.edu  /  tawsif@123*/
INSERT INTO users (name, email, password_hash, role, photo_role, email_verified)
VALUES ('Tawsif', 'tawisf@aiub.edu', 'tawsif@123 ', 'admin', 'General', 1);

INSERT INTO exhibitions (title, type, category, deadline, description, created_by)
VALUES ('Winter Frames 2026', 'Online', 'Any', DATE_ADD(CURDATE(), INTERVAL 45 DAY),
        'Open to all AIUB students. Submit your best frame in any category.', 1);

INSERT INTO notices (title, body, created_by)
VALUES ('Welcome to the new club website', 'Register, verify your email and start submitting photos to open exhibitions.', 1);

INSERT INTO blogs (title, content, author_id)
VALUES ('Welcome to the AIUB Photography Club blog',
        '<p>This is where we share weekly tips, member spotlights and behind-the-scenes stories from club events.</p><p>Admins can edit or delete this post from the <b>Admin &rarr; Blog</b> page.</p>', 1);
