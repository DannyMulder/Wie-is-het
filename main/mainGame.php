<?php
session_start();
if (isset($_GET["person"])) {
    $_SESSION["personPlayer"] = $_GET["person"];
    header("Location: ../main/mainGame.php");
    exit;
}
$question = $_POST["question"] ?? null;
$guess = $_POST["guess"] ?? null;
include "mainFunctions.php";

if (in_array($question, $_SESSION["playerQuestions"])) {
    Filter($question);
    $message = Question($question);
    $_SESSION["playerQuestions"] = RemoveQuestion($question, $_SESSION["playerQuestions"]);
    GameCheck();

    Bot();
    GameCheck();
} else if (in_array($guess, $_SESSION["playerGuesses"])) {
    $message = Guess($guess);
    $_SESSION["playerGuesses"] = RemoveQuestion($guess, $_SESSION["playerGuesses"]);
    GameCheck();

    Bot();
    GameCheck();
}
UpdateGuesses();

$secretData = $_SESSION["allData"][$_SESSION["personBot"]];
$chosenPersonName = $_SESSION["personPlayer"];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Guess Who – Board Game</title>
    <link rel="stylesheet" href="../css/mainGame.css">
</head>
<body>
<div class="main grid">
    <div class="c text" style="font-size: 2rem;"><h1>Guess Who</h1></div>
    <div>
        <div class="people-display b">
            <div class="people-display-title b c text">Remaining people:</div>
            <?php
            foreach ($_SESSION["playerDataset"] as $naam => $data) {
                echo "
                <div class='card-box c'>
                    <img id='$naam' class='card-img' src='../images/$naam.png'>
                </div>
                ";
            }
            ?>
        </div>
        <div class="input-display">
            <form method="post">
                <div class="input-box b">
                    <div>
                        <select id="a" class="input-bubbles b" onclick="clearB()" name="question">
                            <option value="">-- Choose a question --</option>
                            <?php foreach ($_SESSION["playerQuestions"] as $feature) : ?>
                                <option value="<?= $feature ?>"><?= $feature ?></option>
                            <?php endforeach; ?>
                        </select>

                        <select id="b" class="input-bubbles b c" onclick="clearA()" name="guess">
                            <option value="">-- Choose a person --</option>
                            <?php foreach ($_SESSION["playerGuesses"] as $naam) : ?>
                                <?php if ($naam === "_feature_order") continue; ?>
                                <option value="<?= $naam ?>"><?= $naam ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button class="input-button b" type="submit">Submit your answer</button>
                </div>
            </form>


            <div class="result-box result-box-text b c">
                <div>Messages:</div>
                <?= $message ?? "" ?>
            </div>
        </div>
    </div>
</div>

</body>
<script>
    function clearA() {
        document.getElementById("a").value = "";
    }

    function clearB() {
        document.getElementById("b").value = "";
    }
</script>

</html>