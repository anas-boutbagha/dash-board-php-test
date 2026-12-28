<?
include 'connexion.php';
session_start();
$device_name = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["device_name"] == "") {
        $_SESSION["err"] = "entrez-vous un nom";
        header("location: editform.php");
        exit();
    }
    if ($_POST["device_sn"] == "") {
        $_SESSION["err"] = "entrez-vous un nombre de serie";
        header("location: editform.php");
        exit();
    } else {
        $insertedData = [
            'location_id' => $_POST["location_id"],
            'device_name' => $_POST["device_name"],
            'device_status' => $_POST["device_status"],
            'device_sn' => $_POST["device_sn"],
            'device_id' => $_POST["device_id"]
        ];
        $Query = "UPDATE devices
          SET location_id = :location_id,
              device_name = :device_name,
              device_status = :device_status,
              device_sn = :device_sn
          WHERE device_id = :device_id";
        $ajout = $pdo->prepare($Query);
        $ajout->execute($insertedData);
        $_SESSION['err'] = "modifier avec succes !!";
        header("location: index.php");
        exit();
    }
}
