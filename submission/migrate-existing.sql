-- One-time upgrade of the original five-table To-Do database.
-- Export a backup in phpMyAdmin first. For a new database use database.sql.
SET NAMES utf8mb4;

CREATE TABLE category (
  idCategory INT AUTO_INCREMENT PRIMARY KEY,
  categoryList VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tag (
  idTag INT AUTO_INCREMENT PRIMARY KEY,
  tagList VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE task
  MODIFY idTask INT NOT NULL AUTO_INCREMENT,
  ADD idCategory INT,
  ADD INDEX task_created_date (createdDate),
  ADD FOREIGN KEY (idCategory) REFERENCES category(idCategory);

CREATE TABLE task_tag (
  idTask INT NOT NULL,
  idTag INT NOT NULL,
  PRIMARY KEY (idTask, idTag),
  FOREIGN KEY (idTask) REFERENCES task(idTask) ON DELETE CASCADE,
  FOREIGN KEY (idTag) REFERENCES tag(idTag)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

START TRANSACTION;
UPDATE task SET idStatus = 3 WHERE idStatus = 1;
UPDATE status SET statusList = 'In Progress' WHERE idStatus = 1;
UPDATE status SET statusList = 'Pending' WHERE idStatus = 2;
INSERT INTO status VALUES (4, 'Cancelled');
INSERT INTO category VALUES (1, 'Studies'), (2, 'Work'), (3, 'Shopping'), (4, 'Home');
INSERT INTO tag VALUES (1, 'Reading'), (2, 'Writing'), (3, 'Presentation'), (4, 'Planning'), (5, 'Development');
COMMIT;
