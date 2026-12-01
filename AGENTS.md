# Back-End Task Manager project guide

Read this guide before working on the project. Use it to scope changes and verify deliverables. Update it when the user makes a new project decision. The teacher's brief and the user's latest instructions govern the work.

## Goal and existing work

- Build a single-user personal task manager with plain PHP and MySQL. No authentication is required.
- Reuse last year's To-Do app attributes and relational database. Reuse its mockup, ER diagram, seed data, entry forms, and summary table where available. Adapt reused forms and views to PHP submissions and database results.
- Use `database.sql` as the current schema reference. `task` already has `idTask`, `title`, `description`, `dueDate`, `createdDate`, `idPriority`, `idStatus`, `idImpact`, and `idEffort`. Its lookup tables are `priority`, `status`, `impact`, and `effort`. Preserve the existing attributes, relationships, and records when extending the schema. The due date is optional in the brief.
- The current SQL export has no category or many-to-many relationship. The assignment requires categories and one meaningful many-to-many relationship. Tags are the current candidate because tasks can share tags and each task can have multiple tags. Verify whether the previous project already has these structures. If a schema extension is needed, carry it through to the import SQL and ER diagram.
- Preserve the existing lookup values and check their meaning before implementing completion metrics. The seed data contains both `Done` and `Completed`.

## Required application behavior

- Support creating, viewing, editing, and deleting tasks through HTML forms and PHP/MySQL CRUD. Use SQL joins to display related data.
- Provide a summary dashboard listing all tasks with their related categories, priorities, statuses, and other relevant fields. Show task counts per status and let the user update each task's status directly from the summary.
- Run status updates, searches, sorting, filters, counts, and other task data operations on the server using PHP and SQL. Generate dynamic HTML from database query results and use MySQL for task persistence.
- Report task distributions by status, priority, and category. Support report filters for date range, category, status, and priority. Document which field the report date range uses once the schema and reporting behavior are settled. Calculate the data with PHP and SQL aggregates, and pass the results to Chart.js to draw the charts.

## Technology and quality

- Use semantic, W3C-compliant HTML5 and responsive CSS Grid and/or Flexbox. Make navigation, tables, and forms readable, accessible, and usable on desktop and mobile.
- Use custom PHP classes for business entities such as `Task`, `Category`, `Priority`, `Status`, and `Tag` if tags are used. Keep database access, business logic, and HTML rendering organized.
- Use PDO with prepared statements. Validate submitted values in PHP, escape data when rendering HTML, and use PHP sessions for interaction state such as form feedback and CSRF tokens.
- Keep task data and business rules out of JavaScript and `localStorage`. Use Chart.js for charts. The brief allows lightweight libraries such as jQuery, jQuery UI, Moment.js, and optionally Bootstrap. PHP frameworks, front-end frameworks, and no-code tools are forbidden by the assignment.

## Optional enhancements

- Consider overdue and upcoming tasks, completion rates, and productivity indicators using the existing dates and statuses where applicable.
- Other optional features include due date notifications, last modification dates, per-task completion percentages, archived tasks, CSV export, and printable summaries. Check the existing schema before adding fields. Use the existing `createdDate` for creation dates.

## Development and submission

1. Reuse or prepare the mockup, relational schema, ER diagram and relationship justification, seed data, and task forms. Keep them consistent with the final implementation.
2. Build and test CRUD, the summary dashboard, direct status updates, filters, reporting, and charts. Validate the rendered HTML and verify the flows on desktop and mobile.
3. Deploy the PHP application on Alwaysdata. Use phpMyAdmin to import and manage the MySQL database. Verify the core workflows on the public deployment.
4. Submit the working hosted application and its public URL, a complete ZIP archive containing the PHP, SQL, CSS, and JavaScript files, and a 10–20 line technical report. Cover technical choices, security measures, architecture, development practices, and the original features actually implemented. Keep live database credentials out of the archive.
