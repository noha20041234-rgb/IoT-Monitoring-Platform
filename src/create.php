<?php
include "connection.php";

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
        <input type="text" name="lieu" >

        <button type="submit" name="ajoute">Ajouter</button>

    </form>

</body>
</html>
