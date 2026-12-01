<?php

// CLOTHCARE - STAIN GUIDE
// Mengambil data bahan dan noda.
require_once "data.php";

// MODUL 4: FUNCTION
// Function dengan return value.
// Mengamankan teks sebelum ditampilkan ke HTML.
function escapeStainHTML(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// MODUL 1: VARIABEL
// Mengambil pilihan noda dan bahan dari URL.
$selectedStain = strtolower(trim($_GET["stain"] ?? ""));
$selectedFabric = strtolower(trim($_GET["fabric"] ?? ""));

// MODUL 2: PERCABANGAN
// Menyiapkan variabel hasil penanganan noda.
$treatment = null;

// Memeriksa apakah pilihan noda dan bahan tersedia.
if (
    isset($stains[$selectedStain]) &&
    isset($fabrics[$selectedFabric]) &&
    isset($stains[$selectedStain]["treatment"][$selectedFabric])
) {
    $treatment = $stains[$selectedStain]["treatment"][$selectedFabric];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stain Guide - ClothCare</title>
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

    <main>

        <h2>Stain Guide</h2>
        <p>Find the right way to treat stains based on your fabric type.</p>

        <form method="GET" action="stain-guide.php">

            <label for="stain">Choose Stain Type:</label>

            <select name="stain" id="stain">
                <option value="">Select a stain</option>

                <?php

                // MODUL 3: PERULANGAN
                // Menampilkan seluruh pilihan noda.
                foreach ($stains as $key => $item) {
                ?>

                    <option value="<?= escapeStainHTML($key) ?>"
                        <?= ($selectedStain === $key) ? "selected" : "" ?>>
                        <?= escapeStainHTML($item["name"]) ?>
                    </option>

                <?php } ?>

            </select>

            <label for="fabric">Choose Fabric Type:</label>

            <select name="fabric" id="fabric">
                <option value="">Select a fabric</option>

                <?php

                // MODUL 3: PERULANGAN
                // Menampilkan seluruh pilihan bahan.
                foreach ($fabrics as $key => $item) {
                ?>

                    <option value="<?= escapeStainHTML($key) ?>"
                        <?= ($selectedFabric === $key) ? "selected" : "" ?>>
                        <?= escapeStainHTML($item["name"]) ?>
                    </option>

                <?php } ?>

            </select>

            <button type="submit">Find Treatment</button>

        </form>


        <?php
        
        // MODUL 2: PERCABANGAN
        // Menampilkan hasil jika kombinasi pilihan tersedia.
        if ($treatment !== null) {
        ?>

            <div class="treatment-result">

                <h3>
                    <?= escapeStainHTML($stains[$selectedStain]["name"]) ?>
                    Stain on
                    <?= escapeStainHTML($fabrics[$selectedFabric]["name"]) ?>
                </h3>

                <p>
                    <?= escapeStainHTML($stains[$selectedStain]["description"]) ?>
                </p>

                <h4>Recommended Treatment</h4>

                <p>
                    <?= escapeStainHTML($treatment) ?>
                </p>

            </div>

        <?php } elseif ($selectedStain !== "" || $selectedFabric !== "") { ?>

            <p>Please select a valid stain and fabric type.</p>

        <?php } ?>

    </main>

</body>
</html>