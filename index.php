<?php
include "data.php";

// MODUL 1: ARRAY
// Mengambil nama bahan pakaian dari data.php.
$fabrics = json_encode(array_column($fabrics, "name"), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClothCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- GUI: NAVBAR -->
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
    <!-- GUI: HERO SECTION -->
    <section class="hero">
        <h2>Take Better Care of Your Clothes</h2>
        <p>
            Discover your fabric, understand its needs,
            and keep your clothes in their best condition.
        </p>

        <div class="search-container">
            <form action="fabric.php" method="GET" class="search-box">
                <input type="text" name="type"
                    placeholder="Search fabric, e.g. Cotton, Denim..."
                    autocomplete="off" required>
                <button type="submit">Search</button>
            </form>
            <div id="suggestions"></div>
        </div>
    </section>

    <!-- GUI: FABRIC CATEGORIES -->
    <section class="fabric-section" id="fabric-section">
        <h2>Explore Fabric Types</h2>
        <p class="fabric-description">
            Discover different fabrics and learn how to take care of them.
        </p>

        <div class="fabric-container">
            <a href="fabric.php?type=cotton" class="fabric-card">
                <h3>Cotton</h3>
                <p>Soft, breathable, and comfortable for everyday clothing.</p>
            </a>

            <a href="fabric.php?type=denim" class="fabric-card">
                <h3>Denim</h3>
                <p>Strong and durable fabric commonly used for jeans.</p>
            </a>

            <a href="fabric.php?type=wool" class="fabric-card">
                <h3>Wool</h3>
                <p>Warm fabric that needs gentle washing and special care.</p>
            </a>

            <a href="fabric.php?type=silk" class="fabric-card">
                <h3>Silk</h3>
                <p>Smooth and delicate fabric that requires careful handling.</p>
            </a>
        </div>
    </section>
</main>

<script>

// MODUL 1: VARIABEL DAN ARRAY
const fabrics = <?= $fabrics ?>;
const searchInput = document.querySelector('input[name="type"]');
const suggestions = document.getElementById("suggestions");

// MODUL 3: CONDITIONAL, LOOP, DAN ARRAY METHOD
searchInput.addEventListener("input", function() {
    const keyword = this.value.toLowerCase();
    const results = keyword
        ? fabrics.filter(fabric => fabric.toLowerCase().includes(keyword))
        : [];

    suggestions.innerHTML = "";

    results.forEach(fabric => {
        const option = document.createElement("div");
        option.textContent = fabric;
        option.classList.add("suggestion-item");

        option.addEventListener("click", function() {
            searchInput.value = fabric;
            window.location.href = "fabric.php?type=" + fabric.toLowerCase();
        });

        suggestions.appendChild(option);
    });
});
</script>

</body>
</html>