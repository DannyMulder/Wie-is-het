<?php

$_SESSION["allData"] = Load_Data();
$_SESSION["playerDataset"] = Load_Data();
unset($_SESSION["playerDataset"]["_feature_order"]);
$_SESSION["botDataset"] = Load_Data();
unset($_SESSION["botDataset"]["_feature_order"]);

$names = array_keys($_SESSION["allData"]);
$_SESSION["personBot"] = $names[rand(1, 24)];

$_SESSION["state"] = "gender";

$_SESSION["botQuestions"] = $_SESSION["allData"]["_feature_order"];
$_SESSION["playerQuestions"] = $_SESSION["allData"]["_feature_order"];
$_SESSION["playerGuesses"] = [];
foreach ($_SESSION["allData"] as $naam => $data){
    if ($naam === "_feature_order") continue;
    $_SESSION["playerGuesses"][] = $naam;
}

if (!isset($_SESSION["wins"])){
    $_SESSION["wins"] = 0;
    $_SESSION["losses"] = 0;
}
$_SESSION["accuracy"] = 100;
$_SESSION["guesses"] = 0;
$_SESSION["gameEnded"] = [false, ""];
$_SESSION["history"] = [];