# Back-End Task Manager project guide

Read this guide before working on the project. Use it to scope changes and verify deliverables. Update it when the user makes a new project decision. This guide reflects the teacher's written brief, the companion `BackEnd-TaskManager-PHP-Mysql.pdf` diagram, and the user's project decisions.

## Goal and existing work

- Build a single-user personal task manager with plain PHP and MySQL. No authentication is required.
- Reuse last year's To-Do app attributes and relational database. Reuse its mockup, ER diagram, seed data, entry forms, and summary table where available. Adapt reused forms and views to PHP submissions and database results.
- Serve the application from `public/`. The root `index.html` and `styles.css` are the old sidebar prototype.
- Use `database.sql` for a new installation. Use `migrate-existing.sql` for the original five-table installation. Preserve the original task attributes, lookup relationships, and task records. Use `design/` for the final mockup and database diagrams.
- Tasks use one category and can share many tags via `task_tag`. Keep the SQL, relational schema diagram, and ER diagram consistent when changing relationships.
- Include a Chen-style ER diagram with entity rectangles, attribute ovals, underlined primary keys, relationship diamonds, and cardinalities in the submission design folder.
- Statuses are `Pending`, `In Progress`, `Completed`, and `Cancelled`. The seed and migration map the previous `Done` tasks to `Completed` and `Waiting` tasks to `Pending`. Only Completed tasks contribute to the completion numerator.

## Application layers

- **Data input** covers the task forms and PHP validation of submitted values.
- **Data management** covers PHP business rules, entity classes, sessions, CRUD, and secure access to the relational MySQL database.
- **Data analysis and visualization** covers the task summary dashboard, direct status updates from that dashboard, and interactive reporting with Chart.js.

## Required application behavior

- Support creating, viewing, editing, and deleting tasks through PHP/MySQL CRUD. Include title, description, priority, status, category, due date, and applicable reused attributes in the task forms. Require a nonblank title and a valid priority in PHP. Description and due date are optional. Use SQL joins to display related data.
- Provide a summary dashboard listing all tasks with their related categories, priorities, statuses, and other relevant fields. Include search, filtering, and sorting. Show task counts per status and let the user update each task's status directly from the summary.
- Run status updates, searches, sorting, filters, counts, and other task data operations on the server using PHP and SQL. Generate dynamic HTML from database query results and use MySQL for task persistence.
- Report task distributions by status, priority, and category, plus the task completion rate. Support report filters for date range, category, status, and priority. Date bounds apply inclusively to `createdDate`. Completion rate uses all matching tasks as the denominator. Calculate the data with PHP and SQL aggregates, and pass the results to the bundled Chart.js to draw the charts.

## Technology and quality

- Keep status colors consistent across the dashboard, forms, filters, and charts. Use amber for Pending, blue for In Progress, green for Completed, and red for Cancelled. Keep visible text labels.

- Use semantic, W3C-compliant HTML5 and responsive CSS Grid and/or Flexbox. Make navigation, tables, and forms readable, accessible, and usable on desktop and mobile.
- Use custom PHP classes for business entities such as `Task`, `Category`, `Priority`, `Status`, and `Tag` if tags are used. Keep database access, business logic, and HTML rendering organized.
- Use PDO prepared statements with bound parameters for SQL input values. Validate and normalize submitted values in PHP, escape data when rendering HTML, and use PHP sessions for interaction state such as form feedback and CSRF tokens.
- The teacher prohibits any use of browser `localStorage`. Store tasks in MySQL and manage session state in PHP. Keep task business rules in PHP and SQL. Use Chart.js for charts. The brief allows lightweight libraries such as jQuery, jQuery UI, Moment.js, and optionally Bootstrap. PHP frameworks, front-end frameworks, and no-code tools are forbidden by the assignment.

## Legacy MongoDB files

- `mongoDBcollections.js` and `mongoDBaggregation.js` belong to the previous database exercise. The submitted application uses PHP and MySQL for all persistence and reporting.

## Optional enhancements

- Consider overdue and upcoming tasks and productivity indicators using the existing dates and statuses where applicable.
- Other optional features include due date notifications, last modification dates, per-task completion percentages, archived tasks, CSV export, and printable summaries. Check the existing schema before adding fields. Use the existing `createdDate` for creation dates.

## Development and submission

1. Reuse or prepare the mockup, relational schema, ER diagram and relationship justification, seed data, and task forms. Keep them consistent with the final implementation.
2. Build and test CRUD, the summary dashboard, direct status updates, filters, reporting, and charts. Validate the rendered HTML and verify the flows on desktop and mobile.
3. Deploy the PHP application on Alwaysdata. Use phpMyAdmin to import and manage the MySQL database. Verify the core workflows on the public deployment.
4. Keep the handoff in the uncompressed `submission/` folder until the user asks for a ZIP. Include the PHP, SQL, CSS, and JavaScript files, the mockup and database diagrams, and a 10–20 line report covering technical choices, security, architecture, development practices, and the original features implemented. Record the public URL after the user deploys the application. Keep live database credentials out of the submission folder.
