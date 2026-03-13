<?php
    require_once __DIR__ . '/../includes/load_data.php';
    $characterDataset = load_data();

    // Opdracht 5: Toon alle personages met hun afbeelding.
    // Tip: De images staan in de map '../images/' en hebben de naam van het personage + '.png'.
    // Gebruik HTML om de lijst en images weer te geven.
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
    foreach ($characterDataset as $naam => $data) {
        if ($naam != "_feature_order")
        echo "<img src='../images/$naam.png'>";
    }
?>

</body>
</html>