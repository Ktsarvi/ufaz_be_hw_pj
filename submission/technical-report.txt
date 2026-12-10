Back-End Task Manager — Technical Report
The application uses plain PHP, MySQL, semantic HTML5, and responsive CSS.
MySQL stores tasks and their related priority, status, impact, effort, and category values.
The original task records and attributes are retained, with existing statuses mapped to the final workflow.
Tasks and tags have a many-to-many relationship through a junction table with a composite primary key.
Custom PHP classes represent Task, Category, Priority, Status, Tag, Impact, and Effort.
The PHP entry point handles requests, the repository performs SQL operations, and templates render HTML.
PDO prepared statements bind values, and sorting uses a fixed list of SQL ordering expressions.
PHP validates form input and escapes dynamic HTML output.
PHP sessions store feedback and CSRF tokens for create, edit, status, and delete forms.
Transactions keep each task and its tag assignments consistent, and foreign keys enforce references.
The dashboard supports server-side search, sorting, filters, and direct status updates.
Reports filter by creation date and group SQL results by status, priority, and category.
Completion rate divides completed tasks by all matching tasks, and Chart.js visualizes SQL counts.
Additional features include reusable labels, overdue and upcoming counts, and filtered CSV export.
The deployment package is configured for Alwaysdata PHP hosting and database import through phpMyAdmin.
