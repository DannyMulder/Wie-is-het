<?php
function RatioCalc(): float
{
    $totaal = $_SESSION["wins"] + $_SESSION["losses"];
    if ($totaal != 0){
        return ($_SESSION["wins"] / $totaal) * 100;
    }
    return 50;
}

function AccuracyCalc(): void
{
    $aantal = 0;
    $acc = $_SESSION["accuracy"];
    if ($acc >= 90) $aantal = 5;
    else if ($acc >= 75) $aantal = 4;
    else if ($acc >= 50) $aantal = 3;
    else if ($acc >= 25) $aantal = 2;
    else if ($acc >= 1) $aantal = 1;

    for ($i = 1; $i <= $aantal; $i++){
        echo "⭐";
    }
}