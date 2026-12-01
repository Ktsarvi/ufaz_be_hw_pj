CREATE TABLE priority (
  idPriority INT PRIMARY KEY,
  priorityList VARCHAR(50)
);

CREATE TABLE status (
  idStatus INT PRIMARY KEY,
  statusList VARCHAR(50)
);

CREATE TABLE impact (
  idImpact INT PRIMARY KEY,
  impactList VARCHAR(50)
);

CREATE TABLE effort (
  idEffort INT PRIMARY KEY,
  effortList VARCHAR(50)
);

CREATE TABLE task (
  idTask INT PRIMARY KEY,
  title VARCHAR(100),
  description TEXT,
  dueDate DATE,
  createdDate DATE,
  idPriority INT,
  idStatus INT,
  idImpact INT,
  idEffort INT,
  FOREIGN KEY (idPriority) REFERENCES priority(idPriority),
  FOREIGN KEY (idStatus) REFERENCES status(idStatus),
  FOREIGN KEY (idImpact) REFERENCES impact(idImpact),
  FOREIGN KEY (idEffort) REFERENCES effort(idEffort)
);

INSERT INTO priority VALUES
(1, 'Critical'),
(2, 'High'),
(3, 'Medium'),
(4, 'Low'),
(5, 'Very Low');

INSERT INTO status VALUES
(1, 'Done'),
(2, 'Waiting'),
(3, 'Completed');

INSERT INTO impact VALUES
(1, 'Minor'),
(2, 'Moderate'),
(3, 'Significant');

INSERT INTO effort VALUES
(1, 'Minimal'),
(2, 'Light'),
(3, 'Hard');

INSERT INTO task VALUES
(1, 'Finish Math Assignment', 'Complete linear algebra exercises and submit report', '2026-05-01', '2026-04-20', 1, 2, 3, 2),
(2, 'Prepare Presentation', 'Create slides for project presentation and rehearse', '2026-04-25', '2026-04-10', 2, 1, 2, 1),
(3, 'Fix Website Bugs', 'Resolve UI issues and backend API errors on company site', '2026-04-15', '2026-04-01', 1, 2, 3, 3),
(4, 'Study for Exam', 'Revise database concepts and practice SQL queries', '2026-05-10', '2026-04-22', 3, 3, 2, 2),
(5, 'Design UI Mockups', 'Create new UI designs for SaaS dashboard in Figma', '2026-04-18', '2026-04-05', 2, 2, 2, 2),
(6, 'Team Meeting', 'Discuss project progress and assign new tasks', '2026-05-01', '2026-04-28', 4, 1, 1, 1),
(7, 'Write Documentation', 'Document API endpoints and system architecture', '2026-05-05', '2026-04-25', 3, 2, 2, 2);
