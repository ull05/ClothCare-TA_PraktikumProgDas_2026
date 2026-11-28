<?php
include "data.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Washing Challenge - ClothCare</title>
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

    <main class="washing-page">

        <h2>Washing Challenge</h2>
        <p>
            Learn how to wash your clothes correctly
            based on their care labels!
        </p>

        <section class="washing-room">

            <h3>Laundry Room</h3>

            <div class="washing-area">

                <div class="laundry-basket">
                    <h4>Available Clothes</h4>

                    <div class="basket-content">

                        <div class="clothing-list">

                            <div class="clothing-item" id="cotton" draggable="true">
                                <img src="images/washing/simulator/cotton-shirt.png" alt="Cotton T-Shirt">
                                <h5>Cotton T-Shirt</h5>

                                <img src="images/washing/machine-wash.png"
                                    alt="Machine Wash"
                                    class="care-label">
                            </div>

                            <div class="clothing-item" id="denim" draggable="true">
                                <img src="images/washing/simulator/denim-jeans.png" alt="Denim Jeans">
                                <h5>Denim Jeans</h5>

                                <img src="images/washing/machine-wash.png"
                                    alt="Machine Wash"
                                    class="care-label">
                            </div>

                            <div class="clothing-item" id="silk" draggable="true">
                                <img src="images/washing/simulator/silk-blouse.png" alt="Silk Blouse">
                                <h5>Silk Blouse</h5>

                                <img src="images/washing/hand-wash.png"
                                    alt="Hand Wash"
                                    class="care-label">
                            </div>

                            <div class="clothing-item" id="wool" draggable="true">
                                <img src="images/washing/simulator/wool-hat.png" alt="Wool Hat">
                                <h5>Wool Hat</h5>

                                <img src="images/washing/hand-wash.png"
                                    alt="Hand Wash"
                                    class="care-label">
                            </div>

                        </div>

                    </div>
                </div>

                <div class="washing-machine">
                    <h4>Washing Machine</h4>

                    <div class="machine-body">

                        <img
                            src="images/washing/simulator/washing-machine.png"
                            alt="Washing Machine"
                            class="machine-image"
                        >

                        <div class="machine-load" id="machine-load">
                            Drop clothes here
                        </div>

                        <img
                            src="images/washing/simulator/door.png"
                            alt="Machine Door"
                            class="machine-door"
                            id="machine-door"
                        >

                    </div>

                    <p id="machine-status">Machine Status: Ready</p>
                    <p id="door-status">Door: Closed</p>

                    <button id="start-washing">Start Washing</button>

                    <div id="wash-result"></div>
                </div>

            </div>

        </section>

    </main>


<script>
const clothes = document.querySelectorAll(".clothing-item");

const machine = document.querySelector(".machine-load");
const door = document.querySelector(".machine-door");

const machineStatus = document.getElementById("machine-status");
const doorStatus = document.getElementById("door-status");

let doorOpen = false;

// Membuka dan menutup pintu mesin
door.addEventListener("click", function() {

    doorOpen = !doorOpen;

    this.classList.toggle("open", doorOpen);

    if (doorOpen) {
        doorStatus.textContent = "Door: Open";
    } else {
        doorStatus.textContent = "Door: Closed";
    }

});

// Ketika pakaian mulai ditarik
clothes.forEach(cloth => {

    cloth.addEventListener("dragstart", function(event) {

        event.dataTransfer.setData("text/plain", this.id);

    });

});

// Mengizinkan pakaian dijatuhkan
machine.addEventListener("dragover", function(event) {

    if (!doorOpen) return;

    event.preventDefault();
    this.classList.add("drag-over");

});

// Menghilangkan efek drag
machine.addEventListener("dragleave", function() {

    this.classList.remove("drag-over");

});

// Memasukkan pakaian ke mesin
machine.addEventListener("drop", function(event) {

    event.preventDefault();

    this.classList.remove("drag-over");

    if (!doorOpen) {
        return;
    }

    const clothId = event.dataTransfer.getData("text/plain");

    const selectedCloth = document.getElementById(clothId);

    if (
        selectedCloth &&
        selectedCloth.parentElement !== machine
    ) {

        machine.appendChild(selectedCloth);

        machineStatus.textContent = "Machine Status: Loading";

    }

});

// Menjalankan simulasi pencucian
const startButton = document.getElementById("start-washing");
const washResult = document.getElementById("wash-result");

startButton.addEventListener("click", function() {

    const loadedClothes = machine.querySelectorAll(".clothing-item");

    if (loadedClothes.length === 0) {
        washResult.textContent = "Please add clothes first!";
        return;
    }

    if (doorOpen) {
        washResult.textContent = "Please close the machine door first!";
        return;
    }

    let damagedClothes = [];

    loadedClothes.forEach(cloth => {

        if (cloth.id === "silk" || cloth.id === "wool") {
            damagedClothes.push(cloth.querySelector("h5").textContent);
        }

    });

    if (damagedClothes.length > 0) {

        machineStatus.textContent = "Machine Status: Completed";

        washResult.textContent =
            "Some clothes were damaged: " + damagedClothes.join(", ");

    } else {

        machineStatus.textContent = "Machine Status: Completed";

        washResult.textContent =
            "Great! All clothes were washed safely.";

    }

});
</script>
</body>
</html>