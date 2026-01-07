DROP DATABASE IF EXISTS photosphere;
CREATE DATABASE photosphere;
USE photosphere;

-- =========================
-- USERS TABLE
-- =========================
CREATE TABLE `user` (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  creation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  lastLogin DATETIME,
  bio VARCHAR(255),
  pic_url TEXT,
  role VARCHAR(50) NOT NULL,
  subStart DATE,
  subEnd DATE,
  uploadCount INT DEFAULT 0
);

-- =========================
-- POSTS TABLE
-- =========================
CREATE TABLE `post` (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT,
  img_url TEXT,
  like_count INT DEFAULT 0,
  view_count INT DEFAULT 0,
  pic_url VARCHAR(255),
  publish_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  update_date DATETIME ON UPDATE CURRENT_TIMESTAMP,
  user_id INT NOT NULL,
  status VARCHAR(50),
  img_size INT,
  img_width INT,
  img_height INT,
  FOREIGN KEY (user_id) REFERENCES `user`(id)
);

-- =========================
-- ALBUMS TABLE (UPDATED)
-- =========================
CREATE TABLE `album` (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT,
  user_id INT NOT NULL,
  pic_count INT DEFAULT 0,
  pic_url TEXT,
  publish_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  update_date DATETIME ON UPDATE CURRENT_TIMESTAMP,
  isArchive TINYINT(1) DEFAULT 0,
  status VARCHAR(50),
  is_private TINYINT(1) DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES `user`(id) ON DELETE CASCADE
);

-- =========================
-- ALBUM_PHOTO JUNCTION TABLE 
-- =========================
CREATE TABLE `album_photo` (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  album_id INT NOT NULL,
  photo_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_album_photo (album_id, photo_id),
  FOREIGN KEY (album_id) REFERENCES `album`(id) ON DELETE CASCADE,
  FOREIGN KEY (photo_id) REFERENCES `post`(id) ON DELETE CASCADE
);

-- =========================
-- TAGS TABLE
-- =========================
CREATE TABLE `tag` (
  tag_name VARCHAR(50) NOT NULL PRIMARY KEY,
  usage_count INT DEFAULT 0
);

-- =========================
-- POST ↔ TAG (Many-to-Many)
-- =========================
CREATE TABLE post_tag (
  post_id INT NOT NULL,
  tag_name VARCHAR(50) NOT NULL,
  PRIMARY KEY (post_id, tag_name),
  FOREIGN KEY (post_id) REFERENCES `post`(id),
  FOREIGN KEY (tag_name) REFERENCES `tag`(tag_name)
);

-- =========================
-- COMMENTS TABLE
-- =========================
CREATE TABLE `comment` (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  content VARCHAR(255) NOT NULL,
  creation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  update_date DATETIME ON UPDATE CURRENT_TIMESTAMP,
  user_id INT NOT NULL,
  isArchive TINYINT(1) DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES `user`(id)
);

-- =========================
-- LIKES TABLE
-- =========================
CREATE TABLE `likePost` (
  user_id INT NOT NULL,
  post_id INT NOT NULL,
  creation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, post_id),
  FOREIGN KEY (user_id) REFERENCES `user`(id),
  FOREIGN KEY (post_id) REFERENCES `post`(id)
);

