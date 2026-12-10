-- Select a new database in phpMyAdmin before importing this file.
SET NAMES utf8mb4;

CREATE TABLE priority (
  idPriority INT PRIMARY KEY,
  priorityList VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE status (
  idStatus INT PRIMARY KEY,
  statusList VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE impact (
  idImpact INT PRIMARY KEY,
  impactList VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE effort (
  idEffort INT PRIMARY KEY,
  effortList VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE category (
  idCategory INT AUTO_INCREMENT PRIMARY KEY,
  categoryList VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tag (
  idTag INT AUTO_INCREMENT PRIMARY KEY,
  tagList VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE task (
  idTask INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100),
  description TEXT,
  dueDate DATE,
  createdDate DATE,
  idPriority INT,
  idStatus INT,
  idImpact INT,
  idEffort INT,
  idCategory INT,
  INDEX task_created_date (createdDate),
  FOREIGN KEY (idPriority) REFERENCES priority(idPriority),
  FOREIGN KEY (idStatus) REFERENCES status(idStatus),
  FOREIGN KEY (idImpact) REFERENCES impact(idImpact),
  FOREIGN KEY (idEffort) REFERENCES effort(idEffort),
  FOREIGN KEY (idCategory) REFERENCES category(idCategory)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE task_tag (
  idTask INT NOT NULL,
  idTag INT NOT NULL,
  PRIMARY KEY (idTask, idTag),
  FOREIGN KEY (idTask) REFERENCES task(idTask) ON DELETE CASCADE,
  FOREIGN KEY (idTag) REFERENCES tag(idTag)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO priority VALUES
(1, 'Critical'),
(2, 'High'),
(3, 'Medium'),
(4, 'Low'),
(5, 'Very Low');

INSERT INTO status VALUES
(1, 'In Progress'),
(2, 'Pending'),
(3, 'Completed'),
(4, 'Cancelled');

INSERT INTO impact VALUES
(1, 'Minor'),
(2, 'Moderate'),
(3, 'Significant');

INSERT INTO effort VALUES
(1, 'Minimal'),
(2, 'Light'),
(3, 'Hard');

INSERT INTO category VALUES (1, 'Studies'), (2, 'Work'), (3, 'Shopping'), (4, 'Home');
INSERT INTO tag VALUES (1, 'Reading'), (2, 'Writing'), (3, 'Presentation'), (4, 'Planning'), (5, 'Development');

-- The previous Done rows (1) now point to Completed (3). Waiting (2) is Pending.
INSERT INTO task (idTask, title, description, dueDate, createdDate, idPriority, idStatus, idImpact, idEffort, idCategory) VALUES
(1, 'Finish Math Assignment', 'Complete linear algebra exercises and submit report', '2026-05-01', '2026-04-20', 1, 2, 3, 2, 1),
(2, 'Prepare Presentation', 'Create slides for project presentation and rehearse', '2026-04-25', '2026-04-10', 2, 3, 2, 1, 1),
(3, 'Fix Website Bugs', 'Resolve UI issues and backend API errors on company site', '2026-04-15', '2026-04-01', 1, 2, 3, 3, 2),
(4, 'Study for Exam', 'Revise database concepts and practice SQL queries', '2026-05-10', '2026-04-22', 3, 3, 2, 2, 1),
(5, 'Design UI Mockups', 'Create new UI designs for SaaS dashboard in Figma', '2026-04-18', '2026-04-05', 2, 2, 2, 2, 2),
(6, 'Team Meeting', 'Discuss project progress and assign new tasks', '2026-05-01', '2026-04-28', 4, 3, 1, 1, 2),
(7, 'Write Documentation', 'Document API endpoints and system architecture', '2026-05-05', '2026-04-25', 3, 2, 2, 2, 2);

INSERT INTO task_tag VALUES (1, 1), (1, 2), (2, 3), (2, 4), (3, 5), (4, 1), (4, 4), (5, 4), (6, 4), (7, 2), (7, 5);
