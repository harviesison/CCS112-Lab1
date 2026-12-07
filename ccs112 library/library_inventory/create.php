<?php
require 'db.php';

$genres   = ['Fiction', 'Non-Fiction', 'Science', 'Technology', 'History', 'Other'];
$statuses = ['Available', 'Borrowed', 'Reserved'];
$errors = [];
$old = ['title' => '', 'author' => '', 'isbn' => '', 'genre' => '', 'published_year' => '', 'copies' => '1', 'status' => 'Available'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? '');
    }

    // Server-side validation
    if ($old['title'] === '')  $errors[] = 'Title is required.';
    elseif (strlen($old['title']) > 150) $errors[] = 'Title must be 150 characters or less.';

    if ($old['author'] === '') $errors[] = 'Author is required.';
    elseif (strlen($old['author']) > 100) $errors[] = 'Author must be 100 characters or less.';

    if ($old['isbn'] === '') $errors[] = 'ISBN is required.';
    elseif (!preg_match('/^(\d{10}|\d{13})$/', str_replace('-', '', $old['isbn'])))
        $errors[] = 'ISBN must be 10 or 13 digits (dashes allowed).';

    if (!in_array($old['genre'], $genres, true)) $errors[] = 'Please select a valid genre.';

    $maxYear = (int)date('Y');
    if (filter_var($old['published_year'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => $maxYear]]) === false)
        $errors[] = "Published year must be a number between 1000 and $maxYear.";

    if (filter_var($old['copies'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 9999]]) === false)
        $errors[] = 'Copies must be a whole number from 0 to 9999.';

    if (!in_array($old['status'], $statuses, true)) $errors[] = 'Please select a valid status.';

    // Insert using prepared statement
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO books (title, author, isbn, genre, published_year, copies, status)
                               VALUES (:title, :author, :isbn, :genre, :year, :copies, :status)');
        $stmt->execute([
            ':title'  => $old['title'],
            ':author' => $old['author'],
            ':isbn'   => $old['isbn'],
            ':genre'  => $old['genre'],
            ':year'   => (int)$old['published_year'],
            ':copies' => (int)$old['copies'],
            ':status' => $old['status'],
        ]);
        header('Location: index.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Book - Library Book Inventory</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">📚 Library Book Inventory</a>
    <div>
      <a class="btn btn-outline-light btn-sm" href="index.php">Records</a>
      <a class="btn btn-light btn-sm" href="create.php">+ Add Book</a>
    </div>
  </div>
</nav>
<main class="container" style="max-width: 720px;">
  <h1 class="h4 mb-3">Add New Book</h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <strong>Please fix the following:</strong>
      <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <!-- novalidate so server-side validation can be demonstrated -->
  <form method="POST" class="card card-body shadow-sm" novalidate>
    <p class="text-muted small">Fields marked <span class="text-danger">*</span> are required.</p>
    <div class="mb-3">
      <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
      <input class="form-control" type="text" id="title" name="title" maxlength="150" value="<?= e($old['title']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="author">Author <span class="text-danger">*</span></label>
      <input class="form-control" type="text" id="author" name="author" maxlength="100" value="<?= e($old['author']) ?>" required>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label" for="isbn">ISBN <span class="text-danger">*</span></label>
        <input class="form-control" type="text" id="isbn" name="isbn" placeholder="e.g. 978-0132350884" value="<?= e($old['isbn']) ?>" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label" for="genre">Genre <span class="text-danger">*</span></label>
        <select class="form-select" id="genre" name="genre" required>
          <option value="">-- Select genre --</option>
          <?php foreach ($genres as $g): ?>
            <option <?= $old['genre'] === $g ? 'selected' : '' ?>><?= e($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label" for="published_year">Published Year <span class="text-danger">*</span></label>
        <input class="form-control" type="number" id="published_year" name="published_year" value="<?= e($old['published_year']) ?>" required>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label" for="copies">Copies <span class="text-danger">*</span></label>
        <input class="form-control" type="number" id="copies" name="copies" min="0" value="<?= e($old['copies']) ?>" required>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
        <select class="form-select" id="status" name="status" required>
          <?php foreach ($statuses as $s): ?>
            <option <?= $old['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit">Save Book</button>
      <a class="btn btn-secondary" href="index.php">Back to Records</a>
    </div>
  </form>
</main>
</body>
</html>
