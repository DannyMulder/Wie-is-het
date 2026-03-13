<?php
    require_once __DIR__ . '/../includes/load_data.php';
    $characterDataset = load_data();

    // Opdracht 6: Kies een willekeurig personage en toon zijn/haar afbeelding.
    // Tip: Gebruik de array_rand() functie om een willekeurige key uit de array te halen.
?>
    <!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Guess Who</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php
    $randomPersoon = null;
    do {
        $randomPersoon = array_rand($characterDataset);
    } while ($randomPersoon == "_feature_order");

    echo "<img src='../images/$randomPersoon.png'>";
?>

</body>
</html>