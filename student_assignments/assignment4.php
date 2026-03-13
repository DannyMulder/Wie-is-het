<?php
    require_once __DIR__ . '/../includes/load_data.php';
    $characterDataset = load_data();

    foreach ($characterDataset as $naam => $data){
        if ($naam != "_feature_order"){
            $d = $data["features"];
            if ($d["man"] && $d["bald"] && $d["glasses"])
                echo "$naam: Voldoet aan de eisen";
        }

    }

    // Opdracht 4: Toon alle personages die een man zijn, kaal zijn en een bril hebben.
    // Tip: Combineer meerdere voorwaarden in je if-statement.