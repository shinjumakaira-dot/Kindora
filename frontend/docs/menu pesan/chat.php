
<?php
session_start();

// ======================================
// DATA PERCAKAPAN KINDORA
// ======================================

$percakapan = [
    1 => [
        "nama" => "Siti Aisyah",
        "peran" => "Penerima",
        "avatar" => "👩🏻",
        "pesan_awal" => [
            [
                "isi" => "Halo, apakah barang donasi yang diajukan masih tersedia?",
                "waktu" => "10:15",
                "pengirim" => "mereka"
            ],
            [
                "isi" => "Halo, iya masih tersedia. Silakan ditunggu proses persetujuannya ya.",
                "waktu" => "10:20",
                "pengirim" => "saya"
            ],
            [
                "isi" => "Terima kasih banyak atas bantuannya!",
                "waktu" => "10:24",
                "pengirim" => "mereka"
            ]
        ]
    ],
    2 => [
        "nama" => "Budi Santoso",
        "peran" => "Donatur",
        "avatar" => "👨🏻",
        "pesan_awal" => [
            [
                "isi" => "Selamat pagi, saya ingin memberikan beberapa barang donasi.",
                "waktu" => "09:00",
                "pengirim" => "mereka"
            ],
            [
                "isi" => "Baik, barang apa yang ingin didonasikan?",
                "waktu" => "09:05",
                "pengirim" => "saya"
            ],
            [
                "isi" => "Baik, saya kirim sekarang ya.",
                "waktu" => "09:12",
                "pengirim" => "mereka"
            ]
        ]
    ],
    3 => [
        "nama" => "Rina Lestari",
        "peran" => "Penerima",
        "avatar" => "👩🏻",
        "pesan_awal" => [
            [
                "isi" => "Barang yang diajukan sudah saya terima.",
                "waktu" => "14:10",
                "pengirim" => "mereka"
            ],
            [
                "isi" => "Semoga barangnya bermanfaat ya.",
                "waktu" => "14:15",
                "pengirim" => "saya"
            ],
            [
                "isi" => "Barangnya sudah sampai, terima kasih banyak!",
                "waktu" => "14:20",
                "pengirim" => "mereka"
            ]
        ]
    ],
    4 => [
        "nama" => "Andi Pratama",
        "peran" => "Donatur",
        "avatar" => "👨🏻",
        "pesan_awal" => [
            [
                "isi" => "Apakah pengajuan donasi saya sudah diperiksa?",
                "waktu" => "13:00",
                "pengirim" => "mereka"
            ],
            [
                "isi" => "Baik, kami akan segera memeriksanya.",
                "waktu" => "13:10",
                "pengirim" => "saya"
            ],
            [
                "isi" => "Oke, nanti saya cek kembali.",
                "waktu" => "13:15",
                "pengirim" => "mereka"
            ]
        ]
    ],
    5 => [
        "nama" => "Dewi Anggraini",
        "peran" => "Penerima",
        "avatar" => "👩🏻",
        "pesan_awal" => [
            [
                "isi" => "Saya ingin mengucapkan terima kasih atas donasinya.",
                "waktu" => "15:00",
                "pengirim" => "mereka"
            ],
            [
                "isi" => "Sama-sama, semoga bermanfaat.",
                "waktu" => "15:05",
                "pengirim" => "saya"
            ],
            [
                "isi" => "Terima kasih atas donasinya 🙏",
                "waktu" => "15:10",
                "pengirim" => "mereka"
            ]
        ]
    ],
    6 => [
        "nama" => "Rudi Hermawan",
        "peran" => "Donatur",
        "avatar" => "👨🏻",
        "pesan_awal" => [
            [
                "isi" => "Barang donasi sudah saya serahkan.",
                "waktu" => "11:00",
                "pengirim" => "mereka"
            ],
            [
                "isi" => "Baik, terima kasih atas donasinya.",
                "waktu" => "11:05",
                "pengirim" => "saya"
            ],
            [
                "isi" => "Baik, sama-sama.",
                "waktu" => "11:10",
                "pengirim" => "mereka"
            ]
        ]
    ],
    7 => [
        "nama" => "Nina Sari",
        "peran" => "Penerima",
        "avatar" => "👩🏻",
        "pesan_awal" => [
            [
                "isi" => "Apakah barang donasinya sudah dikirim?",
                "waktu" => "10:00",
                "pengirim" => "mereka"
            ],
            [
                "isi" => "Iya, barang sudah dikirim. Silakan ditunggu.",
                "waktu" => "10:10",
                "pengirim" => "saya"
            ],
            [
                "isi" => "Barangnya sudah saya terima dengan baik.",
                "waktu" => "10:20",
                "pengirim" => "mereka"
            ]
        ]
    ]
];

// ======================================
// MENGAMBIL ID PERCAKAPAN
// ======================================

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!isset($percakapan[$id])) {
    header("Location: pesan.php");
    exit;
}

$data = $percakapan[$id];

// ======================================
// MENYIMPAN PESAN KE SESSION
// ======================================

if (!isset($_SESSION['chat_kindora'])) {
    $_SESSION['chat_kindora'] = [];
}

if (!isset($_SESSION['chat_kindora'][$id])) {
    $_SESSION['chat_kindora'][$id] = $data['pesan_awal'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesan = trim($_POST['pesan'] ?? '');

    if ($pesan !== '') {
        $_SESSION['chat_kindora'][$id][] = [
            "isi" => $pesan,
            "waktu" => date("H:i"),
            "pengirim" => "saya"
        ];
    }

    header("Location: chat.php?id=" . $id);
    exit;
}

$daftarPesan = $_SESSION['chat_kindora'][$id];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Kindora</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f8;
            color: #333;
        }

        .container {
            max-width: 600px;
            height: 100vh;
            margin: auto;
            background: white;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        /* HEADER */
        .header {
            display: flex;
            align-items: center;
            padding: 15px 18px;
            background: white;
            border-bottom: 1px solid #eee;
            gap: 13px;
        }

        .back {
            text-decoration: none;
            color: #333;
            font-size: 25px;
        }

        .avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #e9f4ec;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .header-info h3 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .header-info p {
            font-size: 12px;
            color: #888;
        }

        /* AREA CHAT */
        .chat-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px 15px;
            background: #f8faf9;
        }

        .tanggal {
            text-align: center;
            margin-bottom: 20px;
        }

        .tanggal span {
            background: #e8eeea;
            color: #777;
            font-size: 11px;
            padding: 6px 13px;
            border-radius: 20px;
        }

        .pesan {
            display: flex;
            margin-bottom: 15px;
        }

        .pesan.saya {
            justify-content: flex-end;
        }

        .pesan.mereka {
            justify-content: flex-start;
        }

        .bubble {
            max-width: 78%;
            padding: 11px 13px;
            border-radius: 13px;
            font-size: 13px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .mereka .bubble {
            background: white;
            border: 1px solid #eee;
            border-top-left-radius: 3px;
        }

        .saya .bubble {
            background: #2e8b57;
            color: white;
            border-top-right-radius: 3px;
        }

        .waktu {
            display: block;
            font-size: 10px;
            margin-top: 5px;
            text-align: right;
            opacity: 0.7;
        }

        /* INPUT PESAN */
        .input-area {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            background: white;
            border-top: 1px solid #eee;
        }

        .input-area input {
            flex: 1;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 25px;
            outline: none;
            font-size: 13px;
        }

        .input-area input:focus {
            border-color: #2e8b57;
        }

        .input-area button {
            width: 43px;
            height: 43px;
            border: none;
            border-radius: 50%;
            background: #2e8b57;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .input-area button:hover {
            background: #246f45;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <a href="pesan.php" class="back">‹</a>

        <div class="avatar">
            <?= htmlspecialchars($data['avatar']) ?>
        </div>

        <div class="header-info">
            <h3><?= htmlspecialchars($data['nama']) ?></h3>
            <p><?= htmlspecialchars($data['peran']) ?></p>
        </div>

    </div>

    <!-- ISI CHAT -->
    <div class="chat-area" id="chatArea">

        <div class="tanggal">
            <span>Hari ini</span>
        </div>

        <?php foreach ($daftarPesan as $item): ?>

            <div class="pesan <?= htmlspecialchars($item['pengirim']) ?>">

                <div class="bubble">

                    <?= nl2br(htmlspecialchars($item['isi'])) ?>

                    <span class="waktu">
                        <?= htmlspecialchars($item['waktu']) ?>
                    </span>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- FORM KIRIM PESAN -->
    <form method="POST" class="input-area">

        <input
            type="text"
            name="pesan"
            placeholder="Ketik pesan..."
            autocomplete="off"
            required
        >

        <button type="submit" title="Kirim">
            ➤
        </button>

    </form>

</div>

<script>
    // Otomatis arahkan tampilan ke pesan paling bawah
    const chatArea = document.getElementById("chatArea");
    chatArea.scrollTop = chatArea.scrollHeight;
</script>

</body>
</html>
