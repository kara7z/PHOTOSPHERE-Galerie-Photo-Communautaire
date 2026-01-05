create database photosphere;
use photosphere;
create table user(
  id INT NOT NULL AUTO_INCREMENT primary key,
  username VARCHAR(50),
  email VARCHAR(50) unique,
  password VARCHAR(50),
  creation_date datetime DEFAULT CURRENT_TIMESTAMP,
  lastLogin datetime ,
  bio VARCHAR(50),
  pic_url TEXT,
  role VARCHAR(50),
  subStart date ,
  subEnd date,
  uploadCount INT
);
create table post (
  id INT NOT NULL AUTO_INCREMENT primary key,
  title VARCHAR(50),
  description TEXT,
  img_url TEXT,
  like_count INT,
  view_count INT,
  pic_url VARCHAR(50),
  publish_date datetime DEFAULT CURRENT_TIMESTAMP,
  update_date datetime ON UPDATE CURRENT_TIMESTAMP,
  user_id INT,
  status VARCHAR(50),
  img_size INT,
  img_width INT,
  img_height INT,
  tag_id INT,
  foreign key (user_id) references user(id)
);
create table album (
  id INT NOT NULL AUTO_INCREMENT primary key,
  title VARCHAR(50),
  description TEXT,
  url TEXT,
  pic_count INT,
  pic_url text,
  publish_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  update_date DATETIME ON UPDATE CURRENT_TIMESTAMP,
  isArchive BOOLEAN,
  status VARCHAR(50)
);
create table tag (
  tag_name VARCHAR(50) NOT NULL PRIMARY KEY,
  usage_count INT
);
create table comment (
  id INT NOT NULL AUTO_INCREMENT primary key,
  content VARCHAR(50),
  creation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  update_date DATETIME ON UPDATE CURRENT_TIMESTAMP,
  user_id INT,
  isArchive BOOLEAN,
  FOREIGN KEY (user_id) REFERENCES user(id)
);
create table likePost(
  user_id INT,
  post_id INT,
  creation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, post_id),
  FOREIGN KEY (user_id) REFERENCES user(id),
  FOREIGN KEY (post_id) REFERENCES post(id)
);
