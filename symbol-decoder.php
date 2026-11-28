
<?php
include "data.php";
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

        <?php foreach ($careSymbols as $category) { ?>

            <section class="symbol-section">

                <h2><?= htmlspecialchars($category["category"]) ?></h2>

                <div class="fabric-container">

                    <?php foreach ($category["symbols"] as $item) { ?>

                        <div class="fabric-card">

                            <?php if (!empty($item["image"])) { ?>
                                <img
                                    src="<?= htmlspecialchars($item["image"]) ?>"
                                    alt="<?= htmlspecialchars($item["symbol"]) ?>"
                                    class="symbol-image"
                                >
                            <?php } ?>

                            <h3><?= htmlspecialchars($item["symbol"]) ?></h3>

                            <p>
                                <strong>
                                    <?= htmlspecialchars($item["meaning"]) ?>
                                </strong>
                            </p>

                            <p>
                                <?= htmlspecialchars($item["description"]) ?>
                            </p>

                        </div>

                    <?php } ?>

                </div>

            </section>

        <?php } ?>

    </main>

</body>
</html>