<?php
    require_once __DIR__ . '/../includes/load_data.php';
    $characterDataset = load_data();

    // Opdracht 2: Kies één personage en toon al zijn/haar kenmerken (features).
    // Tip: Haal eerst de features op en loop er doorheen.
    // Toon per feature of het 'JA' (true) of 'NEE' (false) is.

$features = $characterDataset["Alex"]["features"];
$order = $characterDataset["_feature_order"];

foreach ($order as $featureName) {
    $bool = $features[$featureName] == 1 ? "JA" : "NEE";
    echo $featureName . ": " . $bool . "<br>";
}
