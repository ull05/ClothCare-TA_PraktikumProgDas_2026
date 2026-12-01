<?php

// CLOTHCARE - SYMBOL DECODER
// Mengambil data simbol perawatan.
require_once "data.php";

// MODUL 4: FUNCTION
// Function dengan return value.
// Mengamankan teks sebelum ditampilkan ke HTML.
function escapeSymbolHTML(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// MODUL 2: PERCABANGAN
// Memastikan data simbol tersedia.
$hasSymbols = isset($careSymbols) && !empty($careSymbols);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Symbol Decoder - ClothCare</title>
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

        <h2>Clothing Care Symbols</h2>

        <p class="detail-subtitle">
            Understand the meaning of clothing care label symbols.
        </p>

        <?php if ($hasSymbols) { ?>

            <?php

            // MODUL 3: PERULANGAN
            // Menampilkan setiap kategori simbol.
            foreach ($careSymbols as $category) {
            ?>

                <section class="symbol-section">

                    <h2><?= escapeSymbolHTML($category["category"]) ?></h2>

                    <div class="fabric-container">

                        <?php

                        // MODUL 3: PERULANGAN BERTINGKAT
                        // Menampilkan setiap simbol dalam kategori.
                        foreach ($category["symbols"] as $item) {
                        ?>

                            <div class="fabric-card">

                                <?php
                                
                                // MODUL 2: PERCABANGAN
                                // Gambar hanya ditampilkan jika tersedia.
                                if (!empty($item["image"])) {
                                ?>

                                    <img
                                        src="<?= escapeSymbolHTML($item["image"]) ?>"
                                        alt="<?= escapeSymbolHTML($item["symbol"]) ?>"
                                        class="symbol-image"
                                    >

                                <?php } ?>

                                <h3><?= escapeSymbolHTML($item["symbol"]) ?></h3>

                                <p>
                                    <strong>
                                        <?= escapeSymbolHTML($item["meaning"]) ?>
                                    </strong>
                                </p>

                                <p>
                                    <?= escapeSymbolHTML($item["description"]) ?>
                                </p>

                            </div>

                        <?php } ?>

                    </div>

                </section>

            <?php } ?>

        <?php } else { ?>

            <p>Care symbols are currently unavailable.</p>

        <?php } ?>

    </main>

</body>
</html>