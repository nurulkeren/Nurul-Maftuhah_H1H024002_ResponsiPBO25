<?php
require_once "../classes/TrainingSession.php";
$history = TrainingSession::loadHistory();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Latihan</title>
    <style>
        body {
            background: linear-gradient(135deg,#ffcb05,#3b4cca);
            font-family: 'Trebuchet MS';
        }
        .container {
            background: white;
            max-width: 900px;
            margin: auto;
            padding: 25px;
            border-radius: 15px;
            border: 5px solid #3b4cca;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 2px solid #3b4cca;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #ffcb05;
        }
        .btn {
            background: #3b4cca;
            color: white;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align:center;">Riwayat Latihan Spearow</h2>

    <?php if (empty($history)): ?>
        <p>Belum ada latihan.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Jenis Latihan</th>
                <th>Intensitas</th>
                <th>Level Sebelum</th>
                <th>Level Sesudah</th>
                <th>HP Sebelum</th>
                <th>HP Sesudah</th>
                <th>Waktu</th>
            </tr>

            <?php foreach ($history as $row): ?>
                <tr>
                    <td><?= $row["trainingType"] ?></td>
                    <td><?= $row["intensity"] ?></td>
                    <td><?= $row["levelBefore"] ?></td>
                    <td><?= $row["levelAfter"] ?></td>
                    <td><?= $row["hpBefore"] ?></td>
                    <td><?= $row["hpAfter"] ?></td>
                    <td><?= $row["time"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <br>
    <a href="index.php" class="btn">Kembali</a>
</div>

</body>
</html>
