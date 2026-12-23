<?php
include "connection.php";
if(isset($_POST['ajoute'])){
    if(empty($_POST['name'])){
        header("Location:create.php");
        exit;
    }
    if(empty($_POST['number_serie'])){
        header("Location:create.php");
        exit;
    }
    if(empty($_POST['status'])){
        header("Location:create.php");
        exit;
    }
    if(empty($_POST['lieu'])){
        header("Location:create.php");
        echo "err";
        exit;
    }
    $Query="INSERT INTO Devices (name, number_serie, status, location_id)
    VALUES('{$_POST['name']}','{$_POST['number_serie']}','{$_POST['status']}','{$_POST['lieu']}')";
    $result = mysqli_query($con, $Query);
    header("Location:index.php");   

}
?>
