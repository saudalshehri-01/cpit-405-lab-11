<?php // Saud Alshehri | Student ID 2339287 | CPIT-405 ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Task Manager</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/tasks.js" defer></script>
</head>
<body>
  <main>
    <h1>Task Manager</h1>
    <section aria-labelledby="add-heading">
      <h2 id="add-heading">New task</h2>
      <form id="task-form" action="controllers/tasks.php" method="post">
        <label for="title">Title</label>
        <input id="title" name="title" maxlength="255" required>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3" maxlength="4000"></textarea>
        <button type="submit">Add Task</button>
      </form>
    </section>
    <section aria-labelledby="tasks-heading">
      <h2 id="tasks-heading">Tasks</h2>
      <label for="search">Search by title</label>
      <input id="search" type="search" placeholder="Search tasks">
      <p id="message" role="status"></p>
      <ul id="tasks"></ul>
    </section>
  </main>
</body>
</html>

