
<?php
include "connection.php";

$Query = "SELECT
            Devices.name,
            Devices.number_serie,
            Devices.status,
            location.NAME AS location_name
        FROM Devices
        INNER JOIN location
        ON Devices.location_id = location.ID";

$result = mysqli_query($con, $Query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des équipements</title>
</head>

<body>

<div class="container">

    <h1>Liste des équipements</h1>

   <table border="1">

    <tr>
        <th>Nom</th>
        <th>Numéro de série</th>
        <th>État</th>
        <th>Lieu_id</th>
    </tr>

    <?
    while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <tr>
            <td><?= $row["name"] ?></td>
            <td><?= $row["number_serie"] ?></td>
            <td><?= $row["status"] ?></td>
            <td><?= $row["location_name"] ?></td>
        </tr>

    <?
    }
    ?>

</table>

</div>

</body>
</html>

</body>
</html>

