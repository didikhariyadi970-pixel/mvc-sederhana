<!DOCTYPE html>
<html>
<head>
    <title>Data Genre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php?page=home">MVC Sederhana</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link active" href="index.php?page=genre">Genre</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php?page=author">Author</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-5">
    <h1 class="text-center text-primary mb-4">📚 Daftar Genre</h1>
    <div class="card shadow-lg p-4">
        <ul class="list-group">
            <?php foreach ($genres as $genre): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= $genre["id"] ?>
                    <a href="index.php?page=genre&genre=<?= urlencode($genre['nama']) ?>" 
                       class="fw-bold text-decoration-none text-primary">
                        <?= $genre["nama"] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <?php if (!empty($novels)): ?>
        <div class="card shadow-lg p-4 mt-4">
            <h3 class="text-success">Novel Genre: <?= htmlspecialchars($_GET['genre']) ?></h3>
            <ul class="list-group">
                <?php foreach ($novels as $novel): ?>
                    <li class="list-group-item">
                        <a href="index.php?page=author&author=<?= urlencode($novel['author']) ?>&id=<?= $novel['id'] ?>" 
                           class="fw-bold text-decoration-none">
                            <?= $novel["judul"] ?>
                        </a>
                        <span class="text-muted">oleh <?= $novel["author"] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif (isset($_GET['genre'])): ?>
        <div class="alert alert-warning mt-4">Belum ada novel untuk genre <b><?= htmlspecialchars($_GET['genre']) ?></b>.</div>
    <?php endif; ?>
</div>
</body>
</html>
