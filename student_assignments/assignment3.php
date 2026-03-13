<?php
    require_once __DIR__ . '/../includes/load_data.php';
    $characterDataset = load_data();

    foreach ($characterDataset as $naam => $data){
        if ($naam != "_feature_order")
            if ($data["features"]["woman"] === true)
                echo "$naam: is a woman<br>";
    }

    // Opdracht 3: Toon alle personages die een vrouw zijn.
    // Tip: Loop door alle personages en controleer de 'woman' feature.