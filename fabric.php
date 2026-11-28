<?php

// 1. MENGAMBIL DATA FABRIC
include "data.php";

// 2. MENGAMBIL PILIHAN PENGGUNA
$type = strtolower(trim($_GET["type"] ?? "cotton"));

// 3. CONDITIONAL
if (isset($fabrics[$type])) {
    $fabric = $fabrics[$type];
} else {
    $fabric = null;
}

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

        <?php if ($fabric !== null) { ?>

            <h2><?= htmlspecialchars($fabric["name"]) ?></h2>

            <p class="detail-subtitle">
                Learn how to take care of your <?= htmlspecialchars($fabric["name"]) ?> clothes.
            </p>

            <section class="detail-card">
                <h3>About <?= htmlspecialchars($fabric["name"]) ?></h3>
                <p><?= htmlspecialchars($fabric["description"]) ?></p>
            </section>

            <section class="detail-card">
                <h3>Fabric Characteristics</h3>
                <ul>
                    <?php foreach ($fabric["characteristics"] as $item) { ?>
                        <li><?= htmlspecialchars($item) ?></li>
                    <?php } ?>
                </ul>
            </section>

            <section class="detail-card">
                <h3>Washing Guide</h3>
                <p><?= htmlspecialchars($fabric["washing"]) ?></p>
            </section>

            <section class="detail-card">
                <h3>Drying Guide</h3>
                <p><?= htmlspecialchars($fabric["drying"]) ?></p>
            </section>

            <section class="detail-card">
                <h3>Ironing Guide</h3>
                <p><?= htmlspecialchars($fabric["ironing"]) ?></p>
            </section>

        <?php } else { ?>

            <h2>Fabric Not Found</h2>
            <p>Maaf, informasi bahan pakaian yang kamu cari belum tersedia.</p>

        <?php } ?>

    </main>

</body>
</html>
