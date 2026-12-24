<?php

include "connection.php";

$id = $_POST['id'];

$Query="DELETE FROM Devices WHERE id='$id'";
$result = mysqli_query($con, $Query);
header("location:index.php");

?>