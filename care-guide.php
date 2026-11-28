<?php
include "data.php";

$type = strtolower(trim($_GET["fabric"] ?? ""));

if (isset($fabrics[$type])) {
    $selectedFabric = $fabrics[$type];
} else {
    $selectedFabric = null;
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

        <form action="care-guide.php" method="GET">

            <label for="fabric">Choose Fabric Type:</label>

            <select name="fabric" id="fabric">
                <option value="">Select a fabric</option>

                <?php foreach ($fabrics as $key => $item) { ?>
                    <option value="<?= htmlspecialchars($key) ?>"
                        <?= ($type === $key) ? "selected" : "" ?>>
                        <?= htmlspecialchars($item["name"]) ?>
                    </option>
                <?php } ?>

            </select>

            <button type="submit">Show Guide</button>

        </form>

        <?php if ($selectedFabric !== null) { ?>

            <h2><?= htmlspecialchars($selectedFabric["name"]) ?> Care Guide</h2>

            <div class="fabric-container">

                <div class="fabric-card">
                    <h3>Washing Guide</h3>
                    <p><?= htmlspecialchars($selectedFabric["washing"]) ?></p>
                </div>

                <div class="fabric-card">
                    <h3>Drying Guide</h3>
                    <p><?= htmlspecialchars($selectedFabric["drying"]) ?></p>
                </div>

                <div class="fabric-card">
                    <h3>Ironing Guide</h3>
                    <p><?= htmlspecialchars($selectedFabric["ironing"]) ?></p>
                </div>

            </div>

        <?php } else { ?>

            <div class="fabric-container">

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