<?php
session_start();

if (empty($_POST['name'])) {
    $_SESSION['error'] = "Nom obligatoire";
   
} 
elseif (empty($_POST['number_serie'])) {
    $_SESSION['error'] = "Numéro de série obligatoire";
    
}
elseif (empty($_POST['status'])) {
    $_SESSION['error'] = "Statut obligatoire";
    
}
elseif (empty($_POST['lieu'])) {
    $_SESSION['error'] = "lieu obligatoire";
    
}
?>