<?php
require 'db.php';
$books = $pdo->query('SELECT * FROM books ORDER BY created_at DESC, id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Library Book Inventory</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">📚 Library Book Inventory</a>
    <div>
      <a class="btn btn-light btn-sm" href="index.php">Records</a>
      <a class="btn btn-outline-light btn-sm" href="create.php">+ Add Book</a>
    </div>
  </div>
</nav>
<main class="container">
  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Book record added successfully!</div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Book Records</h1>
    <a class="btn btn-primary" href="create.php">+ Add New Book</a>
  </div>

  <?php if (!$books): ?>
    <div class="alert alert-info">No records found.</div>
  <?php else: ?>
    <div class="table-responsive card shadow-sm">
      <table class="table table-striped table-hover mb-0 align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Genre</th>
            <th>Year</th><th>Copies</th><th>Status</th><th>Date Added</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $b): ?>
          <tr>
            <td><?= e($b['id']) ?></td>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['author']) ?></td>
            <td><?= e($b['isbn']) ?></td>
            <td><?= e($b['genre']) ?></td>
            <td><?= e($b['published_year']) ?></td>
            <td><?= e($b['copies']) ?></td>
            <td><span class="badge <?= $b['status'] === 'Available' ? 'bg-success' : 'bg-secondary' ?>"><?= e($b['status']) ?></span></td>
            <td><?= e($b['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
