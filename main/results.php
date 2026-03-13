<?php
session_start();
require_once __DIR__ . '/../includes/load_data.php';
include "resultsFunctions.php";
if ($_SESSION["accuracy"] <= 0) $_SESSION["accuracy"] = 0;
$winsPer = (int)RatioCalc();
if (isset($_GET["winner"])) {
    $_SESSION["winner"] = "{$_GET["winner"]} Won!";
    Header("Location: ../main/results.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultaten</title>
    <link rel="stylesheet" href="../css/results.css">
</head>
<style>
    .ratio-Circle-BG {
        background: conic-gradient(
                darkred 0% calc(<?php echo $winsPer?> * 1%),
                black calc(<?php echo $winsPer?> * 1%) 100%
        );
        color: white;
    }
</style>
<body>

<div class="main">
    <div class="title cool-Border c">
        <div class="c"><h1><?= $_SESSION["winner"] ?></h1></div>
        <div><img class="b" style="height: 50px" src="../images/History.jpg" onclick="Hide()"></div>
    </div>
    <div style="padding: 20px">
        <div class="box grid cool-Border b">
            <div class="ratio-Circle ratio-Circle-BG c">
                Win%: <?= $winsPer ?>%
            </div>
            <div class="InfoSide">
                <div class="text c">Wins: <?= $_SESSION["wins"] ?></div>
                <div class="text c">Losses: <?= $_SESSION["losses"] ?></div>
            </div>
        </div>

        <div class="box accuracy cool-Border b">
            <div style="font-size: 3rem"><?php AccuracyCalc() ?></div>
            <div class="text c"><?= $_SESSION["accuracy"] ?>% accuracy</div>
        </div>

        <div class="box cool-Border b c">
            <div class="text">Total guesses: <?= $_SESSION["guesses"] ?></div>
        </div>

        <div class="box-img img-grid cool-Border b">
            <div class="text c">Chosen by you:</div>
            <img class="b" style='height: 30vh' src='../images/<?= $_SESSION["personPlayer"] ?>.png'>
        </div>

        <div class="box-img img-grid cool-Border b">
            <div class="text c">Chosen by bot:</div>
            <img class="b" style='height: 30vh' src='../images/<?= $_SESSION["personBot"] ?>.png'>
        </div>

        <button class="button b" onclick="window.location.href='../main/lobby.php'">Return to the lobby</button>
    </div>

    <div id="history" class="popup hidden text">
        <?php $irritation = 0;
        $color = "red" ?>
        <?php foreach ($_SESSION["history"] as $key): ?>
            <?php if ($irritation++ % 2 == 0): $color = "red"; else: $color = "white"; endif; ?>
            <div style="color: <?= $color ?>"><?= "[$key[0]]" . " " . $key[1] . " " . $key[2] . "<br>" ?></div>
        <?php endforeach; ?>
    </div>

</div>
</body>
<script>
    function Hide() {
        const div = document.querySelector("#history");
        if (div.style.display === "none") {
            div.style.display = "block";
        } else {
            div.style.display = "none";
        }
    }
</script>
</html>