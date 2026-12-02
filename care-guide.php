<?php

// CLOTHCARE - CARE GUIDE
// Mengambil data bahan dan function dari data.php
// Function didefinisikan di fabric.php pada implementasi sebelumnya.
require_once "data.php";


// MODUL 1: VARIABEL
// Mengambil pilihan bahan dari URL.
$type = strtolower(trim($_GET["fabric"] ?? ""));


// MODUL 2: PENGKONDISIAN
// Memeriksa apakah bahan yang dipilih tersedia.
if (isset($fabrics[$type])) {
    $selectedFabric = $fabrics[$type];
} else {
    $selectedFabric = null;
}

// Function lokal untuk mengamankan teks HTML.
// Tidak mendefinisikan ulang function dari fabric.php.
function escapeCareHTML(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Guide - ClothCare</title>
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

    <h2>Clothing Care Guide</h2>

    <p class="detail-subtitle">
        Learn the basic ways to take care of your clothes.
    </p>
<!-- penambahan class care form sebagai penghubung antar elemen form dgn css, -->
<!--jdi tampilannya bisa di atur scr khusus -->
    <form action="care-guide.php" method="GET" class="care-form"> 

        <label for="fabric">Choose Fabric Type:</label>
<!-- nambah class care select Supaya dropdown bisa diatur tampilannya secara khusus,
seperti padding, warna latar, border, dan bentuk sudut. -->
        <select name="fabric" id="fabric" class="care-select">
            <option value="">Select a fabric</option>

            <?php foreach ($fabrics as $key => $item) { ?>
                <option value="<?= escapeCareHTML($key) ?>"
                    <?= ($type === $key) ? "selected" : "" ?>>
                    <?= escapeCareHTML($item["name"]) ?>
                </option>
            <?php } ?>
        </select>
<!-- nambah class care button agar tombol
 bisa diedit tampilannya di css -->
        <button type="submit" class="care-button">Show Guide</button>

    </form>

    <?php

    // MODUL 2: PENGKONDISIAN
    // Menampilkan panduan sesuai bahan yang dipilih.
    if ($selectedFabric !== null) {
    ?>
<!-- nambah care result title, agar bisa mengatur 
margin atau jarak khusus pada judul hasil panduan -->
        <h2 class="care-result-title">
            <?= escapeCareHTML($selectedFabric["name"]) ?> Care Guide
        </h2>
 <!-- nambah care cards utk mngatur jarak khusus pada kartu care guide -->
        <div class="fabric-container care-cards">

            <div class="fabric-card">
                <h3>Washing Guide</h3>
                <p><?= escapeCareHTML($selectedFabric["washing"]) ?></p>
            </div>

            <div class="fabric-card">
                <h3>Drying Guide</h3>
                <p><?= escapeCareHTML($selectedFabric["drying"]) ?></p>
            </div>

            <div class="fabric-card">
                <h3>Ironing Guide</h3>
                <p><?= escapeCareHTML($selectedFabric["ironing"]) ?></p>
            </div>

        </div>

    <?php } else { ?>

        <div class="fabric-container care-cards">

            <div class="fabric-card">
                <h3>Washing Guide</h3>
                <p>Learn how to wash clothes properly based on their fabric type.</p>
            </div>

            <div class="fabric-card">
                <h3>Drying Guide</h3>
                <p>Discover the right ways to dry clothes and maintain fabric quality.</p>
            </div>

            <div class="fabric-card">
                <h3>Ironing Guide</h3>
                <p>Understand the proper ironing temperature for different fabrics.</p>
            </div>

        </div>

    <?php } ?>

</main>

</body>
</html>