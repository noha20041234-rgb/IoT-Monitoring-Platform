<?php
include "connection.php";
session_start();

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
    <title>Ajouter un équipement</title>
</head>
<body>

    <h1>Ajouter un équipement</h1>

    <form method="POST" action="validation.php">

        <label>Nom :</label>
        <input type="text" name="name" >
    

        <label>Numéro de série :</label>
        <input type="text" name="number_serie" >
        

        <label>État :</label>
        <select name="status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
            <option value="Maintenance">Maintenance</option>
        </select>
        

        <label>Lieu :</label>

<select name="lieu">
    <option value="">tous</option>
    <?php
    $Query = "SELECT * FROM location";
    $result = mysqli_query($con, $Query);
    $data = mysqli_fetch_all($result);
    foreach ($data as $location => $value) {
    ?>
        <option value="<?= $value[0] ?>">
            <?= $value[1] ?>
        </option>
    <?php
    }
    ?>
</select>
        <button type="submit" name="ajoute">Ajouter</button>

    </form>

</body>
</html>
