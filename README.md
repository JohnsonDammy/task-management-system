# Task Management

A simple task management website built with Laravel 13 and PHP 8.3 or newer.

This project was developed on Windows using **WampServer (WAMP) and MySQL**. Follow the steps below to run it on your own computer.

## Find the project on GitHub

You can also view and download this project from my public GitHub repository:

[https://github.com/Jsonccode/task-management-system](https://github.com/Jsonccode/task-management-system)

To download it from GitHub, click **Code**, then **Download ZIP**. Extract the ZIP and follow the setup steps below to run it on your computer. The GitHub link shows the source code and instructions; it is not a live version of the application.

## Project screenshot

Here is an example of what the application looks like after adding a project and some tasks. A new installation starts empty; you can create your own projects and tasks.

![Task Management application showing project selection and tasks in priority order](docs/screenshots/task-management.png)

You can also open `docs/screenshots/task-management.png` directly after extracting the ZIP to see the screenshot without running the application.

## What the website does

Everything is on one screen. You can:

- Create a project and select it from a dropdown.
- See only the tasks for the selected project.
- Add a task by entering its name.
- Edit a task by clicking **Edit task**, changing the name, and clicking **Save**.
- Delete a task after confirming the deletion.
- Drag tasks into a new order. The first task becomes priority #1, the second becomes #2, and so on.
- Use **Move up** and **Move down** instead of dragging.

New tasks go at the bottom of the selected project's list. When a task is deleted, the remaining priority numbers are updated so there are no gaps. Each task has a creation time and an update time, which Laravel records automatically.

## What you need first

Install these before starting:

| Software | Why you need it |
| --- | --- |
| WampServer with MySQL | Runs the MySQL database on your computer. |
| PHP 8.3 or newer | Runs Laravel. You can use the PHP installation included with WampServer. |
| Composer | Downloads the PHP packages needed by the project. |
| A code editor, such as VS Code | Lets you open the project and edit its settings. |

**You do not need Node.js or npm for this application.** Its CSS and JavaScript files are ready to use.

The instructions below use the **PowerShell terminal in VS Code**. Run each command separately and wait for it to finish before running the next one. Do not copy the terminal prompt itself.

## First-time setup

Do these steps when setting up the project on a new computer.

### Step 1: Start WampServer

Open WampServer and wait for its tray icon to turn green. Make sure the MySQL service is running.

This application uses **MySQL**, not Microsoft SQL Server. SSMS is for SQL Server and is not the database tool used for this project.

We will use `php artisan serve` to open the website locally. WampServer supplies MySQL; no Apache website configuration is needed for these local setup steps.

### Step 2: Extract and open the project

Extract the project ZIP. Place the project folder here if you are following the same layout used during development:

```text
C:\wamp64\www\Task_Management_System
```

Open that folder in VS Code. Select **Terminal > New Terminal**.

Make sure your terminal is in the project folder. You should be able to see the `artisan` and `composer.json` files in that folder. To move there in PowerShell, run:

```powershell
Set-Location "C:\wamp64\www\Task_Management_System"
```

If you extracted the project somewhere else, use your own folder path instead.

### Step 3: Check PHP and Composer

Run:

```powershell
php --version
```

The PHP version must be **8.3 or newer**.

Then run:

```powershell
composer --version
```

If either command says it is not recognized, add the software's folder to your Windows PATH, then close and reopen the terminal. For example, the PHP folder used during development was `C:\wamp64\bin\php\php8.3.14`. Your installed version may have a different folder name.

### Step 4: Install the project packages

Run:

```powershell
composer install
```

Wait for it to finish. This downloads the required packages into the `vendor` folder. The ZIP does not include these packages, so this step is needed after extracting a fresh copy.

If Composer reports a missing PHP extension, enable that extension for the PHP version used by your terminal, then run the command again. MySQL access requires the `pdo_mysql` extension.

### Step 5: Create your settings file

For a fresh copy of the project, run:

```powershell
Copy-Item .env.example .env
```

The `.env` file stores the settings for your computer, including the database connection.

**If `.env` already exists, keep it and edit it instead. Do not overwrite your existing settings.**

### Step 6: Create an empty MySQL database

Create a database named `task_management`. You only need to create this empty database once.

You can open the **MySQL console** from WampServer's tray menu. Menu names can vary between WampServer versions. Sign in using your MySQL account, then enter this SQL command in the MySQL console:

```sql
CREATE DATABASE IF NOT EXISTS task_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

If you prefer VS Code's PowerShell terminal, the following command does the same thing using the MySQL version installed during development:

```powershell
& "C:\wamp64\bin\mysql\mysql9.1.0\bin\mysql.exe" -u root -p -e "CREATE DATABASE IF NOT EXISTS task_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Change `mysql9.1.0` in the path if your MySQL folder has a different name. Change `root` if you use another MySQL account.

At `Enter password:`, enter your **MySQL password**. It is separate from your Windows password. Nothing appears while you type. If your local MySQL account has no password, press **Enter** without typing anything. Do not assume that an empty password will work on every computer.

You do not need phpMyAdmin to complete this step. If you already use a MySQL database tool, you can create the database there instead.

### Step 7: Connect Laravel to MySQL

Open `.env` in VS Code. Find the database settings and make them look like this:

```dotenv
APP_NAME="Task Management"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

Keep the other settings in the file. Replace existing settings rather than adding duplicate lines.

- `DB_DATABASE` must match the database you created.
- `DB_USERNAME` is your MySQL account name.
- Leave `DB_PASSWORD=` empty only if that account has no password. Otherwise, enter your password, for example `DB_PASSWORD="your-password"`.
- `3306` is the port used during development. Change it if your MySQL service uses another port.
- Remove any `#` at the start of these database settings so Laravel can use them.

Save the file. Keep your real `.env` private; it is not included in the project ZIP.

### Step 8: Generate the application key

For a new installation, run:

```powershell
php artisan key:generate
```

Laravel writes a security key into the `APP_KEY` setting in `.env`. Generate it once for a new installation; keep the existing key when updating a working installation.

### Step 9: Create the database tables

Run these commands separately:

```powershell
php artisan config:clear
```

```powershell
php artisan migrate
```

**Yes, you need to run `php artisan migrate` during the first setup.** Creating the empty database in Step 6 does not create its tables.

The migration command reads the files in `database/migrations` and creates the tables automatically. These include:

- `projects`: stores project names and their timestamps.
- `tasks`: stores task names, priorities, project IDs, and timestamps.
- Laravel's supporting tables, including `sessions`, which the website needs to work.

You do not need to create these tables manually or import a SQL file. Wait for the migrations to show **DONE** before opening the website.

### Step 10: Start the website

Run:

```powershell
php artisan serve
```

Keep this terminal open while using the website. Open the address printed in the terminal, normally:

[http://127.0.0.1:8000](http://127.0.0.1:8000)

A fresh installation starts without projects or tasks. Create a project on the left, add your first task, and try editing or reordering it. Refresh the page to check that your changes stay saved.

## Where is the database file?

**The live application stores its data in MySQL. There is no single database file in this project folder that you need to open or upload.** MySQL manages its own data files through WampServer.

The `database/migrations` folder contains instructions for creating the tables. It does not contain your saved tasks.

The `.env` file tells Laravel which MySQL database to connect to. It does not store the tasks either.

If you see a `database.sqlite` file left over from Laravel's initial installation, it is not used by this application when `DB_CONNECTION=mysql` is set.

To see the saved records, connect a MySQL database tool to your configured server and open `task_management`. You can also use the MySQL console:

```sql
USE task_management;
SHOW TABLES;
SELECT * FROM projects;
SELECT * FROM tasks ORDER BY project_id, priority;
```

The source ZIP contains the code needed to create a new database structure. It does not contain the developer's existing projects and tasks. To move existing records to another computer, export the MySQL database using a MySQL backup tool and restore that export on the other computer. That is separate from installing the application code.

## Starting the website another day

You do not need to repeat the whole setup.

1. Start WampServer and make sure MySQL is running.
2. Open a terminal in the project folder.
3. Run `php artisan serve`.
4. Open the address shown in the terminal.

Press **Ctrl+C** in the terminal when you want to stop the website. Your tasks remain saved in MySQL.

You do not need to create the database, copy `.env`, or generate a new key every time. After a code update that adds migrations, run `php artisan migrate` again. Laravel runs only migrations that have not already been applied.

## Common problems

| Problem | What to check |
| --- | --- |
| `php` or `composer` is not recognized | Check your Windows PATH and reopen the terminal. |
| MySQL connection refused | Start WampServer's MySQL service and check `DB_HOST` and `DB_PORT`. |
| Access denied for MySQL | Check `DB_USERNAME` and `DB_PASSWORD`. These are MySQL credentials. |
| Unknown database | Create the database from Step 6 and check `DB_DATABASE`. |
| A table such as `sessions` does not exist | Run `php artisan config:clear`, then `php artisan migrate`. |
| Laravel still uses old database settings | Save `.env`, run `php artisan config:clear`, and restart `php artisan serve`. |
| Missing application key | For a new installation, run `php artisan key:generate`. |
| Port 8000 is already in use | Run `php artisan serve --port=8001` and open the address it prints. |

Do not use `php artisan migrate:fresh` to fix an ordinary setup error. That command deletes the database tables and their records.

## How the code works

A browser request reaches a route. The route calls a controller method. The controller uses a model to read or change MySQL records, then returns the page or a response.

| File or folder | What it does |
| --- | --- |
| `routes/web.php` | Connects page addresses and form submissions to controller methods. |
| `app/Http/Controllers/TaskController.php` | Loads tasks and handles adding, editing, deleting, and reordering them. |
| `app/Http/Controllers/ProjectController.php` | Creates projects. |
| `app/Models/Task.php` | Represents a task and links it to its project. |
| `app/Models/Project.php` | Represents a project and provides a query for its tasks. |
| `resources/views/tasks/index.blade.php` | Displays the whole page, including inline editing. |
| `public/css/tasks.css` | Controls the colours, spacing, and page layout. |
| `public/js/tasks.js` | Handles dragging, the Move buttons, and saving the new order. |
| `database/migrations` | Contains the instructions Laravel uses to create or update the tables. |

For example, `$project->tasks()->get()` loads the selected project's tasks. `$task->update(['name' => 'New name'])` saves a changed name. Laravel's Eloquent feature turns these PHP instructions into database queries.

The website checks submitted names before saving. When priorities change, related database changes are saved together. If saving a dragged order fails, the browser restores the previous order and shows a message.

For someone upgrading the earlier tutorial version, the project migration keeps existing tasks and places them in **My first project**.

## Optional: run the tests

Run this from the project folder:

```powershell
php artisan test
```

The tests check task actions, project filtering, validation, and saved priorities. They use a temporary SQLite database in memory, separate from the application's MySQL database. Testing requires the `pdo_sqlite` PHP extension. The application itself continues to use MySQL.

## Putting the application on a web server

The steps above are for running the project on your own computer with WampServer. To make it available on a web server:

1. Use a server with PHP 8.3 or newer, Composer, and MySQL with InnoDB support.
2. Upload the source code. Leave out your local `.env`, `backups` folder, logs, and development database files.
3. Run `composer install --no-dev --optimize-autoloader` on the server.
4. Create a MySQL database and a database account for the application.
5. Create the server's `.env` file using `.env.example`. Enter the server's database settings. Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL` to the website's HTTPS address.
6. Run `php artisan key:generate` for a new installation. Keep this key for later updates.
7. Set the web server's website folder, also called its document root, to this project's **public** folder. Configure it to send application requests to `public/index.php`. The PHP process must be able to write to `storage` and `bootstrap/cache`.
8. Back up an existing database before applying updates. Run `php artisan migrate --force`, then `php artisan optimize`.
9. Open the website and check project creation, task editing, deletion, and saved priorities.

There is no login system in this version. Anyone who can open it can change its tasks, so use private access or your hosting provider's access controls when sharing it.

No Node.js build command or background queue worker is needed for the features in this application.
