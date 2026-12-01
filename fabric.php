<?php

// CLOTHCARE - FABRIC DETAIL
// Mengambil data bahan pakaian.
require_once "data.php";

// MODUL 4: FUNCTION
// Function dengan return value.
// Mengambil informasi bahan berdasarkan key yang dipilih.
function getFabricDetails(array $fabrics, string $type): ?array {
    if (isset($fabrics[$type])) {
        return $fabrics[$type];
    }

    return null;
}

// Function dengan return value.
// Mengamankan teks sebelum ditampilkan ke halaman HTML.
function escapeHTML(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Function tanpa return value (void).
// Menampilkan daftar karakteristik bahan pakaian.
function displayCharacteristics(array $characteristics): void {
    echo "<ul>";

    // MODUL 3: PERULANGAN
    foreach ($characteristics as $item) {
        echo "<li>" . escapeHTML($item) . "</li>";
    }

    echo "</ul>";
}

// MODUL 1: VARIABEL
// Mengambil pilihan bahan dari URL.
$type = strtolower(trim($_GET["type"] ?? "cotton"));

$fabric = getFabricDetails($fabrics, $type);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fabric Detail - ClothCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>ClothCare</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#fabric-section">Fabric Explorer</a>
            <a href="care-guide.php">Care Guide</a>
            <a href="symbol-decoder.php">Symbol Decoder</a>
            <a href="stain-guide.php">Stain Guide</a>
            <a href="washing-challenge.php">Washing Challenge</a>
        </nav>
    </header>

    <main class="detail-page">

        <a href="index.php" class="back-link">← Back to Home</a>

        <?php 
        // MODUL 2: PENGKONDISIAN
        // Tampilkan detail bahan pakaian
        // Tampilkan pesan Fabric Not Found
        if ($fabric !== null) { ?>

            <h2><?= escapeHTML($fabric["name"]) ?></h2>

            <p class="detail-subtitle">
                Learn how to take care of your <?= escapeHTML($fabric["name"]) ?> clothes.
            </p>

            <section class="detail-card">
                <h3>About <?= escapeHTML($fabric["name"]) ?></h3>
                <p><?= escapeHTML($fabric["description"]) ?></p>
            </section>

            <section class="detail-card">
                <h3>Fabric Characteristics</h3>

                <?php
                    displayCharacteristics($fabric["characteristics"]);
                ?>

            </section>

            <section class="detail-card">
                <h3>Washing Guide</h3>
                <p><?= escapeHTML($fabric["washing"]) ?></p>
            </section>

            <section class="detail-card">
                <h3>Drying Guide</h3>
                <p><?= escapeHTML($fabric["drying"]) ?></p>
            </section>

            <section class="detail-card">
                <h3>Ironing Guide</h3>
                <p><?= escapeHTML($fabric["ironing"]) ?></p>
            </section>

        <?php } else { ?>

            <h2>Fabric Not Found</h2>
            <p>Maaf, informasi bahan pakaian yang kamu cari belum tersedia.</p>

        <?php } ?>

    </main>

</body>
</html>