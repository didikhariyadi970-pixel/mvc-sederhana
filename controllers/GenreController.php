<?php
require_once __DIR__ . '/../models/Genre.php';
require_once __DIR__ . '/../models/Novel.php';

class GenreController {
    public function index() {
        $genres = Genre::getAll();
        $novels = [];

        if (isset($_GET['genre'])) {
            $selectedGenre = $_GET['genre'];
            $novels = Novel::getByGenre($selectedGenre);
        }

        require __DIR__ . '/../views/genre.php';
    }
}
?>
