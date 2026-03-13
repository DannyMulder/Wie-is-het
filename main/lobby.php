<?php
session_start();
require_once __DIR__ . '/../includes/load_data.php';
include "sessionData.php";

$characterDataSet = Load_Data();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Speler kiezen</title>
    <link rel="stylesheet" href="../css/lobby.css">
</head>
<body>
<div class="main">
    <div class="title c"><h1>Welcome to: Guess Who</h1></div>
    <?php
    foreach ($characterDataSet as $naam => $data) {
        if ($naam != "_feature_order") {
            echo "
                <div class='card-box c'>
                    <img id='$naam' class='card-img' src='../images/$naam.png'>
                </div>
                ";
        }
    }
    ?>
</div>
<div class="fixed-bottom">You are playing against a bot!</div>
</body>
<script>
    function startGame(name) {
        window.location.href = "MainGame.php?person=" + encodeURIComponent(name)
    }

    let Persons = [
        "Alex", "Alfred", "Anita", "Anne",
        "Bernard", "Bill", "Charles", "Claire",
        "David", "Eric", "Frans", "George",
        "Herman", "Joe", "Maria", "Max",
        "Paul", "Peter", "Philip", "Richard",
        "Robert", "Sam", "Susan", "Tom"
    ]

    Persons.forEach(function (person) {
        document.getElementById(person).addEventListener("click", function () {
            startGame(person)
        })
    })
</script>
</html>
