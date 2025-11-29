<?php
require_once "../classes/FlyingPokemon.php";
require_once "../classes/TrainingSession.php";

$poke = new FlyingPokemon();
$data = $poke->getData();
$result = "";

$levelBefore = $data["level"];
$hpBefore = $data["hp"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trainingType = $_POST["jenis"];
    $intensity = intval($_POST["intensitas"]);

    $poke->train($intensity, $trainingType);

    $result = $poke->specialMove();

    TrainingSession::save([
        "trainingType" => $trainingType,
        "intensity" => $intensity,
        "levelBefore" => $levelBefore,
        "levelAfter" => $poke->getData()["level"],
        "hpBefore" => $hpBefore,
        "hpAfter" => $poke->getData()["hp"],
        "time" => date("Y-m-d H:i:s")
    ]);
}

$data = $poke->getData();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan Pokémon</title>
    <style>
        body {
            font-family: 'Trebuchet MS';
            background: linear-gradient(135deg,#3b4cca, #ffcb05);
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 15px;
            border: 5px solid #ffcb05;
        }
        .btn {
            background: #3b4cca;
            padding: 12px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
        }
        .result {
            background: #ffcb05;
            padding: 15px;
            margin-top: 20px;
            border-radius: 10px;
            border: 3px solid #3b4cca;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Latihan Spearow</h2>

    <form method="POST">
        Jenis Latihan:<br>
        <select name="jenis" required>
            <option value="Attack">Attack</option>
            <option value="Defense">Defense</option>
            <option value="Speed">Speed</option>
        </select><br><br>

        Intensitas:<br>
        <input type="number" name="intensitas" required><br><br>

        <button class="btn">Mulai Latihan</button>
    </form>

    <?php if ($result): ?>
        <div class="result">
            <b>Hasil Pelatihan:</b><br>
            Level: <?= $levelBefore ?> → <?= $data["level"] ?><br>
            HP: <?= $hpBefore ?> → <?= $data["hp"] ?><br><br>
            <?= $result ?>
        </div>
    <?php endif; ?>

    <br>
    <a href="index.php" class="btn">Kembali</a>
    <a href="history.php" class="btn">Riwayat</a>
</div>

</body>
</html>
