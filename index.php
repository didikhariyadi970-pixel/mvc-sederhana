<?php
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'genre':
        require_once 'controllers/GenreController.php';
        $controller = new GenreController();
        $controller->index();
        break;

    case 'author':
        require_once 'controllers/AuthorController.php';
        $controller = new AuthorController();
        $controller->index();
        break;

    case 'novel':
        require_once 'controllers/NovelController.php';
        $controller = new NovelController();
        $id = $_GET['id'] ?? null;
        $controller->detail($id);
        break;

    case 'home':
        require_once 'views/home.php';
        break;

    default:
        echo "Halaman tidak ditemukan!";
}
?>
