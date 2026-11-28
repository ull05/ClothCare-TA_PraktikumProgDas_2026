<?php
include "data.php";

$selectedStain = $_GET["stain"] ?? "";
$selectedFabric = $_GET["fabric"] ?? "";

$treatment = null;

if (
    isset($stains[$selectedStain]) &&
    isset($fabrics[$selectedFabric])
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

                <?php foreach ($stains as $key => $item) : ?>
                    <option value="<?= $key ?>"
                        <?= ($selectedStain === $key) ? "selected" : "" ?>>
                        <?= htmlspecialchars($item["name"]) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="fabric">Choose Fabric Type:</label>

            <select name="fabric" id="fabric">
                <option value="">Select a fabric</option>

                <?php foreach ($fabrics as $key => $item) : ?>
                    <option value="<?= $key ?>"
                        <?= ($selectedFabric === $key) ? "selected" : "" ?>>
                        <?= htmlspecialchars($item["name"]) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button type="submit">Find Treatment</button>

        </form>

        <?php if ($treatment !== null) : ?>

            <div class="treatment-result">

                <h3>
                    <?= htmlspecialchars($stains[$selectedStain]["name"]) ?>
                    Stain on
                    <?= htmlspecialchars($fabrics[$selectedFabric]["name"]) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($stains[$selectedStain]["description"]) ?>
                </p>

                <h4>Recommended Treatment</h4>

                <p>
                    <?= htmlspecialchars($treatment) ?>
                </p>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>