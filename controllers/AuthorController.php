<?php
require_once __DIR__ . '/../models/Author.php';
require_once __DIR__ . '/../models/Novel.php';

class AuthorController {
    public function index() {
        $authors = Author::getAll();

        // kalau ada author dipilih → tampilkan novel-nya
        if (isset($_GET['author'])) {
            $selectedAuthor = $_GET['author'];
            $novels = Novel::getByAuthor($selectedAuthor);
        }

        // kalau ada novel dipilih → tampilkan detail novel
        if (isset($_GET['id'])) {
            $novelDetail = Novel::getById($_GET['id']);
        }

        require __DIR__ . '/../views/author.php';
    }
}
?>
