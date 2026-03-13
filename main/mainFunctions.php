<?php
function GameCheck(): void
{
    if ($_SESSION["gameEnded"][0]) {
        if ($_SESSION["gameEnded"][1] === "You") $_SESSION["wins"]++; else $_SESSION["losses"]++;
        header("Location: ../main/results.php?winner=" . $_SESSION["gameEnded"][1]);
        exit;
    }
}

function UpdateGuesses(): void
{
    $_SESSION["playerGuesses"] = [];
    foreach ($_SESSION["playerDataset"] as $naam => $data) {
        $_SESSION["playerGuesses"][] = $naam;
    }
}

function Question(string $question): string
{
    $_SESSION["guesses"]++;
    $_SESSION["history"][] = [date("H:i:s"), "You: ", $question];
    foreach ($_SESSION["allData"][$_SESSION["personBot"]]["characteristics"] as $data) {
        if ($data === $question) {
            return "Yes: " . $question . " is true!";
        }
    }
    return "No: " . $question . " is not true!";
}

function Guess(string $question): string
{
    $_SESSION["guesses"]++;
    $_SESSION["history"][] = [date("H:i:s"), "You: ", $question];
    $chosenPerson = $_SESSION["personBot"];

    if ($question === $chosenPerson) {
        $_SESSION["gameEnded"] = [true, "You"];
        return "";
    } else {
        unset($_SESSION["playerDataset"][$question]);
        $_SESSION["accuracy"] -= 8;
        return "No! " . $question . " was not the person!";
    }
}


function Filter(string $question): void
{
    $chosenPerson = $_SESSION["allData"][$_SESSION["personBot"]];
    $savedCount = count($_SESSION["playerDataset"]);

    foreach ($_SESSION["playerDataset"] as $naam => $data) {
        if ($data["features"][$question] !== $chosenPerson["features"][$question]) {
            unset($_SESSION["playerDataset"][$naam]);
        }
    }

    if (count($_SESSION["playerDataset"]) === $savedCount) {
        $_SESSION["accuracy"] -= 11;
    }
}

function RemoveQuestion(string $question, array $array): array
{
    $index = array_search($question, $array, true);
    if ($index !== false) {
        unset($array[$index]);
        $array = array_values($array);
    }
    return $array;
}

$chosenPerson = $_SESSION["allData"][$_SESSION["personPlayer"]];;
function Bot(): void
{
    global $chosenPerson;

    [$randomQuestion, $specific] = BotQuestion();
    $_SESSION["history"][] = [date("H:i:s"), "Bot: ", $randomQuestion];

    if ($specific) { // op persoon
        if ($randomQuestion === $_SESSION["personPlayer"]) {
            $_SESSION["gameEnded"] = [true, "Bot"];
            $_SESSION["accuracy"] -= 25;
        } else unset($_SESSION["botDataset"][$randomQuestion]);
    } else { // op uiterlijk
        foreach ($_SESSION["botDataset"] as $naam => $data) {
            if ($data["features"][$randomQuestion] !== $chosenPerson["features"][$randomQuestion]) {
                unset($_SESSION["botDataset"][$naam]);
            }
        }
    }
}

function BotQuestion(): array
{
    if ($_SESSION["state"] === "gender") {
        SexFilter();
        $a = ["man", "woman"];
        return [$a[rand(0, 1)], false];
    } else if ($_SESSION["state"] === "woman") {
        return [RandomPerson(), true];
    } else if ($_SESSION["state"] === "man") {
        [$bool, $hair] = HairFilter();

        if ($bool) {
            $_SESSION["state"] = "guessing";
            return [RandomPerson(), true];
        } else return [$hair, false];
    } else {
        return [RandomPerson(), true];
    }
}

function SexFilter(): void
{
    if ($_SESSION["allData"][$_SESSION["personPlayer"]]["characteristics"][0] === "man") {
        $_SESSION["state"] = "man";
    } else $_SESSION["state"] = "woman";
}

function HairFilter(): array
{
    $hair = [];
    foreach ($_SESSION["botDataset"] as $naam => $data) {
        foreach ($data["features"] as $feature => $value) {
            if (str_ends_with($feature, "hair") && $value === 1 or str_starts_with($feature, "bald") && $value === 1) {
                $hair[] = $feature;
            }
        }
    }
    $hair = array_unique($hair); // return het aantal unieke hair types
    $randomHair = $hair[array_rand($hair)];
    return [count($hair) === 1, $randomHair];
}

function RandomPerson(): int|string
{
    $keys = array_keys($_SESSION["botDataset"]);
    return $keys[array_rand($keys)];
}