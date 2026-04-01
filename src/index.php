<?php

$entries = scandir(__DIR__) ?: [];
$exerciseFolders = [];

foreach ($entries as $entry) {
  if ($entry === '.' || $entry === '..') {
    continue;
  }

  $fullPath = __DIR__ . DIRECTORY_SEPARATOR . $entry;
  if (is_dir($fullPath)) {
    $exerciseFolders[] = $entry;
  }
}

sort($exerciseFolders, SORT_NATURAL | SORT_FLAG_CASE);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Exercise Index</title>
</head>

<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center justify-content-between mb-4">
              <div>
                <h1 class="h2 mb-1">Exercise Folders</h1>
                <p class="text-secondary mb-0">Open each folder to access its exercise page.</p>
              </div>
              <span class="badge text-bg-dark"><?= count($exerciseFolders) ?> folders</span>
            </div>

            <?php if ($exerciseFolders): ?>
              <div class="list-group">
                <?php foreach ($exerciseFolders as $folder): ?>
                  <a
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    href="<?= htmlspecialchars($folder, ENT_QUOTES, 'UTF-8') ?>/">
                    <span><?= htmlspecialchars($folder, ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="text-secondary">Open</span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="alert alert-secondary mb-0" role="alert">
                No exercise folders found in this directory.
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>