<?php
require_once __DIR__ . '/../models/Novel.php';

class NovelController {
    public function detail($id) {
        $novel = Novel::getById($id);
        require __DIR__ . '/../views/novel_detail.php';
    }
}
?>
