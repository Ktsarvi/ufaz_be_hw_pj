# Back-End Task Manager

A single-user PHP and MySQL task manager. The dashboard supports task CRUD, direct status changes, search, sorting, filters, and CSV export. Reports use SQL totals and Chart.js, with a data table for each chart.

## Run locally

1. Use PHP 8.2 or later with the PDO, PDO MySQL, and mbstring extensions. Create a MySQL database with the `utf8mb4` character set. Import `database.sql` into the empty database through phpMyAdmin. For an existing database that uses the original five-table schema and its original lookup IDs, export a backup and apply `migrate-existing.sql` once instead.
2. Copy `config.example.php` to `config.local.php`. Set the database host, port, name, application user, and password. Environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` can override those settings.
3. From the project directory run `php -S 127.0.0.1:8000 -t public`. Open [the local dashboard](http://127.0.0.1:8000/).

## Deploy on Alwaysdata

1. In the Alwaysdata administration panel, create or select the project’s MySQL database and a user with access to it. Open phpMyAdmin from the database panel and import `database.sql` into an empty database. Use the migration only for the original schema described above. [Alwaysdata MySQL documentation](https://help.alwaysdata.com/en/docs/web-hosting/databases/mariadb/)
2. Upload the contents of the submission folder to one project directory under the account. Create `config.local.php` there using `config.example.php` and the live database details. Keep it alongside `src` and `views`, one level above `public`. [Alwaysdata remote access documentation](https://help.alwaysdata.com/en/docs/web-hosting/remote-access/ssh/)
3. Create or edit a PHP site under **Web → Sites**. Set the site’s root directory to the uploaded `public` folder, select PHP 8.2 or later, and enable HTTPS. The site’s root URL serves the dashboard. [Alwaysdata PHP documentation](https://help.alwaysdata.com/en/docs/web-hosting/languages/php/configuration/)
4. At the public HTTPS URL, verify an ordinary task can be created, edited, updated from the dashboard, filtered, reported, and deleted. Use demonstration task data on the public single-user site.

## Application structure

| Path                   | Purpose                                                                  |
| ---------------------- | ------------------------------------------------------------------------ |
| `public/`              | PHP entry point, CSS, and bundled chart scripts                          |
| `src/`                 | Database connection, business entities, validation, filters, and queries |
| `views/`               | Server-rendered dashboard, task forms, labels, and reports               |
| `design/`              | Mockup, database diagrams, and the relationship rationale                |
| `technical-report.txt` | Short technical report in the submission folder                          |
| `public-url.txt`       | Public URL entry to complete after deployment                            |

Report dates filter `createdDate` inclusively. Completion rate is the number of Completed tasks divided by all matching tasks, including Cancelled tasks in the denominator. An empty result has no completion rate. Overdue and seven-day counts include tasks with due dates that are neither Completed nor Cancelled. The dashboard and CSV follow the same filters and sorting.
