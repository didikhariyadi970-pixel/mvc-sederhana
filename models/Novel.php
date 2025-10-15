<?php
class Novel {
    public static function getAll() {
        return [
            // === Genre: Romantis ===
            [
                "id" => 1,
                "judul" => "Rindu",
                "author" => "Tere Liye",
                "genre" => "Romantis",
                "isi" => "Novel Rindu bercerita tentang perjalanan haji di abad ke-20, penuh konflik batin dan spiritual."
            ],
            [
                "id" => 2,
                "judul" => "Ayat-Ayat Cinta",
                "author" => "Habiburrahman El Shirazy",
                "genre" => "Romantis",
                "isi" => "Novel religi romantis tentang Fahri yang belajar di Mesir, penuh nilai cinta dan iman."
            ],

            // === Genre: Fantasi ===
            [
                "id" => 3,
                "judul" => "Bumi",
                "author" => "Tere Liye",
                "genre" => "Fantasi",
                "isi" => "Bumi adalah novel fantasi yang mengisahkan petualangan Raib, Seli, dan Ali ke dunia paralel."
            ],
            [
                "id" => 4,
                "judul" => "Supernova",
                "author" => "Dee Lestari",
                "genre" => "Fantasi",
                "isi" => "Supernova adalah novel sains-fiksi tentang pencarian makna hidup dan cinta."
            ],

            // === Genre: Fiksi ===
            [
                "id" => 5,
                "judul" => "Laskar Pelangi",
                "author" => "Andrea Hirata",
                "genre" => "Fiksi",
                "isi" => "Laskar Pelangi bercerita tentang 10 anak miskin Belitung yang berjuang meraih pendidikan."
            ],
            [
                "id" => 6,
                "judul" => "Sang Pemimpi",
                "author" => "Andrea Hirata",
                "genre" => "Fiksi",
                "isi" => "Novel ini melanjutkan kisah Ikal, Arai, dan Jimbron dalam mengejar cita-cita."
            ],

            // === Genre: Sejarah ===
            [
                "id" => 7,
                "judul" => "Bumi Manusia",
                "author" => "Pramoedya Ananta Toer",
                "genre" => "Sejarah",
                "isi" => "Mengisahkan Minke di era kolonial, kisah cinta, perlawanan, dan ketidakadilan sosial."
            ],
            [
                "id" => 8,
                "judul" => "Arus Balik",
                "author" => "Pramoedya Ananta Toer",
                "genre" => "Sejarah",
                "isi" => "Arus Balik adalah novel berlatar abad ke-16 ketika Nusantara menghadapi kolonialisme Portugis."
            ],

            // === Genre: Non-Fiksi ===
            [
                "id" => 9,
                "judul" => "Negeri 5 Menara",
                "author" => "Ahmad Fuadi",
                "genre" => "Non-Fiksi",
                "isi" => "Novel semi autobiografi tentang kehidupan santri di pesantren Gontor dengan motto 'Man Jadda Wajada'."
            ],
            [
                "id" => 10,
                "judul" => "Habibie & Ainun",
                "author" => "Bacharuddin Jusuf Habibie",
                "genre" => "Non-Fiksi",
                "isi" => "Kisah nyata perjalanan hidup Presiden ke-3 RI B.J. Habibie bersama istrinya, Ainun."
            ]
        ];
    }

    // ambil semua novel berdasarkan nama author
    public static function getByAuthor($authorName) {
        return array_filter(self::getAll(), function($n) use ($authorName) {
            return strtolower($n["author"]) == strtolower($authorName);
        });
    }

    // ambil semua novel berdasarkan genre
    public static function getByGenre($genre) {
        return array_filter(self::getAll(), function($n) use ($genre) {
            return strtolower($n["genre"]) == strtolower($genre);
        });
    }

    // ambil detail novel berdasarkan id
    public static function getById($id) {
        foreach (self::getAll() as $novel) {
            if ($novel["id"] == $id) {
                return $novel;
            }
        }
        return null;
    }
}
?>
