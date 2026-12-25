<?php include "connection.php";
require "VALIDE.php";
if (isset($_POST['ajoute'])) {
    if (!empty($_SESSION['error'])) {
        header("Location: create.php");
        exit;
    }
    else {
     $Query = "UPDATE Devices SET name='{$_POST['name']}', number_serie='{$_POST['number_serie']}',
      status='{$_POST['status']}', location_id='{$_POST['lieu']}' 
      WHERE id='{$_POST['id']}'";
    $result = mysqli_query($con, $Query);
    header("Location: index.php");
    exit;
    }
    
}
?>