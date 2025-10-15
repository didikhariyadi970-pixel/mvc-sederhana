<!DOCTYPE html>
<html>
<head>
    <title><?= $novel["judul"] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning fw-bold">
            <?= $novel["judul"] ?> - <?= $novel["author"] ?>
        </div>
        <div class="card-body">
            <p><?= $novel["isi"] ?></p>
        </div>
        <div class="card-footer">
            <a href="index.php?page=author&author=<?= urlencode($novel['author']) ?>" class="btn btn-primary">⬅ Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
