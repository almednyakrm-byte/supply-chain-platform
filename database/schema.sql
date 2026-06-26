CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE toridat (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE isthawa3at (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE mawad (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE toridat_users (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  toridat_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (toridat_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (toridat_id) REFERENCES toridat(id)
);

CREATE TABLE isthawa3at_users (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  isthawa3at_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (isthawa3at_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (isthawa3at_id) REFERENCES isthawa3at(id)
);

CREATE TABLE mawad_users (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  mawad_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (mawad_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (mawad_id) REFERENCES mawad(id)
);

CREATE TABLE pages (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_pages (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  page_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (page_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (page_id) REFERENCES pages(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO pages (name)
VALUES ('الرئيسية'), ('التوريدات'), ('الاستحواذات'), ('المواد'), ('التقارير');

INSERT INTO user_pages (user_id, page_id)
VALUES (1, 1), (1, 2), (1, 3), (1, 4), (1, 5);

INSERT INTO toridat (name, description)
VALUES ('توريدات 1', 'وصف توريدات 1'), ('توريدات 2', 'وصف توريدات 2');

INSERT INTO isthawa3at (name, description)
VALUES ('استحواذات 1', 'وصف استحواذات 1'), ('استحواذات 2', 'وصف استحواذات 2');

INSERT INTO mawad (name, description)
VALUES ('مواد 1', 'وصف مواد 1'), ('مواد 2', 'وصف مواد 2');