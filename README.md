# Lab 11 · AJAX with PHP

## Assessment

Open `assessment/index.html` and click **Load totals**. The AJAX request reads `totals.php`, displays the JSON data, and logs it to the developer console.

## Homework

1. Start MariaDB. Import `Documents/db-install-statements.sql` into a local MariaDB instance.
2. Enable the PHP `pdo_mysql` extension. The database connection defaults to `127.0.0.1:3306`, user `root`, and an empty password. If needed, set `DB_HOST`, `DB_PORT`, `DB_USER`, and `DB_PASSWORD`.
3. Run `php -S 127.0.0.1:8000` from this repository and open [the homework](http://127.0.0.1:8000/). You can also serve the folder using XAMPP.

The task manager view submits to the tasks controller, which uses the task model to read or change the MariaDB table. The browser sends AJAX requests and uses the JSON responses to update the task list.
