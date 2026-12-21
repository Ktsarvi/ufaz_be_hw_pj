# Back-End Task Manager

A single-user to-do list built for the **UFAZ L2 Back-End project** by **Teymur Alasgarov**. The application uses object-oriented PHP, PDO, MySQL, HTML5, CSS3, and Chart.js. It runs without PHP or JavaScript frameworks.

## Live Demo

[**Open the dashboard**](https://teymur.alwaysdata.net/task-manager/) · [View reports](https://teymur.alwaysdata.net/task-manager/index.php?page=reports) · [Technical report](technical-report.MD) · [GitHub repository](https://github.com/Ktsarvi/ufaz_be_hw_pj)

The demo is public and has no sign-in. Anyone with the link can edit tasks, so please use sample data only.

![Task dashboard on desktop and new task form on mobile](design/interface-mockup.png)

## Features

- **Task management** — Create, view, edit, and delete tasks. Set a category, priority, and status. Add a description, due date, impact, effort, and tags as needed.
- **Direct status updates** — Choose Pending, In Progress, Completed, or Cancelled in the dashboard table and click **Save**. Each status has a distinct color and a visible label.
- **Search and filters** — Search titles and descriptions. Filter by category, priority, status, or creation date. The date range includes both endpoints.
- **Sorting** — Order tasks by creation date, due date, priority, or title. PHP and SQL handle all searches, filters, and sorting.
- **Categories and tags** — Create reusable labels. Each new task belongs to one category and can have multiple tags.
- **Due dates** — See overdue tasks and the number due in the next seven days. Both counts exclude Completed and Cancelled tasks.
- **Reports** — Compare filtered totals by status, priority, and category using Chart.js or the accompanying data tables.
- **Export and printing** — Download the current results as a UTF-8 CSV in dashboard order or print the dashboard and reports with a dedicated print layout.

Completion rate is the number of Completed tasks divided by all matching tasks, including Cancelled tasks. A dash means no tasks matched the filters.

## Tech Stack & Security

| Layer     | Implementation                                                                                        |
| --------- | ----------------------------------------------------------------------------------------------------- |
| Back end  | PHP 8.2+ with custom classes for tasks, lookup values, form validation, filters, and database queries |
| Database  | MySQL with InnoDB, foreign keys, transactions, and `utf8mb4`                                          |
| Front end | Server-rendered HTML5 and responsive CSS Grid and Flexbox layouts                                     |
| Charts    | Bundled Chart.js renders data that PHP supplies from SQL aggregates                                   |
| Sessions  | PHP sessions store CSRF tokens and one-time feedback messages                                         |

### Database Relationships

The [database schema](design/relational-schema.png) contains eight tables.

- **One-to-many** — Each row in `category`, `priority`, `status`, `impact`, or `effort` can describe many rows in `task`.
- **Many-to-many** — The `task_tag` table links `task` and `tag`. Its composite primary key prevents duplicate assignments. Deleting a task removes its assignments and preserves the shared tags.

### Security Measures

- PDO binds query parameters with emulated prepares disabled. Sort options map to a fixed set of SQL expressions.
- PHP validates required fields, dates, and lookup IDs before saving a task.
- The `e()` helper escapes HTML output with `htmlspecialchars()`. Every POST request requires a valid session CSRF token.
- CSV export prefixes potentially formula-like cells with an apostrophe to reduce the risk of spreadsheet formula injection.
- Database credentials belong in a private `config.local.php` outside the web root. Keep this file out of Git and submission archives.

## Project Structure

```text
.
├── public/                  Web root
│   ├── index.php            Request handling and routing
│   └── assets/              CSS, Chart.js, and report scripts
├── src/
│   ├── Catalog.php          Categories, priorities, statuses, impact, effort, and tags
│   ├── Database.php         PDO connection and prepared queries
│   ├── Task.php             Task entity
│   ├── TaskFilters.php      Search, filters, and sorting
│   ├── TaskForm.php         Form values and validation
│   ├── TaskRepository.php   Task operations and reporting queries
│   └── http.php             Sessions, rendering, redirects, and CSV export
├── views/                   PHP templates for pages and forms
├── design/                  Mockup, ER diagrams, and relational schema
├── technical-report.MD      Technical report
├── public-url.MD            Deployed application link
├── config.example.php       Database configuration template
├── database.sql             Fresh installation with seven sample tasks
├── migrate-existing.sql     Upgrade for the original five-table database
└── README.md
```

The MongoDB scripts at the repository root belong to an earlier database exercise. This application stores all task data in MySQL.

## Quick Setup

Use PHP 8.2 or later with `pdo_mysql` and `mbstring`, a running MySQL server, and a database user with access to the project database. Run commands from the folder containing this README.

### 1. Import the Database

In phpMyAdmin, create an empty database named `task_manager` with collation `utf8mb4_unicode_ci`. Select it, open **Import**, and upload [database.sql](database.sql).

**Upgrading the original five-table project?** Back up the database and verify that it uses the original lookup IDs. Run [migrate-existing.sql](migrate-existing.sql) once instead of importing the fresh installation script. The migration maps Done to Completed and Waiting to Pending.

### 2. Configure PHP

Copy [config.example.php](config.example.php) to `config.local.php` in the same folder. Replace the example username and password with your MySQL credentials.

```php
<?php

return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'task_manager',
    'username' => 'your_mysql_user',
    'password' => 'your_mysql_password',
    'timezone' => 'Asia/Baku',
];
```

You can also override the file settings with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`.

### 3. Run Locally

Start the PHP development server with the following command.

```sh
php -S 127.0.0.1:8000 -t public
```

On Windows with XAMPP, start MySQL in the control panel. If PHP is missing from your PATH, use this PowerShell command instead.

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 -t public
```

Open [the local dashboard](http://127.0.0.1:8000/). The sample data includes four Pending and three Completed tasks. Press **Ctrl+C** to stop the server.

### 4. Deploy on Alwaysdata

1. Create a MySQL database and grant your application user access. Import [database.sql](database.sql) into the empty database through phpMyAdmin.
2. Use FileZilla over FTPS to upload `public/`, `src/`, `views/`, and `config.example.php` into a folder named `task-manager` in your account home directory.
3. Create `task-manager/config.local.php` on the server using the host, database name, username, and password from Alwaysdata.
4. Under **Web → Sites**, configure a PHP site with HTTPS. Set its document root to `task-manager/public/` relative to your account home directory.

## Verification Checklist

- [ ] Create a task with a unique title and two tags. Edit its description, reload, and confirm the change persists.
- [ ] Change its status to **In Progress** from the dashboard and verify the status counts.
- [ ] Search for the task and export the filtered results to CSV.
- [ ] Filter the reports by category and compare the chart values with the data tables.
- [ ] Delete the test task and confirm that the original tasks remain.

## Documentation

- [Technical report](technical-report.MD)
- [Chen-style ER diagram](design/er-diagram-chen.png) and [relational schema](design/relational-schema.png)
- [Database design and relationship rationale](design/README.md)
- [Desktop and mobile mockup](design/interface-mockup.png)
- [Public application URL](public-url.MD)
