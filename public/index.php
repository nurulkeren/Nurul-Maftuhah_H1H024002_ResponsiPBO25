<?php 
require_once "../classes/FlyingPokemon.php";

$poke = new FlyingPokemon();
$data = $poke->getData();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PokéCare - Beranda</title>

    <style>
        body {
            margin: 0;
            background: linear-gradient(135deg, #ffcb05, #3b4cca);
            font-family: 'Trebuchet MS';
        }
        .header {
            background: #ff3131;
            padding: 20px;
            color: white;
            text-align: center;
            font-size: 32px;
            font-weight: bold;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 20px;
            border: 5px solid #3b4cca;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .pokemon-img {
            width: 180px;
            display: block;
            margin: auto;
        }
        .title {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #3b4cca;
        }
        .info-card {
            background: #ffcb05;
            padding: 20px;
            border-radius: 15px;
            border: 3px solid #3b4cca;
            font-size: 18px;
            margin-top: 20px;
        }
        .btn {
            background: #3b4cca;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 18px;
            margin: 10px;
            display: inline-block;
        }
        .btn:hover {
            background: #1f2a87;
        }
        .btn-group {
            text-align: center;
            margin-top: 25px;
        }
    </style>
</head>
<body>

<div class="header">PokéCare Research & Training Center</div>

<div class="container">

    <img class="pokemon-img" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/21.png">

    <div class="title"><?= $data["name"] ?></div>

    <div class="info-card">
        <b>Type:</b> <?= $data["type"] ?><br>
        <b>Level:</b> <?= $data["level"] ?><br>
        <b>HP:</b> <?= $data["hp"] ?><br>
        <b>Special Move:</b> <?= $data["specialMove"] ?>
    </div>

    <div class="btn-group">
        <a href="train.php" class="btn">Mulai Latihan</a>
        <a href="history.php" class="btn">Riwayat Latihan</a>
    </div>
</div>

</body>
</html>
