<!DOCTYPE html>
<html>
<head>
    <title>Author & Novel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php?page=home">MVC Sederhana</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="index.php?page=genre">Genre</a></li>
      <li class="nav-item"><a class="nav-link active" href="index.php?page=author">Author</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-5">
    <h1 class="text-center text-warning mb-4">✍️ Daftar Author</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-warning text-dark">Author</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($authors as $author): ?>
                        <li class="list-group-item">
                            <a href="index.php?page=author&author=<?= urlencode($author['nama']) ?>" 
                               class="text-decoration-none fw-bold <?= (isset($selectedAuthor) && $selectedAuthor == $author['nama']) ? 'text-primary' : 'text-dark' ?>">
                               <?= $author["nama"] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-primary text-white">📚 Novel</div>
                <div class="card-body">
                    <?php if (isset($novelDetail)): ?>
                        <h4><?= $novelDetail["judul"] ?> <small class="text-muted">by <?= $novelDetail["author"] ?></small></h4>
                        <p class="mt-3"><?= $novelDetail["isi"] ?></p>
                        <a href="index.php?page=author&author=<?= urlencode($novelDetail['author']) ?>" class="btn btn-outline-primary">⬅ Kembali ke daftar novel</a>

                    <?php elseif (isset($selectedAuthor) && !empty($novels)): ?>
                        <ul class="list-group">
                            <?php foreach ($novels as $novel): ?>
                                <li class="list-group-item">
                                    <a href="index.php?page=author&author=<?= urlencode($novel['author']) ?>&id=<?= $novel['id'] ?>" class="fw-bold text-decoration-none">
                                        <?= $novel["judul"] ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                    <?php elseif (isset($selectedAuthor)): ?>
                        <p>Belum ada novel untuk <strong><?= $selectedAuthor ?></strong>.</p>
                    <?php else: ?>
                        <p class="text-muted">Klik nama author untuk melihat novel-nya.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
