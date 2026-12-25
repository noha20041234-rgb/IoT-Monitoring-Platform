<?php

include "connection.php";
session_start();
$id =$_GET['id'];
$Query="SELECT * From Devices WHERE id=$id";
$result = mysqli_query($con, $Query);
$res=mysqli_fetch_assoc($result);
?>
<?php
if (isset($_SESSION['error'])) {
    echo $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>edit</title>
</head>
<body>

    <h1>edit</h1>

    <form method="POST" action="updet.php">
        <input type="hidden" name="id" value="<?= $res['id'] ?>" >


        <label>Nom :</label>
        <input type="text" name="name" value="<?= $res['name'] ?>" >
    

        <label>Numéro de série :</label>
        <input type="text" name="number_serie" value="<?= $res['number_serie'] ?>" >
        

        <label>État :</label>
        <select name="status">
    <option value="Active" <?= $res['status'] == 'Active' ? 'selected' : '' ?>>Active</option>

    <option value="Inactive" <?= $res['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>

    <option value="Maintenance" <?= $res['status'] == 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
</select>
        

        <label>Lieu :</label>

<select name="lieu">
    <?php
    $Query = "SELECT * FROM location";
    $result = mysqli_query($con, $Query);
    $data = mysqli_fetch_all($result);

    foreach ($data as $value) {
    ?>
        <option value="<?= $value[0] ?>"
            <?= $res['location_id'] == $value[0] ? 'selected' : '' ?>>
            <?= $value[1] ?>
        </option>
    <?php
    }
    ?>
</select>
        <button type="submit" name="edit">edit</button>

    </form>

</body>
</html>
