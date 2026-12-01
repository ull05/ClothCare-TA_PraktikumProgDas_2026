<?php
require_once "data.php";

// MODUL 4: FUNCTION
function escapeChallengeHTML(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// MODUL 5 & 6: CLASS, OBJECT, CONSTRUCTOR, INHERITANCE,
// ENCAPSULATION, GETTER, SETTER, ABSTRACTION, POLYMORPHISM
abstract class FabricCare {
    private string $fabricName;
    private string $washingMethod;

    // CONSTRUCTOR: mengisi nilai awal object.
    public function __construct(string $fabricName, string $washingMethod) {
        $this->setFabricName($fabricName);
        $this->setWashingMethod($washingMethod);
    }

    // GETTER
    public function getFabricName(): string {
        return $this->fabricName;
    }

    public function getWashingMethod(): string {
        return $this->washingMethod;
    }

    // SETTER
    public function setFabricName(string $name): void {
        $this->fabricName = trim($name);
    }

    public function setWashingMethod(string $method): void {
        $this->washingMethod = trim($method);
    }

    // ABSTRACTION: wajib diimplementasikan class turunan.
    abstract public function getWashingAdvice(): string;
}

// INHERITANCE & POLYMORPHISM
class MachineWashCare extends FabricCare {
    public function getWashingAdvice(): string {
        return "Machine Wash";
    }
}

class HandWashCare extends FabricCare {
    public function getWashingAdvice(): string {
        return "Hand Wash";
    }
}

// MODUL 1: ARRAY DAN OBJECT
$clothesData = [
    [
        "id" => "cotton",
        "name" => "Cotton T-Shirt",
        "image" => "images/washing/simulator/cotton-shirt.png",
        "care" => new MachineWashCare("Cotton", "machine")
    ],
    [
        "id" => "denim",
        "name" => "Denim Jeans",
        "image" => "images/washing/simulator/denim-jeans.png",
        "care" => new MachineWashCare("Denim", "machine")
    ],
    [
        "id" => "silk",
        "name" => "Silk Blouse",
        "image" => "images/washing/simulator/silk-blouse.png",
        "care" => new HandWashCare("Silk", "hand")
    ],
    [
        "id" => "wool",
        "name" => "Wool Hat",
        "image" => "images/washing/simulator/wool-hat.png",
        "care" => new HandWashCare("Wool", "hand")
    ]
];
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
    <p>Learn how to wash your clothes correctly based on their care labels!</p>

    <section class="washing-room">
        <h3>Laundry Room</h3>

        <div class="washing-area">
            <div class="laundry-basket">
                <h4>Available Clothes</h4>
                <div class="basket-content">
                    <div class="clothing-list">

                        <?php foreach ($clothesData as $cloth):
                            $care = $cloth["care"];
                            $careLabelImage = $care->getWashingMethod() === "machine"
                                ? "images/washing/machine-wash.png"
                                : "images/washing/hand-wash.png";
                        ?>
                            <div
                                class="clothing-item"
                                id="<?= escapeChallengeHTML($cloth["id"]) ?>"
                                draggable="true"
                                data-wash-method="<?= escapeChallengeHTML($care->getWashingMethod()) ?>"
                                title="<?= escapeChallengeHTML($care->getWashingAdvice()) ?>"
                            >
                                <img src="<?= escapeChallengeHTML($cloth["image"]) ?>" alt="<?= escapeChallengeHTML($cloth["name"]) ?>">
                                <h5><?= escapeChallengeHTML($cloth["name"]) ?></h5>
                                <img src="<?= escapeChallengeHTML($careLabelImage) ?>" alt="<?= escapeChallengeHTML($care->getWashingAdvice()) ?>" class="care-label">
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
            </div>

            <div class="washing-machine">
                <h4>Washing Machine</h4>
                <div class="machine-body">
                    <img src="images/washing/simulator/washing-machine.png" alt="Washing Machine" class="machine-image">
                    <div class="machine-load" id="machine-load">Drop clothes here</div>
                    <img src="images/washing/simulator/door.png" alt="Machine Door" class="machine-door" id="machine-door">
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

// MODUL 4: FUNCTION
// Mengambil elemen HTML.
const clothes = document.querySelectorAll(".clothing-item");
const machine = document.querySelector(".machine-load");
const door = document.querySelector(".machine-door");
const clothingList = document.querySelector(".clothing-list");
const machineStatus = document.getElementById("machine-status");
const doorStatus = document.getElementById("door-status");
const startButton = document.getElementById("start-washing");
const washResult = document.getElementById("wash-result");

let doorOpen = false;

// MODUL 7: STACK
// Menyimpan urutan pakaian dengan prinsip LIFO.
let loadingHistory = [];

// Mengambil pakaian yang berada di dalam mesin.
function getLoadedClothes() {
    return machine.querySelectorAll(".clothing-item");
}

// Menampilkan pesan hasil pencucian.
function showWashResult(message) {
    washResult.textContent = message;
}

// Memeriksa metode pencucian pakaian.
function isMachineWashSuitable(cloth) {
    return cloth.dataset.washMethod === "machine";
}

// MEMBUKA DAN MENUTUP PINTU
door.addEventListener("click", function() {
    doorOpen = !doorOpen;
    this.classList.toggle("open", doorOpen);
    doorStatus.textContent = doorOpen ? "Door: Open" : "Door: Closed";
});

// MODUL 3: PERULANGAN
// DRAG AND DROP
clothes.forEach(cloth => {
    cloth.addEventListener("dragstart", function(event) {
        event.dataTransfer.setData("text/plain", this.id);
    });
});

// Mengizinkan pakaian dijatuhkan ketika pintu terbuka.
machine.addEventListener("dragover", function(event) {
    if (!doorOpen) return;
    event.preventDefault();
    this.classList.add("drag-over");
});

machine.addEventListener("dragleave", function() {
    this.classList.remove("drag-over");
});

// Memasukkan pakaian ke mesin.
machine.addEventListener("drop", function(event) {
    event.preventDefault();
    this.classList.remove("drag-over");
    if (!doorOpen) return;

    const clothId = event.dataTransfer.getData("text/plain");
    const selectedCloth = document.getElementById(clothId);

    if (selectedCloth && selectedCloth.parentElement !== machine) {
        machine.appendChild(selectedCloth);
        loadingHistory.push(selectedCloth);
        machineStatus.textContent = "Machine Status: Loading";
        showWashResult("");
    }
});

// MODUL 7: STACK (UNDO)
machine.addEventListener("click", function(event) {
    if (!doorOpen || loadingHistory.length === 0) return;

    const lastCloth = loadingHistory[loadingHistory.length - 1];
    const clickedCloth = event.target.closest(".clothing-item");

    if (clickedCloth && clickedCloth !== lastCloth) return;

    loadingHistory.pop();
    clothingList.appendChild(lastCloth);

    if (getLoadedClothes().length === 0) {
        machineStatus.textContent = "Machine Status: Ready";
    }

    showWashResult("Last clothing removed from the machine.");
});

// SIMULASI PENCUCIAN
startButton.addEventListener("click", function() {
    const loadedClothes = getLoadedClothes();

    // Memeriksa isi mesin dan kondisi pintu.
    if (loadedClothes.length === 0) {
        showWashResult("Please add clothes first!");
        return;
    }

    if (doorOpen) {
        showWashResult("Please close the machine door first!");
        return;
    }

    // MODUL 3: LOOP DAN CONDITIONAL
    // Mengumpulkan pakaian yang tidak cocok dicuci mesin.
    let damagedClothes = [];

    loadedClothes.forEach(cloth => {
        if (!isMachineWashSuitable(cloth)) {
            damagedClothes.push(cloth.querySelector("h5").textContent);
        }
    });

    machineStatus.textContent = "Machine Status: Completed";

    // Menampilkan hasil simulasi.
    if (damagedClothes.length > 0) {
        showWashResult("Some clothes were damaged: " + damagedClothes.join(", "));
    } else {
        showWashResult("Great! All clothes were washed safely.");
    }
});
</script>

</body>
</html>