<?php
include 'connexion.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
   $Query = "DELETE FROM devices WHERE device_id = ? ";
   $delete = $pdo->prepare($Query) ;
   $delete->execute( [(int) ($_POST['id'] ?? 0)] );
}
header("location: index.php");
exit();
?>
